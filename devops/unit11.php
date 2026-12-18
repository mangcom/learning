<?php
$base_dir = "../";
$active_nav = "devops";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 11: Observability และ SRE</title>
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
            <h2>หน่วยที่ 11: Observability และ SRE</h2>
            <p>สัปดาห์ที่ 14 | เวลาเรียน 5 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 4 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>Monitoring บอกว่าระบบป่วย Observability ช่วยหาว่าป่วยตรงไหน</strong> ด้วย Metric, Log และ Trace ที่เชื่อมถึงกัน</p>
                    <p><strong>วัดสิ่งที่ผู้ใช้รู้สึก</strong> แล้วตกลงกันเป็นตัวเลขว่าล้มได้เท่าไร ไม่ใช่เฝ้าดู CPU</p>
                    <p><strong>ระบบล่มได้เสมอ</strong> สิ่งที่ทีมเลือกได้คือรู้เร็ว หยุดความเสียหายเร็ว และเรียนรู้โดยไม่หาคนผิด</p>
                </div>
            </section>

            <div class="link-course-box">
                📦 <strong>ต่อจากหน่วยที่ 7–10</strong>
                <p style="margin: 8px 0 0;">เพิ่ม OpenTelemetry ให้ API ของ devops-project และเพิ่มเครื่อง mon ผ่าน Project infra ของ<a href="unit08.php">หน่วยที่ 8</a> ระบบที่เฝ้าดูคือ staging และ production ที่ใช้ Compose ตั้งแต่<a href="unit07.php">หน่วยที่ 7</a> ไฟล์ใหม่อยู่ใน <a href="assets/lab/observability-kit.zip" download>observability-kit.zip</a></p>
            </div>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบายความต่างและการเชื่อมกันของ Metric, Log และ Trace ได้<br>2. อธิบายหน้าที่ของ OpenTelemetry และ Collector ได้<br>3. กำหนด SLI, SLO และคำนวณ Error budget ได้<br>4. อธิบายการแจ้งเตือนจาก Burn rate ได้<br>5. อธิบายบทบาทและลำดับของการรับเหตุได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. ติดตั้ง Prometheus, Loki, Tempo และ Grafana ผ่าน Ansible ได้<br>2. เพิ่ม OpenTelemetry ให้ API และส่งข้อมูลผ่าน Collector ได้<br>3. สร้างกฎ SLO แผงของทีม และส่งการแจ้งเตือนไป GitLab ได้<br>4. ซ้อมรับเหตุตาม Runbook และเขียน Postmortem ได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. แจ้งเตือนเฉพาะเมื่อผู้ใช้ได้รับผล และทุกการแจ้งเตือนมีสิ่งให้ทำ<br>2. เขียน Postmortem โดยมองหาจุดอ่อนของระบบ ไม่หาคนผิด</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 11</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-11-1">เรื่องที่ 11.1: Metric, Log และ Trace</a></li>
                    <li><a href="#topic-11-2">เรื่องที่ 11.2: OpenTelemetry</a></li>
                    <li><a href="#topic-11-3">เรื่องที่ 11.3: SLI, SLO และ Error budget</a></li>
                    <li><a href="#topic-11-4">เรื่องที่ 11.4: แจ้งเตือนจาก Burn rate</a></li>
                    <li><a href="#topic-11-5">เรื่องที่ 11.5: การรับเหตุ</a></li>
                    <li><a href="#topic-11-6">เรื่องที่ 11.6: Postmortem ที่ไม่หาคนผิด</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: เฝ้าดูระบบของทีม (8 ขั้นตอน)</a></li>
                    <li><a href="#review">คำถามทบทวน</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>หน่วยนี้มี<strong>แบบฝึก 3 ชุด</strong>ในหน้าเว็บ: ใช้ข้อมูลชนิดใดตอบคำถาม, งบความผิดพลาดบอกให้ทำอะไร และควรแจ้งเตือนแบบใด</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <h4 class="topic-title" id="topic-11-1">เรื่องที่ 11.1: Metric, Log และ Trace</h4>
                <p><strong>Monitoring</strong> ตอบคำถามที่รู้ล่วงหน้า เช่น เว็บเข้าได้ไหม ดิสก์เหลือเท่าไร ส่วน <strong>Observability</strong> คือความสามารถตอบคำถามใหม่ที่ไม่ได้เตรียมไว้ จากข้อมูลที่ระบบส่งออกมา เช่น ทำไมครูบางคนบันทึกคะแนนช้าเฉพาะหลังขึ้นรุ่นใหม่ ระบบคะแนนมีหลายส่วนต่อกัน (Caddy, web, api, db) ทีมจึงต้องการทั้งสองอย่าง ข้อมูลหลักมี 3 ชนิด:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="10%">ชนิด</th><th width="34%">คืออะไร</th><th width="28%">ข้อดี</th><th>ข้อจำกัด</th></tr>
                    <tr><td>Metric</td><td>ตัวเลขที่นับหรือวัดเป็นช่วงเวลา เช่น จำนวนคำขอที่ได้ 5xx</td><td>ถูก เก็บได้นาน เหมาะกับกราฟและการแจ้งเตือน</td><td>ไม่บอกรายละเอียดของคำขอแต่ละครั้ง</td></tr>
                    <tr><td>Log</td><td>บันทึกเหตุการณ์ทีละครั้ง เช่น ข้อความผิดพลาด</td><td>มีรายละเอียด อ่านแล้วเข้าใจทันที</td><td>ปริมาณมาก ค้นยากถ้าไม่มีโครงสร้าง</td></tr>
                    <tr><td>Trace</td><td>เส้นทางของคำขอหนึ่งครั้งผ่านหลายส่วน แบ่งเป็นช่วงย่อยเรียกว่า Span</td><td>เห็นว่าเวลาหมดไปที่ส่วนใด</td><td>ต้องใส่ในโค้ด และมักเก็บเพียงบางส่วน</td></tr>
                </table>
                <p>พลังของ Observability อยู่ที่<strong>การเชื่อมกัน</strong>: Metric บอกว่ามีปัญหา Log บอกว่าปัญหาคืออะไร และ Trace บอกว่าเกิดที่ใด ในการทดสอบของบทเรียนนี้ Log หนึ่งบรรทัดของ <code class="inline-code">GET /api/students</code> มี <code class="inline-code">trace_id</code>, <code class="inline-code">service.version</code> และ <code class="inline-code">requestId</code> ติดมาเอง เมื่อเปิด Trace เดียวกันจะเห็น middleware 4 ตัว และคำสั่ง SQL 2 ครั้ง พร้อมเวลาของแต่ละช่วง</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit11-signals.svg" alt="บนเครื่อง staging และ production api ส่ง OTLP ให้ otel-collector ซึ่งส่ง Log ไป Loki และ Trace ไป Tempo บนเครื่อง mon ส่วน Prometheus มาดึง Metric ที่พอร์ต 8889 blackbox ลองเข้าเว็บทาง HTTPS Alertmanager ส่งต่อไป GitLab และ Grafana อ่านทั้งสามแหล่ง" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 11.1:</strong> ภาพรวมระบบเฝ้าดูของทีมในหน่วยนี้
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>Prometheus <strong>ดึง (pull)</strong> ตัวเลขจากแต่ละเครื่องทุก 15 วินาที ถ้าดึงไม่ได้ค่า <code class="inline-code">up</code> จะเป็น 0 ทันที ทีมจึงรู้ว่าเครื่องหายไป ส่วน Log และ Trace มีปริมาณมากและเกิดตลอดเวลา จึงให้เครื่องของแอป<strong>ส่งออก (push)</strong> ไปเก็บที่ Loki และ Tempo</p>
                <div id="signal-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <h4 class="topic-title" id="topic-11-2">เรื่องที่ 11.2: OpenTelemetry</h4>
                <p>เดิมผู้ให้บริการเฝ้าดูแต่ละรายมีโปรแกรมและรูปแบบข้อมูลของตัวเอง ย้ายผู้ให้บริการทีหนึ่งต้องแก้โค้ดใหม่ <strong>OpenTelemetry (OTel)</strong> เป็นโครงการของ CNCF ที่กำหนดมาตรฐานกลาง แอปส่งข้อมูลรูปแบบเดียว แล้วเลือกปลายทางได้อิสระ ในหน่วยนี้ปลายทางคือ Prometheus, Loki และ Tempo ซึ่งเป็นซอฟต์แวร์เปิดที่ติดตั้งเองบนเครื่องของทีม</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="20%">ส่วน</th><th width="52%">หน้าที่</th><th>ในระบบของทีม</th></tr>
                    <tr><td>SDK และ Instrumentation</td><td>สร้างข้อมูลจากในแอป ชุด Instrumentation ใส่ให้ไลบรารีที่นิยมโดยไม่ต้องแก้โค้ด เช่น http, express, pg และ winston</td><td><code class="inline-code">api/src/telemetry.js</code></td></tr>
                    <tr><td>OTLP</td><td>โปรโตคอลกลางสำหรับส่งข้อมูลทั้งสามชนิด ทาง HTTP พอร์ต 4318 หรือ gRPC พอร์ต 4317</td><td>api → collector → Tempo, Loki</td></tr>
                    <tr><td>Collector</td><td>รับ จำกัดหน่วยความจำ แล้วส่งต่อ อ่านสภาพของเครื่องเอง และพักข้อมูลไว้ถ้าปลายทางหยุดชั่วคราว</td><td><code class="inline-code">otel-collector</code> บนเครื่องของแอป</td></tr>
                    <tr><td>Semantic conventions</td><td>ชื่อกลางของข้อมูล เช่น <code class="inline-code">http.server.request.duration</code>, <code class="inline-code">http.route</code>, <code class="inline-code">service.name</code></td><td>แผงและกฎเดียวใช้ได้ทุกบริการ</td></tr>
                </table>
                <p>ทุกข้อมูลติดป้ายบอกที่มา (Resource attributes) เช่น <code class="inline-code">service.name=score-api</code>, <code class="inline-code">deployment.environment.name=staging</code> และ <code class="inline-code">service.version=1.5.0</code> ป้ายรุ่นทำให้ตอบได้ทันทีว่าข้อผิดพลาดเริ่มหลังขึ้นรุ่นใด ค่าเหล่านี้ตั้งด้วยตัวแปร <code class="inline-code">OTEL_*</code> ใน compose.yaml จึงไม่ต้องแก้โค้ดเมื่อย้ายเครื่อง</p>
                <p>ป้ายของ Metric ต้องมีค่าจำนวนจำกัด ทุกค่าใหม่ของป้ายคือชุดข้อมูลใหม่ใน Prometheus จึงใช้ <code class="inline-code">http.route</code> อย่าง <code class="inline-code">/api/students/:id</code> ไม่ใช่ URL จริง และห้ามใส่รหัสผู้ใช้หรือ requestId เป็นป้ายของ Metric รายละเอียดรายคำขอให้อยู่ใน Log และ Trace</p>
                <p>โครงการนี้เปลี่ยนเร็ว ในการทดสอบของบทเรียนนี้ Collector รุ่น 0.167.0 เตือนว่าชื่อ <code class="inline-code">hostmetrics</code> และ <code class="inline-code">otlphttp</code> เลิกใช้แล้ว ให้ใช้ <code class="inline-code">host_metrics</code> และ <code class="inline-code">otlp_http</code> และ <code class="inline-code">batch</code> processor ถูกประกาศเลิกใช้ ส่วน Tempo 3 ไม่รับส่วน <code class="inline-code">compactor</code> ในไฟล์ตั้งค่าแบบรุ่น 2 แล้ว ทีมจึงตรึงรุ่นของทุก Image และแพ็กเกจ และอ่าน Log ทุกครั้งที่อัปเดต</p>
                <h4 class="topic-title" id="topic-11-3">เรื่องที่ 11.3: SLI, SLO และ Error budget</h4>
                <p><strong>SLI (Service Level Indicator)</strong> คือตัววัดที่ผู้ใช้รู้สึก คิดเป็นสัดส่วน <strong>เหตุการณ์ที่ดี ÷ เหตุการณ์ทั้งหมด</strong> เช่น คำขอที่ไม่ได้ 5xx ÷ คำขอทั้งหมด <strong>SLO (Service Level Objective)</strong> คือเป้าของ SLI ในช่วงเวลาหนึ่ง เช่น 99.5% ใน 28 วัน ส่วน <strong>SLA</strong> คือสัญญากับลูกค้าที่มีผลทางธุรกิจ จึงตั้งหลวมกว่า SLO เสมอ</p>
                <p>ไม่มีใครตั้งเป้า 100% เพราะผู้ใช้แยก 99.9% กับ 100% ไม่ออก เครือข่ายและเครื่องของผู้ใช้เองก็ล้มบ่อยกว่านั้น และ 100% แปลว่าห้ามเปลี่ยนอะไรเลย ส่วนที่เหลือคือ <strong>Error budget</strong> ปริมาณความล้มเหลวที่ยอมได้ ทีมใช้งบนี้กับการ Deploy และการทดลอง:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="20%">SLO</th><th width="20%">งบ</th><th>ถ้าล้มทั้งระบบ ใช้ได้ใน 28 วัน</th></tr>
                    <tr><td>99%</td><td>1%</td><td>ราว 6 ชม. 43 นาที</td></tr>
                    <tr><td>99.5%</td><td>0.5%</td><td>ราว 3 ชม. 22 นาที</td></tr>
                    <tr><td>99.9%</td><td>0.1%</td><td>ราว 40 นาที</td></tr>
                    <tr><td>99.99%</td><td>0.01%</td><td>ราว 4 นาที</td></tr>
                </table>
                <p>SLO ที่ดีเริ่มจากผู้ใช้ ไม่ใช่จากเครื่องมือ ถามว่าเส้นทางใดห้ามพัง เช่น ครูเข้าสู่ระบบแล้วบันทึกคะแนน แล้ววัดให้ใกล้ผู้ใช้ที่สุดเท่าที่ทำได้ ระบบคะแนนใช้ 2 SLI คือ <strong>ไม่ล้ม</strong> (ไม่ได้ 5xx เป้า 99.5%) และ<strong>เร็วพอ</strong> (เสร็จใน 0.5 วินาที เป้า 95%) คำตอบ 4xx ไม่นับว่าล้ม เพราะเกิดจากคำขอที่ผิดเอง</p>
                <p>ข้อจำกัดสำคัญ: <strong>ไม่มีผู้ใช้ ก็ไม่มี SLI</strong> ตอนกลางคืนไม่มีคำขอ ตัวหารเป็นศูนย์ และระบบดูเหมือนปกติแม้เว็บจะล่ม ทีมจึงเพิ่ม blackbox ที่ลองเข้า <code class="inline-code">/api/health</code> ทุก 15 วินาทีจากเครื่อง mon ในทางกลับกัน ช่วงที่มีคนใช้น้อย คำขอที่ล้มไม่กี่ครั้งก็เป็นสัดส่วนสูง ในการทดสอบของบทเรียนนี้ ฐานข้อมูลหยุดเพียง 40 วินาทีในช่วงที่มีผู้ใช้จำลองเป็นระยะ ก็ทำให้การแจ้งเตือนแบบเร่งด่วนทำงาน ระบบที่มีคนใช้น้อยจึงอาจต้องกำหนดจำนวนคำขอขั้นต่ำก่อนแจ้ง</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit11-budget.svg" alt="กราฟงบที่เหลือตลอด 28 วัน เริ่ม 100% ลดลงช้า ๆ แล้วลดฮวบราว 30% ในวันที่ 9 เมื่อฐานข้อมูลล่ม 1 ชั่วโมง และอีกราว 10% ในวันที่ 20 เมื่อ Deploy พัง 20 นาที เหลือราว 41% ปลายรอบ พื้นหลังแบ่งเป็นช่วง Deploy ตามปกติ ชะลอ และหยุดฟีเจอร์ใหม่" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 11.2:</strong> งบความผิดพลาดและนโยบายของทีม
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>งบจะมีความหมายเมื่อทีมตกลง<strong>นโยบาย</strong>ไว้ล่วงหน้าว่างบเหลือเท่าไรจะทำอะไร การเถียงระหว่างคนที่อยากปล่อยเร็วกับคนที่อยากให้ระบบนิ่ง จะกลายเป็นการดูตัวเลขเดียวกัน</p>
                <div id="budget-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <h4 class="topic-title" id="topic-11-4">เรื่องที่ 11.4: แจ้งเตือนจาก Burn rate</h4>
                <p>หลักแรกของการแจ้งเตือน: <strong>แจ้งเมื่อผู้ใช้ได้รับผล (อาการ) ไม่ใช่เมื่อตัวเลขของเครื่องดูแปลก (สาเหตุ)</strong> CPU 90% อาจไม่กระทบใครเลย ถ้าแจ้งทุกอย่าง คนรับจะชินและเริ่มเมิน (Alert fatigue) จนพลาดเรื่องสำคัญ ทุกการแจ้งเตือนที่เรียกคนต้องมีสิ่งให้ทำ และมี Runbook บอกว่าทำอย่างไร</p>
                <p><strong>Burn rate</strong> คืออัตราที่ใช้งบ เทียบกับอัตราที่ใช้หมดพอดีในรอบ คำนวณจาก อัตราล้ม ÷ (1 − SLO) เช่น ล้ม 7.2% ÷ 0.5% = 14.4 แปลว่างบ 28 วันจะหมดในราว 2 วัน การแจ้งตาม Burn rate จึงตอบคำถามที่ถูกต้อง: ถ้าปล่อยไว้แบบนี้ เราจะผิดสัญญากับผู้ใช้เมื่อใด</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="28%">กฎ</th><th width="12%">Burn rate</th><th width="20%">ช่วงยาว และช่วงสั้น</th><th width="14%">งบที่ใช้ไปเมื่อแจ้ง</th><th>ระดับ</th></tr>
                    <tr><td>ApiErrorBudgetBurnFast</td><td>14.4 เท่า</td><td>1 ชั่วโมง และ 5 นาที</td><td>ราว 2%</td><td>critical ต้องมีคนลงมือทันที</td></tr>
                    <tr><td>ApiErrorBudgetBurnSlow</td><td>6 เท่า</td><td>6 ชั่วโมง และ 30 นาที</td><td>ราว 5%</td><td>warning เปิดงานแก้ในเวลาทำงาน</td></tr>
                </table>
                <p>ต้องใช้<strong>สองช่วงเวลาพร้อมกัน</strong> ช่วงยาวกันไม่ให้แจ้งจากเหตุสั้น ๆ ที่หายเอง ช่วงสั้นทำให้การแจ้งหยุดเร็วเมื่อแก้แล้ว ไม่อย่างนั้นค่าเฉลี่ย 1 ชั่วโมงจะยังสูงต่อไปอีกนาน ในการทดสอบของบทเรียนนี้ หลังหยุดฐานข้อมูลของ staging อัตราล้มใน 5 นาทีขึ้นถึง 45% ภายใน 3 นาที และการแจ้งเตือนเกิดราว 3 นาทีหลังเริ่มมีปัญหา</p>
                <p>Alertmanager รวมการแจ้งที่เกี่ยวข้องเป็นเรื่องเดียว และ<strong>ระงับ (inhibit)</strong> การแจ้งที่ซ้ำซ้อน ถ้าเว็บเข้าไม่ได้ทั้งเว็บ (SiteDown) จะไม่ส่งเรื่อง API ล้มเกินงบซ้ำ ผู้รับเหตุจึงเห็นเรื่องเดียวที่สำคัญ ระดับ <code class="inline-code">critical</code> และ <code class="inline-code">warning</code> เป็นชื่อที่ GitLab รู้จัก ในการทดสอบของบทเรียนนี้ป้ายที่ GitLab ไม่รู้จัก เช่น <code class="inline-code">ticket</code> ถูกนับเป็น Critical ทั้งหมด</p>
                <div id="alert-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <h4 class="topic-title" id="topic-11-5">เรื่องที่ 11.5: การรับเหตุ</h4>
                <p><strong>เหตุการณ์ (Incident)</strong> คือช่วงที่บริการไม่เป็นอย่างที่ผู้ใช้คาด และต้องมีคนลงมือ ปัญหาที่พบบ่อยตอนเกิดเหตุมักไม่ใช่เรื่องเทคนิค แต่คือทุกคนแก้พร้อมกันคนละทาง ไม่มีใครแจ้งผู้ใช้ และไม่มีใครจดว่าทำอะไรไปแล้ว ทีมจึงแบ่งบทบาทให้ชัด:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit11-incident.svg" alt="เส้นเวลาจากนาทีที่ 0 เริ่มมีปัญหา นาทีที่ 3 ระบบแจ้งเตือน นาทีที่ 5 มีคนรับเหตุ นาทีที่ 9 หยุดความเสียหาย นาทีที่ 14 ปิดเหตุ และ Postmortem ภายใน 2 วัน ด้านล่างเป็นบทบาท 4 อย่าง คือ ผู้ดูแลเหตุ ผู้ลงมือ ผู้สื่อสาร และผู้จดบันทึก" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 11.3:</strong> เส้นเวลาและบทบาทระหว่างเหตุการณ์
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="32%">บทบาท</th><th>หน้าที่</th></tr>
                    <tr><td>ผู้ดูแลเหตุ (Incident commander)</td><td>ตัดสินใจว่าจะทำอะไรต่อ มอบงาน และไม่ลงมือแก้เอง เพื่อมองภาพรวมได้</td></tr>
                    <tr><td>ผู้ลงมือ (Operations)</td><td>แก้ตามที่ตกลง รายงานผลทุกครั้งก่อนลองสิ่งใหม่</td></tr>
                    <tr><td>ผู้สื่อสาร (Communications)</td><td>แจ้งสถานะแก่ผู้ใช้และทีมเป็นระยะ แม้ยังไม่มีข่าวใหม่</td></tr>
                    <tr><td>ผู้จดบันทึก (Scribe)</td><td>จดเวลา สิ่งที่เห็น และการตัดสินใจ ใช้เขียน Postmortem</td></tr>
                </table>
                <p>ลำดับคือ รับเหตุ → ประเมินผลกระทบ → <strong>หยุดความเสียหายก่อน</strong> → ปิดเหตุ → Postmortem การคืนรุ่นเดิมหรือเปิดบริการที่หยุดกลับมา ทำได้แม้ยังไม่รู้สาเหตุ ส่วนสาเหตุหาได้ทีหลังจากข้อมูลที่เก็บไว้ ทีมวัดผลด้วยเวลา 2 ค่า คือ <strong>Time to detect</strong> ระบบรู้ช้าแค่ไหน และ <strong>Time to mitigate</strong> ผู้ใช้ได้รับผลนานแค่ไหน ทั้งสองลดลงได้ด้วยการซ้อม เหมือนซ้อมหนีไฟ</p>
                <h4 class="topic-title" id="topic-11-6">เรื่องที่ 11.6: Postmortem ที่ไม่หาคนผิด</h4>
                <p><strong>Postmortem</strong> คือเอกสารหลังเหตุที่สำคัญ บอกว่าเกิดอะไร กระทบใครเท่าไร ทำไมจึงเกิดได้ และจะป้องกันอย่างไร หลักสำคัญคือ <strong>Blameless</strong>: เชื่อว่าทุกคนทำดีที่สุดด้วยข้อมูลที่มีในเวลานั้น ถ้าคนถูกลงโทษเมื่อยอมรับความผิดพลาด คนจะเลิกเล่า และทีมจะไม่ได้เรียนรู้จากเหตุครั้งต่อไป</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="40%">แบบหาคนผิด</th><th>แบบมองระบบ</th></tr>
                    <tr><td>สมชายลืมเปิดฐานข้อมูลหลังบำรุงรักษา</td><td>ขั้นตอนบำรุงรักษาไม่มีการตรวจว่า db กลับมาทำงาน และไม่มีแจ้งเตือนจนผ่านไป 3 นาที</td></tr>
                    <tr><td>ทีมไม่ระวังตอน Deploy</td><td>Pipeline ไม่มีการทดสอบเส้นทางบันทึกคะแนน รุ่นที่พังจึงผ่านทุกด่าน</td></tr>
                    <tr><td>คนเฝ้าระบบไม่ดูแผง</td><td>การแจ้งเตือนส่งไปที่ที่ไม่มีใครเห็นนอกเวลาเรียน</td></tr>
                </table>
                <p>งานต่อเนื่องทุกข้อต้องมีเจ้าของและเปิดเป็น Issue แบ่งเป็น 3 ชนิด คือ <strong>ป้องกัน</strong>ไม่ให้เกิด <strong>ตรวจพบเร็วขึ้น</strong> และ<strong>แก้เร็วขึ้น</strong> งบความผิดพลาดที่ใช้ไปช่วยบอกว่างานใดควรทำก่อน</p>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน</h3>
                <p>รวม 4 ชั่วโมง ตัวอย่างใช้ค่าของ<strong>ทีมที่ 1</strong> ทุกการแก้ใน Project infra และ devops-project ทำผ่าน Merge Request ตามกติกาของทีม ระบบเฝ้าดูใช้ Prometheus <strong>v3.17.0</strong>, Alertmanager <strong>v0.35.1</strong>, Loki <strong>3.7.11</strong>, Tempo <strong>3.1.2</strong>, Grafana <strong>13.4.0</strong> และ OpenTelemetry Collector <strong>0.167.0</strong> ทดสอบกับ GitLab CE 19.6.4</p>
                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>SLO ของทีม (20 นาที)</strong>
                        <p>คัดลอก <code class="inline-code">docs/slo.md</code> จากชุดไฟล์ไปไว้ใน devops-project ช่วยกันเขียนตารางผู้ใช้และเส้นทางที่ห้ามพัง แล้วเติมนโยบายงบความผิดพลาดให้ครบทั้งสามช่วง ใช้ SLO ตามตัวอย่าง (99.5% และ 0.5 วินาที) ถ้าทีมไม่มีเหตุผลที่จะต่าง เพราะกฎในขั้นต่อไปเขียนตามค่านี้</p>
                        <p>ทุกคนต้องตอบได้ว่า งบ 0.5% ของ 28 วันคือกี่นาที และทำไมทีมไม่ตั้ง 100%</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>เครื่อง mon และระบบเฝ้าดู (45 นาที)</strong>
                        <p>เพิ่มเครื่องในตัวแปร <code class="inline-code">machines</code> ของ <code class="inline-code">tofu/variables.tf</code> ใน Project infra เครื่อง mon ใช้หน่วยความจำ 4 GB ถ้า Proxmox ของทีมไม่พอ ให้ปิดเครื่อง k8s1–3 ของหน่วยที่ 10 ไว้ก่อน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">tofu/machines.tf.example</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># แก้ค่าเริ่มต้นของตัวแปร machines ใน variables.tf ให้มีเครื่อง mon เพิ่ม
  default = {
    staging    = { host = 2, cores = 2, memory = 2048, disk = 25 }
    production = { host = 3, cores = 2, memory = 2048, disk = 25 }
    k8s1       = { host = 4, cores = 2, memory = 4096, disk = 30 }
    k8s2       = { host = 5, cores = 2, memory = 2048, disk = 30 }
    k8s3       = { host = 6, cores = 2, memory = 2048, disk = 30 }
    mon        = { host = 7, cores = 2, memory = 4096, disk = 30 } # หน่วยที่ 11: Prometheus, Loki, Tempo, Grafana
  }</pre>
</div>
                        <p><code class="inline-code">tofu plan</code> ใน Pipeline ต้องเห็น <strong>1 to add</strong> และไม่มีเครื่องเดิมถูกแก้ จากนั้น apply ตามขั้นตอนของหน่วยที่ 8 แล้วเพิ่ม Record ชนิด A ใน Technitium ชื่อ <code class="inline-code">grafana</code> → <code class="inline-code">10.20.30.17</code></p>
                        <p>ระหว่างรอ ให้สร้างปลายทางรับการแจ้งเตือน: ใน devops-project ไปที่ Settings → Monitor → Alerts → <strong>Add new integration</strong> เลือกชนิด <strong>Prometheus</strong> ตั้งชื่อ เปิด Active แล้วบันทึก จด <strong>Webhook URL</strong> และ <strong>Authorization key</strong> ไว้ใส่ใน Vault ห้ามใส่ใน Git</p>
                        <p>คัดลอกไฟล์จากชุดไฟล์เข้า Project infra ไฟล์ของระบบเฝ้าดูทั้งหมดอยู่ใน <code class="inline-code">roles/monitoring/files</code> ซึ่ง Role จะคัดลอกไปที่ <code class="inline-code">/opt/mon</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools (ใน Project infra)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>K=~/observability-kit
cp $K/infra/ansible/inventory.ini $K/infra/ansible/site.yml ansible/
cp $K/infra/ansible/group_vars/monitoring.yml ansible/group_vars/
cat $K/infra/ansible/group_vars/all/main.yml.add &gt;&gt; ansible/group_vars/all/main.yml
cp -r $K/infra/ansible/roles/monitoring ansible/roles/
cp -r $K/mon ansible/roles/monitoring/files
cd ansible
ans ansible-vault edit group_vars/all/vault.yml</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">group_vars/all/vault.yml (เพิ่ม)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># หน่วยที่ 11: เพิ่มใน vault.yml ด้วย ansible-vault edit group_vars/all/vault.yml
vault_grafana_admin_password: รหัสผ่านยาวอย่างน้อย_20_ตัว
# จากหน้า Settings → Monitor → Alerts ของ devops-project หลังสร้าง Integration แบบ Prometheus
vault_gitlab_alert:
  url: https://gitlab.team1.vecskill.ovec/team1/devops-project/alerts/notify/prometheus/xxxxxxxxxxxxxxxx.json
  token: ค่า_Authorization_key_จาก_GitLab</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ansible/roles/monitoring/tasks/main.yml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># ระบบเฝ้าดูของทีม: ไฟล์ทั้งหมดอยู่ใน roles/monitoring/files ห้ามแก้ที่เครื่อง
- name: Create the monitoring folder
  ansible.builtin.file:
    path: /opt/mon
    state: directory
    mode: "0755"

- name: Copy the monitoring stack
  ansible.builtin.copy:
    src: "{{ role_path }}/files/"
    dest: /opt/mon/
    mode: "0644"
    directory_mode: "0755"
  notify: Restart monitoring

- name: Copy the team CA
  ansible.builtin.copy:
    src: team-root.crt
    dest: /opt/mon/team-root.crt
    mode: "0644"
  notify: Restart monitoring

- name: Write the environment file
  ansible.builtin.template:
    src: env.j2
    dest: /opt/mon/.env
    mode: "0600"
  no_log: true
  notify: Restart monitoring

# Alertmanager ในคอนเทนเนอร์ทำงานเป็นผู้ใช้ nobody (65534) จึงให้อ่านได้คนเดียว
- name: Write the GitLab alert endpoint and key
  ansible.builtin.copy:
    dest: "/opt/mon/gitlab-alert.{{ item.key }}"
    content: "{{ item.value }}"
    owner: "65534"
    mode: "0400"
  loop: "{{ vault_gitlab_alert | dict2items }}"
  no_log: true
  notify: Restart monitoring

# collector บน staging และ production ส่ง Log มาที่ Loki (3100) และ Trace มาที่ Tempo (4318)
- name: Allow the collectors to push logs and traces
  community.general.ufw:
    rule: allow
    port: "3100,4318"
    proto: tcp
    from_ip: "{{ hostvars[item].ansible_host }}"
  loop: "{{ groups['app'] }}"

- name: Start the monitoring stack
  ansible.builtin.command: docker compose up -d --wait --wait-timeout 180
  args:
    chdir: /opt/mon
  register: mon_up
  changed_when: "'Started' in mon_up.stderr or 'Recreated' in mon_up.stderr"</pre>
</div>
                        <p>อ่าน <code class="inline-code">roles/monitoring/files/compose.yaml</code> ให้เข้าใจก่อนรัน: Grafana เปิดผ่าน Caddy ที่ขอใบรับรองจาก CA ของทีม Loki และ Tempo รับข้อมูลที่ IP ของ LAN ส่วน Prometheus และ Alertmanager เปิดเฉพาะ <code class="inline-code">127.0.0.1</code> แล้วรัน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools (ใน ansible/)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ans ansible-playbook site.yml --limit monitoring --check --diff --ask-vault-pass
ans ansible-playbook site.yml --limit monitoring --ask-vault-pass
ssh mind@10.20.30.17 'cd /opt/mon &amp;&amp; sudo docker compose ps'</pre>
</div>
                        <p>ครั้งแรกต้องดาวน์โหลด Image รวมราว 3.1 GB (Grafana อย่างเดียวราว 2 GB) ในการทดสอบของบทเรียนนี้ทุกบริการใช้หน่วยความจำรวมราว 450 MB เปิด <code class="inline-code">https://grafana.team1.vecskill.ovec</code> จาก PC เข้าด้วย <code class="inline-code">admin</code> และรหัสผ่านใน Vault ต้องเห็นโฟลเดอร์ <strong>ทีม</strong> และแหล่งข้อมูล Prometheus, Loki, Tempo ที่ Connections → Data sources ซึ่งกดทดสอบแล้วผ่านทั้งสาม</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>field compactor not found</strong> ใน Log ของ tempo — ใช้ไฟล์ตั้งค่าแบบ Tempo 2 ให้ใช้ <code class="inline-code">tempo.yaml</code> จากชุดไฟล์</li>
                                <li><strong>Grafana ขึ้นใบรับรองไม่ถูกต้อง</strong> — ยังไม่มี Record ของ grafana ใน DNS ของทีม Caddy จึงขอใบรับรองไม่ได้ ดู <code class="inline-code">docker compose logs web</code></li>
                                <li><strong>permission denied</strong> ที่ gitlab-alert.token ใน Log ของ alertmanager — ไฟล์ต้องเป็นของผู้ใช้ 65534 ตามงานใน Role</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>ใส่ OpenTelemetry ให้ API (45 นาที)</strong>
                        <p>ใน devops-project สร้าง Branch ใหม่ ติดตั้งแพ็กเกจโดยตรึงรุ่น ชุดหมายเลขรุ่นต่างกันเพราะแต่ละส่วนออกรุ่นแยกกัน แต่ทดสอบร่วมกันแล้ว:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่องพัฒนา (ใน api/)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>npm install --save-exact @opentelemetry/api@1.10.0 @opentelemetry/sdk-node@0.303.0 \
  @opentelemetry/instrumentation-http@0.303.0 @opentelemetry/instrumentation-express@0.75.0 \
  @opentelemetry/instrumentation-pg@0.80.0 @opentelemetry/instrumentation-winston@0.72.0 \
  @opentelemetry/winston-transport@0.35.1</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">api/src/telemetry.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// เปิด OpenTelemetry ก่อนโหลดโค้ดส่วนอื่น: node --require ./src/telemetry.js src/server.js
// ปลายทางและชนิดข้อมูลกำหนดด้วยตัวแปร OTEL_* ใน compose.yaml ไม่ต้องแก้โค้ดเมื่อย้ายเครื่อง
if (process.env.OTEL_SDK_DISABLED !== "true") {
  const { NodeSDK } = require("@opentelemetry/sdk-node");
  const { HttpInstrumentation } = require("@opentelemetry/instrumentation-http");
  const { ExpressInstrumentation } = require("@opentelemetry/instrumentation-express");
  const { PgInstrumentation } = require("@opentelemetry/instrumentation-pg");
  const { WinstonInstrumentation } = require("@opentelemetry/instrumentation-winston");

  // ติดเลขรุ่นไปกับทุกข้อมูล เพื่อดูได้ว่าข้อผิดพลาดเริ่มหลังขึ้นรุ่นใด
  if (process.env.APP_VERSION) {
    process.env.OTEL_RESOURCE_ATTRIBUTES = [process.env.OTEL_RESOURCE_ATTRIBUTES, `service.version=${process.env.APP_VERSION}`]
      .filter(Boolean).join(",");
  }

  const sdk = new NodeSDK({
    instrumentations: [
      // healthcheck ของ Docker เรียกทุก 10 วินาที ไม่ใช่คำขอของผู้ใช้ จึงไม่นับ
      new HttpInstrumentation({ ignoreIncomingRequestHook: (req) =&gt; req.url === "/api/health" }),
      new ExpressInstrumentation(),
      new PgInstrumentation(),
      new WinstonInstrumentation(),   // ใส่ trace_id ใน Log และส่ง Log ไปพร้อมกัน
    ],
  });
  sdk.start();
  // ส่งข้อมูลที่ค้างให้หมดก่อนปิด
  process.once("SIGTERM", () =&gt; sdk.shutdown().catch(() =&gt; {}));
}</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">api/Dockerfile (แก้บรรทัดสุดท้าย)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># telemetry.js ต้องโหลดก่อนโค้ดอื่น จึงใช้ --require
CMD ["node", "--require", "./src/telemetry.js", "src/server.js"]</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">compose.yaml ของเครื่องพัฒนา (เพิ่มใน environment ของ api)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>OTEL_SDK_DISABLED: "true"   # เครื่องพัฒนาไม่มีที่รับข้อมูล เปิดเฉพาะบน staging และ production</pre>
</div>
                        <p>ใน <code class="inline-code">deploy/compose.yaml</code> เพิ่มตัวแปรให้ api และเพิ่มบริการ otel-collector ที่อ่านดิสก์ทั้งเครื่องแบบอ่านอย่างเดียวเพื่อวัดสภาพของเครื่อง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">deploy/compose.yaml (ส่วนที่เพิ่ม)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>      # หน่วยที่ 11: ส่ง Trace, Metric และ Log ไปที่ otel-collector
      OTEL_SERVICE_NAME: score-api
      OTEL_RESOURCE_ATTRIBUTES: deployment.environment.name=${ENV_NAME}
      OTEL_EXPORTER_OTLP_ENDPOINT: http://otel-collector:4318
      OTEL_EXPORTER_OTLP_PROTOCOL: http/protobuf
      OTEL_TRACES_EXPORTER: otlp
      OTEL_METRICS_EXPORTER: otlp
      OTEL_LOGS_EXPORTER: otlp
      OTEL_METRIC_EXPORT_INTERVAL: "15000"
      OTEL_SEMCONV_STABILITY_OPT_IN: http
...
  # หน่วยที่ 11: ตัวเก็บข้อมูลของเครื่องนี้
  otel-collector:
    image: otel/opentelemetry-collector-contrib:0.167.0
    restart: unless-stopped
    command: ["--config=/etc/otelcol/config.yaml"]
    environment:
      MON_IP: ${MON_IP:?ต้องกำหนดใน .env}
    ports:
      - "${LAN_IP}:8889:8889"
    volumes:
      - ./otel-collector.yaml:/etc/otelcol/config.yaml:ro
      - /:/hostfs:ro</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">deploy/otel-collector.yaml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># ตัวเก็บข้อมูลบนเครื่อง staging และ production
# รับจาก api ทาง OTLP, อ่านสภาพของเครื่องเอง แล้วส่งต่อไปที่เครื่อง mon
receivers:
  otlp:
    protocols:
      http:
        endpoint: 0.0.0.0:4318          # api ส่งมาในเครือข่ายภายในของ compose
  host_metrics:
    root_path: /hostfs                  # ดิสก์ทั้งเครื่องเชื่อมมาแบบอ่านอย่างเดียว
    collection_interval: 30s
    scrapers:
      cpu: {}
      load: {}
      memory: {}
      filesystem:
        include_fs_types: {fs_types: [ext4, xfs], match_type: strict}
        metrics:
          system.filesystem.utilization: {enabled: true}

processors:
  memory_limiter:
    check_interval: 1s
    limit_mib: 200

exporters:
  # Prometheus บนเครื่อง mon มาดึงที่พอร์ตนี้ (pull) จึงรู้ได้ทันทีเมื่อเครื่องนี้หายไป
  prometheus:
    endpoint: 0.0.0.0:8889
  # Trace และ Log ส่งไปที่เครื่อง mon (push) ตัวส่งมีคิวในตัว ถ้า mon หยุดชั่วคราวจะส่งซ้ำให้เอง
  otlp_http/tempo:
    endpoint: http://${env:MON_IP}:4318
  otlp_http/loki:
    endpoint: http://${env:MON_IP}:3100/otlp

service:
  pipelines:
    metrics:
      receivers: [otlp, host_metrics]
      processors: [memory_limiter]
      exporters: [prometheus]
    traces:
      receivers: [otlp]
      processors: [memory_limiter]
      exporters: [otlp_http/tempo]
    logs:
      receivers: [otlp]
      processors: [memory_limiter]
      exporters: [otlp_http/loki]</pre>
</div>
                        <p>ทดสอบบนเครื่องพัฒนาด้วย <code class="inline-code">npm test</code> และ <code class="inline-code">docker compose up</code> ว่ายังทำงานได้ แล้วเปิด Merge Request แต่<strong>ยังไม่รวม</strong> เพราะเครื่องปลายทางต้องมี <code class="inline-code">MON_IP</code> และไฟล์ของ collector ก่อน ใน Project infra คัดลอก <code class="inline-code">deploy/compose.yaml</code> และ <code class="inline-code">deploy/otel-collector.yaml</code> ไปที่ <code class="inline-code">roles/deploy/files/app/</code> แล้วเพิ่มไฟล์ของ Role deploy:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools (ใน Project infra)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>K=~/observability-kit/infra/ansible/roles/deploy
cp $K/templates/env.j2 ansible/roles/deploy/templates/
cp $K/tasks/observability.yml ansible/roles/deploy/tasks/
mkdir -p ansible/roles/deploy/handlers &amp;&amp; cp $K/handlers/main.yml ansible/roles/deploy/handlers/
echo '- ansible.builtin.import_tasks: observability.yml' &gt;&gt; ansible/roles/deploy/tasks/main.yml
nano ansible/roles/deploy/tasks/main.yml</pre>
</div>
                        <p>ใน <code class="inline-code">nano</code> เพิ่ม <code class="inline-code">notify: Restart otel-collector</code> ให้งาน <strong>Copy the application files</strong> เพราะไฟล์ตั้งค่าของ collector เชื่อมเข้าไปในคอนเทนเนอร์ แก้ไฟล์แล้วต้องเริ่มใหม่จึงจะอ่าน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ansible/roles/deploy/handlers/main.yml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># หน่วยที่ 11: เพิ่ม notify: Restart otel-collector ให้งาน "Copy the application files"
# ไฟล์ตั้งค่าของ collector เชื่อมเข้าไปในคอนเทนเนอร์ แก้ไฟล์แล้วต้องเริ่มใหม่จึงจะอ่านค่าใหม่
# removes: ข้ามไปถ้ายังไม่เคย Deploy (ยังไม่มี release.env ก็ยังไม่มี collector ให้เริ่มใหม่)
- name: Restart otel-collector
  ansible.builtin.command: docker compose up -d --no-deps --force-recreate otel-collector
  args:
    chdir: /opt/app
    removes: /opt/app/release.env
  environment:
    COMPOSE_ENV_FILES: .env,release.env
  changed_when: true</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools (ใน ansible/)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ans ansible-playbook site.yml --limit app --check --diff --ask-vault-pass
ans ansible-playbook site.yml --limit app --ask-vault-pass</pre>
</div>
                        <p>จากนั้นรวม Merge Request ของ devops-project ให้ Pipeline ขึ้น Staging ตามปกติ ตรวจจากเครื่อง tools ผ่านเครื่อง mon เพราะ UFW ให้เฉพาะ mon ดึงพอร์ต 8889:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh mind@10.20.30.17 'curl -s http://10.20.30.12:8889/metrics' | grep '^http_server_request_duration_seconds_count' | head -3
ssh mind@10.20.30.17 'curl -s localhost:9090/api/v1/targets' | grep -o '"health":"[a-z]*"' | sort | uniq -c</pre>
</div>
                        <p>ต้องเห็นตัวนับที่มีป้าย <code class="inline-code">http_route</code> และ <code class="inline-code">http_response_status_code</code> และเป้าหมายทั้ง 5 เป็น <code class="inline-code">up</code> (<code class="inline-code">/api/health</code> ถูกตัดออกจาก Trace ใน <code class="inline-code">telemetry.js</code> เพื่อไม่ให้การตรวจสุขภาพทุก 10 วินาทีกลบข้อมูลจริง) ในการทดสอบของบทเรียนนี้ api ใช้หน่วยความจำราว 47 MB และ collector ราว 61 MB</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>MON_IP ต้องกำหนดใน .env</strong> — Ansible ยังไม่ได้เขียน <code class="inline-code">env.j2</code> รุ่นใหม่ หรือรวม Merge Request ก่อนรัน Ansible</li>
                                <li><strong>connection refused ไปที่ 10.20.30.17:4318</strong> ใน Log ของ collector — UFW ของ mon ยังไม่เปิด 3100 และ 4318 ให้เครื่องนี้ รัน Ansible ของ monitoring ซ้ำ</li>
                                <li><strong>เป้าหมาย collector เป็น down</strong> — UFW ของเครื่องแอปยังไม่เปิด 8889 ให้ mon ตรวจด้วย <code class="inline-code">sudo ufw status</code></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>สำรวจข้อมูลใน Grafana (30 นาที)</strong>
                        <p>สร้างบัญชีครูสำหรับทดสอบบน staging แล้วเปิดผู้ใช้จำลองจากเครื่อง tools ไว้ 10 นาที รหัสผ่านพิมพ์ด้วย <code class="inline-code">read -rs</code> จึงไม่ค้างในประวัติคำสั่ง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh mind@10.20.30.12 'cd /opt/app &amp;&amp; COMPOSE_ENV_FILES=.env,release.env \
  docker compose exec -T api node src/scripts/create-teacher.js kru_test "ครูทดสอบ"'
cp ~/observability-kit/tools/traffic.sh ~ &amp;&amp; read -rs PASSWORD &amp;&amp; export PASSWORD
sh ~/traffic.sh https://staging.team1.vecskill.ovec kru_test 600 &amp;</pre>
</div>
                        <p>ใน Grafana เปิด <strong>Explore</strong> แล้วลองทีละแหล่ง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Explore → Prometheus</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sum by (http_route, http_response_status_code) (
  rate(http_server_request_duration_seconds_count{env="staging"}[5m]))</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Explore → Loki</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>{service_name="score-api", deployment_environment_name="staging"}</pre>
</div>
                        <p>คลิกบรรทัด Log หนึ่งบรรทัด ในรายละเอียดมี <code class="inline-code">trace_id</code> และปุ่ม <strong>Tempo</strong> กดแล้ว Trace ของคำขอนั้นจะเปิดข้างกัน ตอบ: Span ใดใช้เวลานานที่สุด คำสั่ง SQL คืออะไร และ <code class="inline-code">service.version</code> เป็นรุ่นใด จากนั้นลองย้อนทาง: ที่หัวของ Trace กด <strong>Related logs</strong> ต้องได้ Log เฉพาะของคำขอนี้</p>
                        <p>ถาม: ถ้าเปิดเฉพาะ Log โดยไม่มี Trace ต้องทำอย่างไรจึงรู้ว่าคำขอนี้ช้าที่คำสั่ง SQL</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ปุ่ม Tempo พาไปหน้าค้นหาที่ว่างเปล่า</strong> — ในไฟล์ provisioning ต้องเขียน <code>$${__value.raw}</code> เพราะ Grafana แทนรูปแบบ <code>${ชื่อ}</code> ด้วยตัวแปรของระบบก่อน ในการทดสอบของบทเรียนนี้พบปัญหานี้จริง</li>
                                <li><strong>Related logs ไม่พบอะไร</strong> — trace_id อยู่ในข้อมูลประกอบของบรรทัด ไม่ได้อยู่ในข้อความ จึงต้องค้นด้วย <code class="inline-code">| trace_id=...</code> ไม่ใช่ <code class="inline-code">|= ...</code></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>กฎ SLO และแผงของทีม (35 นาที)</strong>
                        <p>Prometheus คำนวณ SLI ไว้ล่วงหน้าทุก 15 วินาทีด้วย Recording rule เพราะการคิดย้อนหลัง 28 วันทุกครั้งที่เปิดแผงหรือประเมินการแจ้งเตือนแพงมาก อ่านกฎแรกในไฟล์:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">roles/monitoring/files/rules/slo.yml (กฎแรก)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># SLI ของ API คำนวณไว้ล่วงหน้าหลายช่วงเวลา ใช้ทั้งในกราฟและในการแจ้งเตือน
# SLO: คำขอ 99.5% ต้องไม่ได้ 5xx และ 95% ต้องเสร็จภายใน 0.5 วินาที ในรอบ 28 วัน
# "or ... * 0" ทำให้ได้ 0 เมื่อยังไม่เคยมี 5xx ไม่อย่างนั้นผลจะว่างเปล่า และกราฟกับการแจ้งเตือนจะไม่เห็นอะไรเลย
groups:
  - name: slo-score-api
    rules:
      - record: slo:api_errors:ratio_rate5m
        expr: |
          (sum by (env) (rate(http_server_request_duration_seconds_count{job="score-api", http_response_status_code=~"5.."}[5m])) or sum by (env) (rate(http_server_request_duration_seconds_count{job="score-api"}[5m])) * 0)
          / sum by (env) (rate(http_server_request_duration_seconds_count{job="score-api"}[5m]))</pre>
</div>
                        <p>ส่วน <code class="inline-code">or ... * 0</code> สำคัญ ถ้าไม่เคยมี 5xx เลย ตัวตั้งจะไม่มีข้อมูล ผลหารจะว่างเปล่าแทนที่จะเป็น 0 แผงจะขึ้น No data และกฎแจ้งเตือนจะมองไม่เห็นอะไร ในการทดสอบของบทเรียนนี้พบปัญหานี้จริงก่อนเพิ่มส่วนนี้ ตรวจกฎและดูค่าที่คำนวณได้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh mind@10.20.30.17 'cd /opt/mon &amp;&amp; sudo docker compose exec -T prometheus promtool check rules /etc/prometheus/rules/slo.yml /etc/prometheus/rules/alerts.yml'
ssh mind@10.20.30.17 'curl -s "localhost:9090/api/v1/query?query=slo:api_errors:budget_remaining"'</pre>
</div>
                        <p>เปิดแผง <strong>ทีม → ระบบคะแนน: SLO และสุขภาพระบบ</strong> เลือก staging ด้านบนมี 4 ช่อง: API ไม่ล้ม, งบที่เหลือ, เร็วทันเวลา และเข้าจากภายนอก ตามด้วยกราฟ Burn rate ที่มีเส้น 14.4 กราฟเวลาตอบ p95 แยกตามเส้นทาง สภาพเครื่อง และ Log ระดับ warn ขึ้นไป</p>
                        <p>แผงนี้แก้ใน Grafana ไม่ได้ (<code class="inline-code">allowUiUpdates: false</code>) เพราะต้นฉบับอยู่ใน Git ถ้าทีมอยากเพิ่มกราฟ ให้ <strong>Save as</strong> เป็นสำเนา ทดลองจนพอใจ แล้ว Export เป็น JSON ไปแทน <code class="inline-code">grafana/dashboards/score-slo.json</code> ผ่าน Merge Request ลองเพิ่มกราฟหนึ่งอันที่ทีมคิดว่าขาด</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>แจ้งเตือนไป GitLab (25 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">roles/monitoring/files/rules/alerts.yml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># แจ้งเมื่อผู้ใช้ได้รับผลกระทบ ไม่ใช่เมื่อตัวเลขของเครื่องดูแปลก
groups:
  - name: score-alerts
    rules:
      # ใช้งบหมดเร็ว: อัตรานี้ถ้าปล่อยไว้ งบ 28 วันหมดในราว 2 วัน ต้องมีคนดูทันที
      - alert: ApiErrorBudgetBurnFast
        expr: |
          slo:api_errors:ratio_rate1h &gt; (14.4 * 0.005)
          and slo:api_errors:ratio_rate5m &gt; (14.4 * 0.005)
        for: 2m
        labels: {severity: critical}   # ต้องมีคนลงมือทันที
        annotations:
          summary: "{{ $labels.env }}: API ล้มเกินงบ อัตรา 5 นาทีล่าสุด {{ $value | humanizePercentage }}"
          runbook: https://gitlab.team1.vecskill.ovec/team1/devops-project/-/blob/main/docs/runbook.md
      # ใช้งบช้า ๆ แต่ต่อเนื่อง: เปิดงานแก้ในเวลาทำงานได้
      - alert: ApiErrorBudgetBurnSlow
        expr: |
          slo:api_errors:ratio_rate6h &gt; (6 * 0.005)
          and slo:api_errors:ratio_rate30m &gt; (6 * 0.005)
        for: 15m
        labels: {severity: warning}    # เปิดงานไว้แก้ในเวลาทำงาน
        annotations:
          summary: "{{ $labels.env }}: API ล้มต่อเนื่องเกินงบใน 6 ชั่วโมง"
          runbook: https://gitlab.team1.vecskill.ovec/team1/devops-project/-/blob/main/docs/runbook.md
      # ผู้ใช้เข้าไม่ได้เลย ไม่ว่าสาเหตุใด
      - alert: SiteDown
        expr: probe_success == 0
        for: 2m
        labels: {severity: critical}   # ต้องมีคนลงมือทันที
        annotations:
          summary: "{{ $labels.env }}: เข้า {{ $labels.instance }} ไม่ได้ 2 นาทีแล้ว"
          runbook: https://gitlab.team1.vecskill.ovec/team1/devops-project/-/blob/main/docs/runbook.md
      # มองไม่เห็นเครื่อง: เครื่องดับ หรือ otel-collector หยุด
      - alert: CollectorDown
        expr: up{job="collector"} == 0
        for: 2m
        labels: {severity: warning}    # เปิดงานไว้แก้ในเวลาทำงาน
        annotations:
          summary: "{{ $labels.env }}: ดึงข้อมูลจาก {{ $labels.instance }} ไม่ได้"
      # ดิสก์ใกล้เต็ม: เตือนก่อนเต็มจริง เพราะฐานข้อมูลหยุดเขียนทันทีเมื่อดิสก์เต็ม
      - alert: DiskAlmostFull
        expr: max by (env, mountpoint) (system_filesystem_utilization_ratio) &gt; 0.85
        for: 10m
        labels: {severity: warning}    # เปิดงานไว้แก้ในเวลาทำงาน
        annotations:
          summary: "{{ $labels.env }}: ดิสก์ {{ $labels.mountpoint }} ใช้ไป {{ $value | humanizePercentage }}"</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">roles/monitoring/files/alertmanager.yml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># ส่งการแจ้งเตือนไปเปิด Alert ใน GitLab ของ devops-project
# URL และ Token ได้จากหน้า Settings → Monitor → Alerts ของ Project (ขั้นที่ 6)
# เก็บเป็นไฟล์ที่ Ansible สร้างจาก Vault จึงไม่มีความลับอยู่ใน Git
route:
  receiver: gitlab
  group_by: [alertname, env]
  group_wait: 30s
  group_interval: 5m
  repeat_interval: 4h

receivers:
  - name: gitlab
    webhook_configs:
      - url_file: /etc/alertmanager/gitlab-alert.url
        send_resolved: true
        http_config:
          authorization:
            credentials_file: /etc/alertmanager/gitlab-alert.token
          tls_config:
            ca_file: /etc/alertmanager/team-root.crt

# ถ้าเว็บเข้าไม่ได้ทั้งเว็บ ไม่ต้องแจ้งซ้ำว่า API ล้มเกินงบ
inhibit_rules:
  - source_matchers: [alertname = SiteDown]
    target_matchers: [alertname =~ "ApiErrorBudgetBurn.*"]
    equal: [env]</pre>
</div>
                        <p>URL และกุญแจของ GitLab อยู่ในไฟล์ที่ Ansible เขียนจาก Vault (<code class="inline-code">url_file</code> และ <code class="inline-code">credentials_file</code>) ส่งการแจ้งเตือนทดสอบที่หมดอายุเองใน 4 นาที เพื่อพิสูจน์เส้นทางทั้งหมดโดยไม่ต้องทำให้ระบบพัง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh mind@10.20.30.17 'cd /opt/mon &amp;&amp; sudo docker compose exec -T alertmanager sh -c "
  amtool check-config /etc/alertmanager/alertmanager.yml &amp;&amp;
  amtool alert add AlertTest env=staging severity=warning \
    --annotation=summary=ทดสอบเส้นทางแจ้งเตือน \
    --end=\$(date -u -d @\$((\$(date +%s)+240)) +%Y-%m-%dT%H:%M:%SZ) \
    --alertmanager.url=http://localhost:9093"'</pre>
</div>
                        <p>ภายในราว 1 นาที ต้องเห็นเรื่อง <strong>ทดสอบเส้นทางแจ้งเตือน</strong> ที่ devops-project → Monitor → Alerts ระดับ Low เพราะ GitLab แปลง <code class="inline-code">warning</code> เป็น Low ในการทดสอบของบทเรียนนี้ GitLab ตอบ 201 และเปิดเรื่องภายใน 30 วินาทีตามค่า <code class="inline-code">group_wait</code> หลังหมดอายุ เรื่องเปลี่ยนเป็น Resolved เองภายในราว 10 นาที เพราะ Alertmanager ส่งสถานะหายแล้วในรอบถัดไปของ <code class="inline-code">group_interval</code> (5 นาที)</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>401 Unauthorized</strong> ใน Log ของ alertmanager — Authorization key ใน Vault ไม่ตรงกับที่ GitLab แสดง หรือมีช่องว่างเกิน</li>
                                <li><strong>404</strong> — ใช้ URL แบบเก่า <code class="inline-code">/prometheus/alerts/notify.json</code> ให้ใช้ Webhook URL ที่หน้า Integration แสดง</li>
                                <li><strong>x509</strong> — ไม่ได้ตั้ง <code class="inline-code">ca_file</code> เป็น CA ของทีม</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>ซ้อมรับเหตุ (30 นาที)</strong>
                        <p>แบ่งบทบาทตามเรื่องที่ 11.5 แล้วให้ทุกคนปิดแผงไว้ ผู้สอนหรือเพื่อนต่างทีมเป็น<strong>ผู้ก่อเหตุ</strong> โดยไม่บอกเวลา ระหว่างที่ผู้ใช้จำลองยังทำงาน (ถ้าหมดเวลาแล้วให้สั่งใหม่):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผู้ก่อเหตุ บนเครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh mind@10.20.30.12 'cd /opt/app &amp;&amp; COMPOSE_ENV_FILES=.env,release.env docker compose stop db'</pre>
</div>
                        <p>ทีมรอจนเห็นการแจ้งเตือนใน GitLab แล้วทำตาม <code class="inline-code">docs/runbook.md</code> จากชุดไฟล์: กด Acknowledge ประเมินผลกระทบจากแผง หาเบาะแสจาก Log และ Trace แล้วหยุดความเสียหาย ผู้จดบันทึกจดเวลาทุกขั้น ในการทดสอบของบทเรียนนี้:</p>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li>ราว 3 นาทีหลังหยุด db เกิด <strong>SiteDown</strong> เพราะ <code class="inline-code">/api/health</code> ตอบ 503 และ <strong>ApiErrorBudgetBurnFast</strong> ถูกระงับไว้ตามกฎ inhibit ทีมจึงได้รับเรื่องเดียว</li>
                            <li>อัตราล้มใน 5 นาทีขึ้นถึงราว 87% ไม่ถึง 100% เพราะคำขอที่ได้ 429 จากการจำกัดจำนวนครั้งเข้าสู่ระบบไม่นับว่าล้ม</li>
                            <li>Log ที่พบมากที่สุดคือ <code class="inline-code">getaddrinfo ENOTFOUND db</code> และใน Trace ของคำขอที่ล้ม Span <code class="inline-code">pg-pool.connect</code> และ <code class="inline-code">pg.connect</code> ถูกทำเครื่องหมายผิดพลาดพร้อมข้อความเดียวกัน</li>
                            <li>หลังสั่ง <code class="inline-code">docker compose start db</code> เว็บกลับมาตอบ 200 ภายใน 2 วินาที</li>
                        </ul>
                        <p>เมื่อปิดเหตุแล้ว ดูว่าเรื่องใน GitLab เปลี่ยนเป็น Resolved เองหรือไม่ และงบที่เหลือลดลงเท่าไร ตัวเลขนี้ใช้ในขั้นต่อไป</p>
                        <p>ถาม: ถ้าเหตุนี้เกิดตอนตีสอง ใครจะเห็นการแจ้งเตือน ทีมต้องตั้งอะไรเพิ่มใน GitLab (เช่น Escalation policy หรือการแจ้งทางอีเมล) และใครควรรับเวร</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong>Postmortem (10 นาที)</strong>
                        <p>คัดลอก <code class="inline-code">docs/postmortem.md</code> แล้วเขียนจากบันทึกของผู้จดบันทึก กรอก Time to detect และ Time to mitigate จากเส้นเวลา ทุกประโยคในส่วนสาเหตุต้องพูดถึงระบบ ไม่ใช่คน และงานต่อเนื่องทุกข้อต้องเปิดเป็น Issue พร้อมเจ้าของ เช่น แจ้งเตือนเมื่อ api ต่อ db ไม่ได้ ซึ่งเร็วกว่ารอให้อัตราล้มสูง</p>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไม Metric ใช้ http.route เป็นป้าย ไม่ใช่ URL จริง</summary><p style="margin:8px 0 0;">ทุกค่าใหม่ของป้ายคือชุดข้อมูลใหม่ใน Prometheus ถ้าใช้ URL ที่มีรหัสนักเรียน จำนวนชุดข้อมูลจะโตตามจำนวนนักเรียนจนระบบช้าและเต็ม รายละเอียดรายคำขอให้อยู่ใน Log และ Trace</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">SLO 99.5% ใน 28 วัน ให้งบเท่าไร</summary><p style="margin:8px 0 0;">0.5% ของคำขอ ถ้าล้มทั้งระบบจะใช้หมดในราว 201 นาที หรือ 3 ชั่วโมง 22 นาที</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมกฎแจ้งเตือนใช้ทั้งช่วง 1 ชั่วโมงและ 5 นาที</summary><p style="margin:8px 0 0;">ช่วงยาวกันไม่ให้แจ้งจากเหตุสั้น ๆ ที่หายเอง ช่วงสั้นทำให้การแจ้งหยุดเร็วเมื่อแก้แล้ว ถ้าใช้ช่วงยาวอย่างเดียว การแจ้งจะค้างต่อไปอีกนานหลังระบบปกติ</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมต้องมี blackbox ทั้งที่มี SLI จากคำขอจริงแล้ว</summary><p style="margin:8px 0 0;">ถ้าไม่มีผู้ใช้ก็ไม่มีคำขอ SLI จะว่างเปล่าและเว็บที่ล่มดูเหมือนปกติ blackbox ลองเข้าเองทุก 15 วินาทีจึงรู้ได้เสมอ</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ระหว่างเหตุ ทำไมหยุดความเสียหายก่อนหาสาเหตุ</summary><p style="margin:8px 0 0;">ผู้ใช้ได้รับผลตลอดเวลาที่ยังไม่แก้ การคืนรุ่นเดิมหรือเปิดบริการกลับมาทำได้แม้ยังไม่รู้สาเหตุ ส่วนสาเหตุหาได้ทีหลังจาก Log และ Trace ที่เก็บไว้</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">Postmortem แบบไม่หาคนผิดมีประโยชน์อย่างไร</summary><p style="margin:8px 0 0;">คนกล้าเล่าความจริงทั้งหมด ทีมจึงเห็นจุดอ่อนของระบบและแก้ที่ระบบ ซึ่งป้องกันได้ทุกคน ไม่ใช่แค่คนที่พลาดครั้งนี้</p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 11: เฝ้าดูระบบของทีม</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> งานทีม ส่งเป็นลิงก์ใน GitLab ของ devops-project และ Project infra ก่อนเรียนสัปดาห์ที่ 15:</p>
                <ul style="margin-left: 20px;">
                    <li><strong>docs/slo.md</strong> ที่มี SLI, SLO และนโยบายงบความผิดพลาดของทีม</li>
                    <li><strong>Merge Request ใน Project infra</strong> ที่เพิ่มเครื่อง mon, Role monitoring และการเปิดพอร์ตที่จำเป็นเท่านั้น</li>
                    <li><strong>ภาพแผงของทีม</strong> ที่มีข้อมูลจริงของ staging และภาพ Trace ที่เปิดจาก Log</li>
                    <li><strong>การแจ้งเตือนใน GitLab</strong> จากการทดสอบและจากการซ้อม พร้อมเส้นเวลาของเหตุ</li>
                    <li><strong>docs/postmortem.md</strong> และ Issue ของงานต่อเนื่องทุกข้อ</li>
                    <li><strong>รายบุคคล:</strong> อธิบายว่าการแจ้งเตือนข้อใดของทีมจะปลุกคนกลางคืน ข้อใดไม่ และเพราะอะไร</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 10 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• SLO และนโยบายมีเหตุผล (2 คะแนน)</li>
                    <li>• ระบบเฝ้าดูทำงานครบและจัดการผ่าน Ansible (3 คะแนน)</li>
                    <li>• การแจ้งเตือนและการซ้อมรับเหตุ (3 คะแนน)</li>
                    <li>• Postmortem ไม่หาคนผิด และคำอธิบายรายบุคคล (2 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="assets/js/observability-practice.js?v=<?php echo filemtime(__DIR__ . "/assets/js/observability-practice.js"); ?>"></script>
</body>

</html>
