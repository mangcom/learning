<?php
$base_dir = "../";
$active_nav = "devops";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 6: ประกันคุณภาพใน Pipeline</title>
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
            <h2>หน่วยที่ 6: ประกันคุณภาพใน Pipeline</h2>
            <p>สัปดาห์ที่ 7 | เวลาเรียน 5 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 4 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>ด่านคุณภาพคือข้อตกลงของทีมที่เครื่องตรวจให้</strong> ต้องวัดได้ รู้ผลเร็ว และหยุดเฉพาะสิ่งที่สำคัญจริง</p>
                    <p><strong>ตัดสินที่โค้ดใหม่</strong> ไม่ต้องแก้ของเก่าทั้งหมดก่อนเริ่ม แต่ห้ามเพิ่มปัญหาใหม่</p>
                    <p><strong>ผ่านทุกด่านไม่ได้แปลว่าไม่มีข้อผิดพลาด</strong> แต่ละด่านมองเห็นคนละอย่าง จึงต้องมีหลายชั้น</p>
                </div>
            </section>

            <div class="link-course-box">
                📦 <strong>ต่อจากหน่วยที่ 5</strong>
                <p style="margin: 8px 0 0;">เพิ่มงานตรวจเข้า Pipeline ของ<a href="unit05.php">หน่วยที่ 5</a> ไฟล์ทั้งหมดอยู่ใน <a href="assets/lab/qa-kit.zip" download>qa-kit.zip</a> งานใหม่อยู่ใน Stage <code class="inline-code">check</code> เดิม จึงใช้ร่วมกับการติดตั้งใน<a href="unit07.php">หน่วยที่ 7</a> ได้ทันที</p>
            </div>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบาย Test Pyramid และเลือกชั้นของการทดสอบได้<br>2. อธิบายหลักของ Quality Gate และการตัดสินที่โค้ดใหม่ได้<br>3. อธิบายหนี้ทางเทคนิคและสาเหตุของการทดสอบที่ผลไม่แน่นอนได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. แสดง Coverage และผลการทดสอบใน Merge Request ได้<br>2. ตั้งด่าน Lint และรายงาน Code Quality ได้<br>3. ติดตั้ง SonarQube และให้ Pipeline หยุดเมื่อไม่ผ่านด่านได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. ไม่ปิดกติกาหรือลดเกณฑ์เพื่อให้ผ่าน โดยไม่บันทึกเหตุผล<br>2. แก้สาเหตุของการทดสอบที่ผลไม่แน่นอน แทนการกดรันซ้ำ</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 6</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-6-1">เรื่องที่ 6.1: คุณภาพเป็นงานของทุกการรวม</a></li>
                    <li><a href="#topic-6-2">เรื่องที่ 6.2: Test Pyramid</a></li>
                    <li><a href="#topic-6-3">เรื่องที่ 6.3: Quality Gate</a></li>
                    <li><a href="#topic-6-4">เรื่องที่ 6.4: หนี้ทางเทคนิค</a></li>
                    <li><a href="#topic-6-5">เรื่องที่ 6.5: การทดสอบที่เชื่อถือได้</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: วางด่านคุณภาพ (7 ขั้นตอน)</a></li>
                    <li><a href="#review">คำถามทบทวน</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>หน่วยนี้มี<strong>แบบฝึก 3 ชุด</strong>ในหน้าเว็บ: เลือกชั้นของการทดสอบ, เลือกตำแหน่งของด่าน และหาสาเหตุของการทดสอบที่ผลไม่แน่นอน</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <h4 class="topic-title" id="topic-6-1">เรื่องที่ 6.1: คุณภาพเป็นงานของทุกการรวม</h4>
                <p>ถ้าคุณภาพถูกตรวจตอนท้ายโดยคนกลุ่มเดียว ปัญหาจะกองรวมกันจนแก้ยาก และทีมจะรู้สึกว่าคุณภาพเป็นงานของคนอื่น แนวคิดของ DevOps คือเลื่อนการตรวจมาไว้ใกล้ผู้เขียนที่สุด (Shift left) และให้ทุกการรวมผ่านด่านเดียวกันโดยอัตโนมัติ</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="28%">พบเมื่อ</th><th width="20%">รู้ผลภายใน</th><th>ใครเห็น</th></tr>
                    <tr><td>ระหว่างเขียน</td><td>วินาที</td><td>ผู้เขียนเองในเครื่องตัวเอง</td></tr>
                    <tr><td>Merge Request</td><td>นาที</td><td>Pipeline และเพื่อนที่ Review</td></tr>
                    <tr><td>หลังรวม ก่อน Staging</td><td>หลายนาที</td><td>ด่านที่ต้องใช้ข้อมูลทั้ง main</td></tr>
                    <tr><td>Production</td><td>ชั่วโมงถึงวัน</td><td>ผู้ใช้ ซึ่งเป็นจุดที่แพงที่สุด</td></tr>
                </table>
                <h4 class="topic-title" id="topic-6-2">เรื่องที่ 6.2: Test Pyramid</h4>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit06-pyramid.svg" alt="พีระมิดสามชั้น ฐานคือการทดสอบหน่วยจำนวนมาก กลางคือการทดสอบ API กับฐานข้อมูล ยอดคือการทดสอบทั้งระบบไม่กี่ข้อ" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 6.1:</strong> ยิ่งสูงยิ่งช้าและพังง่าย จึงยิ่งควรมีน้อย
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>ทีมที่ทดสอบผ่านหน้าจอเป็นหลักจะได้รูปกลับหัว (Ice cream cone) Pipeline ช้า ล้มบ่อยโดยไม่รู้สาเหตุ และคนเลิกเชื่อผล ลองจัดการทดสอบเหล่านี้ลงชั้นที่เหมาะ:</p>
                <div id="pyramid-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <h4 class="topic-title" id="topic-6-3">เรื่องที่ 6.3: Quality Gate</h4>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit06-gates.svg" alt="ใน Merge Request มีด่านผลทดสอบกับ Coverage และด่าน Lint ถ้าไม่ผ่านปุ่ม Merge ถูกล็อก บน main มี SonarQube เพิ่ม ถ้าไม่ผ่านจะไม่สร้าง Image" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 6.2:</strong> ด่านของ Pipeline ในหน่วยนี้
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>ด่านที่ดีต้อง <strong>วัดได้</strong> (ตัวเลขหรือกติกาที่ชัด ไม่ใช่ความรู้สึก) <strong>รู้ผลเร็ว</strong> และ<strong>หยุดเฉพาะสิ่งที่สำคัญ</strong> ส่วนเรื่องที่ต้องใช้ดุลยพินิจให้แสดงผลไว้แล้วให้คนตัดสินใจใน Review</p>
                <div id="gate-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit06-newcode.svg" alt="โค้ดเดิมที่มีปัญหาไม่หยุดงาน แต่โค้ดใหม่ต้องไม่มีปัญหาใหม่ มี Coverage อย่างน้อย 80% และซ้ำซ้อนไม่เกิน 3%" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 6.3:</strong> ด่าน Sonar way ตัดสินเฉพาะโค้ดใหม่
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>ทั้ง SonarQube และรายงาน Code Quality ของ GitLab ใช้หลักเดียวกัน คือเทียบกับ main แล้วแสดงเฉพาะสิ่งที่<strong>เพิ่มขึ้นใหม่</strong> ทีมจึงเริ่มใช้ด่านได้ทันทีกับระบบที่มีอยู่ โดยไม่ต้องหยุดทุกอย่างเพื่อแก้ของเก่า</p>
                <h4 class="topic-title" id="topic-6-4">เรื่องที่ 6.4: หนี้ทางเทคนิค</h4>
                <p><strong>หนี้ทางเทคนิค</strong> คือทางลัดที่ทำให้วันนี้เสร็จเร็ว แต่ทำให้การแก้ครั้งต่อไปช้าลง เหมือนดอกเบี้ยที่จ่ายทุกครั้งที่แตะโค้ดส่วนนั้น เช่น ฟังก์ชันยาวที่มีทางแยกมาก โค้ดซ้ำหลายที่ หรือส่วนที่ไม่มีการทดสอบจนไม่มีใครกล้าแก้ หนี้ไม่ผิดเสมอไป ถ้าตั้งใจกู้และมีแผนคืน</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="24%">มิติใน SonarQube</th><th width="36%">ความหมาย</th><th>ตัวอย่าง</th></tr>
                    <tr><td>Reliability</td><td>ข้อผิดพลาดที่ทำให้ผลลัพธ์ผิด</td><td><code class="inline-code">sort()</code> ตัวเลขโดยไม่ส่งฟังก์ชันเปรียบเทียบ</td></tr>
                    <tr><td>Security</td><td>จุดที่อาจถูกโจมตี</td><td>ต่อสตริงเป็นคำสั่ง SQL (ลงลึกในหน่วยที่ 9)</td></tr>
                    <tr><td>Maintainability</td><td>โค้ดที่อ่านและแก้ยาก (Code smell)</td><td>ฟังก์ชันซับซ้อนเกินไป โค้ดซ้ำ</td></tr>
                    <tr><td>Coverage / Duplications</td><td>ส่วนที่ไม่ถูกทดสอบ และโค้ดที่คัดลอกกัน</td><td>บอกจุดเสี่ยง ไม่ได้บอกว่าถูกหรือผิด</td></tr>
                </table>
                <p>SonarQube ประเมินเวลาที่ต้องใช้แก้แต่ละปัญหา แล้วรวมเป็นหนี้ของทั้งระบบ ใช้ดูแนวโน้มได้ แต่อย่าตั้งเป้าเป็น 0 หรือ Coverage 100% เพราะทีมจะเริ่มเขียนการทดสอบเพื่อตัวเลข ในปฏิบัติการจะเห็นว่าโค้ดที่มี Coverage 100% ก็ยังมีข้อผิดพลาดได้</p>
                <h4 class="topic-title" id="topic-6-5">เรื่องที่ 6.5: การทดสอบที่เชื่อถือได้</h4>
                <p>การทดสอบที่<strong>ผลไม่แน่นอน</strong> (Flaky test) คือการทดสอบที่บางครั้งผ่านบางครั้งไม่ผ่านโดยโค้ดไม่เปลี่ยน อันตรายกว่าการไม่มีการทดสอบ เพราะทีมจะเรียนรู้ว่า “สีแดงไม่ต้องสนใจ กดรันใหม่ก็ผ่าน” แล้ววันหนึ่งสีแดงที่เป็นปัญหาจริงก็จะถูกปล่อยผ่าน</p>
                <div id="flaky-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <p>เมื่อพบ ให้แยกออกมา (Quarantine) พร้อมเปิดงานแก้ที่มีผู้รับผิดชอบและกำหนดวัน อย่าใช้ <code class="inline-code">retry</code> ของ Pipeline ซ่อนไว้ถาวร และอย่าลบทิ้งเงียบ ๆ เพราะสิ่งที่มันเคยตรวจจะไม่มีใครตรวจอีก</p>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน</h3>
                <p>รวม 4 ชั่วโมง ตัวอย่างใช้ค่าของ<strong>ทีมที่ 1</strong> แตก <a href="assets/lab/qa-kit.zip" download>qa-kit.zip</a> ไว้ข้าง Project การแก้ไฟล์ใน Project ทุกครั้งให้ทำบน Branch แล้วส่ง Merge Request</p>
                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>สำรวจการทดสอบที่มีอยู่ (20 นาที)</strong>
                        <p>รันการทดสอบพร้อมวัด Coverage บนเครื่อง PC ตามวิธีในหน่วยที่ 4 แล้วนับว่าแต่ละไฟล์ใน <code class="inline-code">api/tests/unit</code> และ <code class="inline-code">api/tests/api</code> อยู่ชั้นใดของพีระมิด จดเวลาที่ใช้และตัวเลข Coverage ไว้เทียบ</p>
                        <p>ถาม: ส่วนใดของระบบที่ไม่มีการทดสอบเลย และถ้าส่วนนั้นพัง ผู้ใช้จะเห็นอะไร</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>Coverage และผลทดสอบใน Merge Request (35 นาที)</strong>
                        <p>ให้ Vitest เขียนรายงานเพิ่มสองแบบ คือ cobertura สำหรับ GitLab และ lcov สำหรับ SonarQube ใน <code class="inline-code">api/vitest.config.mjs</code> แก้บรรทัด <code class="inline-code">reporter</code> ของ <code class="inline-code">coverage</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">api/vitest.config.mjs</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>      reporter: ["text", "text-summary", "html", "cobertura", "lcov"],   // คนอ่าน + GitLab + SonarQube</pre>
</div>
                        <p>แล้วแก้งาน <code class="inline-code">test-api</code> ใน <code class="inline-code">.gitlab-ci.yml</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.gitlab-ci.yml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>test-api:
  stage: check
  image: ${HUB}/node:24-alpine
  services:
    - name: ${HUB}/postgres:18-alpine
      alias: db
  variables:
    POSTGRES_USER: score_app
    POSTGRES_PASSWORD: ci-only-password
    POSTGRES_DB: score_db
    DB_HOST: db
    DB_USER: score_app
    DB_PASSWORD: ci-only-password
    DB_NAME: score_db
  cache:
    key:
      files: [api/package-lock.json]
    paths: [.npm/]
  script:
    - cd api
    - npm ci --no-audit --no-fund --cache ../.npm --prefer-offline
    - npx vitest run --coverage --reporter=default --reporter=junit --outputFile.junit=junit.xml
  # ดึงตัวเลขจากบรรทัด "Lines : 92.5%" ไปแสดงใน Merge Request
  coverage: '/^Lines\s*:\s*([\d.]+)%/'
  artifacts:
    when: always
    reports:
      junit: api/junit.xml
      coverage_report:
        coverage_format: cobertura
        path: api/coverage/cobertura-coverage.xml
    paths: [api/coverage/lcov.info]
    expire_in: 7 days</pre>
</div>
                        <p>ส่ง Merge Request แล้วดูว่า GitLab แสดงจำนวนการทดสอบและ Coverage ในหน้า Merge Request ในการทดสอบของบทเรียนนี้ได้ 65 ข้อ และ Coverage ของบรรทัด 95.57%</p>
                        <p><strong>ลองให้ไม่ผ่าน:</strong> ใน Branch ใหม่เพิ่มไฟล์ <code class="inline-code">api/src/lib/rank.js</code> ที่ไม่มีการทดสอบ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">api/src/lib/rank.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// จัดอันดับนักเรียนตามคะแนนรวม คะแนนเท่ากันได้อันดับเดียวกัน
function rankStudents(students, { limit } = {}) {
  if (!Array.isArray(students)) throw new TypeError("students ต้องเป็น Array");
  if (limit !== undefined &amp;&amp; (!Number.isInteger(limit) || limit &lt; 1)) {
    throw new RangeError("limit ต้องเป็นจำนวนเต็มบวก");
  }
  const sorted = [...students].sort((a, b) =&gt; b.total - a.total || a.name.localeCompare(b.name, "th"));
  let rank = 0;
  let prev = null;
  const ranked = sorted.map((s, i) =&gt; {
    if (s.total != prev) rank = i + 1;
    prev = s.total;
    return { ...s, rank };
  });
  return limit ? ranked.slice(0, limit) : ranked;
}

module.exports = { rankStudents };</pre>
</div>
                        <p>ผลที่ควรได้: <code class="inline-code">test-api</code> ล้ม เพราะ Coverage ของ Branch ลดเหลือ 75.14% ต่ำกว่าเกณฑ์ 80% ที่ตั้งไว้ในหน่วยที่ 4 และปุ่ม Merge ถูกล็อก เก็บ Branch นี้ไว้ใช้ต่อในขั้นที่ 3</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ไม่เห็นตัวเลข Coverage</strong> — Regex ใน <code class="inline-code">coverage:</code> ไม่ตรงกับบรรทัด <code class="inline-code">Lines :</code> ใน Log ตรวจว่าเพิ่ม <code class="inline-code">text-summary</code> แล้ว</li>
                                <li><strong>ปุ่ม Merge ยังกดได้แม้ Pipeline ล้ม</strong> — ยังไม่ได้เปิด Pipelines must succeed ตามหน่วยที่ 5</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>Lint และรายงาน Code Quality (40 นาที)</strong>
                        <p>ติดตั้ง ESLint เป็นเครื่องมือของนักพัฒนา (ไม่ไปอยู่ใน Image) โดยใช้ Node ใน Docker บนเครื่อง PC:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell (ที่ราก Project)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker run --rm -v "${PWD}/api:/app" -w /app node:24-alpine npm install -D --no-audit --no-fund eslint@10 @eslint/js@10 globals@17</pre>
</div>
                        <p>คัดลอก <code class="inline-code">api/eslint.config.mjs</code> และ <code class="inline-code">ci/codequality.mjs</code> จากชุดไฟล์ อ่านให้เข้าใจว่ากติกาใดเป็น <code class="inline-code">error</code> และใดเป็น <code class="inline-code">warn</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">api/eslint.config.mjs</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// กติกาของโค้ด API: error ทำให้ Pipeline หยุด ส่วน warn แสดงใน Merge Request แต่ไม่หยุด
import js from "@eslint/js";
import globals from "globals";

const testGlobals = Object.fromEntries(
  ["describe", "it", "test", "expect", "vi", "beforeAll", "beforeEach", "afterAll", "afterEach"].map((name) =&gt; [name, "readonly"]),
);

export default [
  { ignores: ["coverage/**", "node_modules/**"] },
  js.configs.recommended,
  {
    files: ["**/*.js"],
    languageOptions: { sourceType: "commonjs", globals: globals.node },
    rules: {
      "no-unused-vars": ["error", { argsIgnorePattern: "^_" }],
      eqeqeq: "error",                  // ห้ามใช้ == ที่แปลงชนิดข้อมูลเอง
      "no-console": "warn",             // ระบบนี้ใช้ logger
      complexity: ["warn", 10],         // ฟังก์ชันที่มีทางแยกมากเกินไปอ่านและทดสอบยาก
    },
  },
  { files: ["tests/**/*.js"], languageOptions: { globals: testGlobals } },
];</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ci/codequality.mjs</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// แปลงผล ESLint (JSON) เป็นรายงาน Code Quality ที่ GitLab แสดงใน Merge Request
// ใช้: node ci/codequality.mjs eslint.json gl-code-quality.json
import { readFileSync, writeFileSync } from "node:fs";
import { createHash } from "node:crypto";
import { relative } from "node:path";

const [input, output] = process.argv.slice(2);
const root = process.env.CI_PROJECT_DIR ?? process.cwd();
const seen = new Map();
const issues = [];

for (const file of JSON.parse(readFileSync(input, "utf8"))) {
  const path = relative(root, file.filePath).replaceAll("\\", "/");
  for (const m of file.messages) {
    const rule = m.ruleId ?? "parse-error";
    // ไม่ใส่เลขบรรทัดในลายนิ้วมือ ถ้าโค้ดเลื่อนบรรทัด GitLab จะไม่นับว่าเป็นปัญหาใหม่
    const key = `${path}:${rule}:${m.message}`;
    const n = (seen.get(key) ?? 0) + 1;
    seen.set(key, n);
    issues.push({
      type: "issue",
      check_name: rule,
      description: `${m.message} (${rule})`,
      categories: ["Style"],
      severity: m.severity === 2 ? "major" : "minor",
      fingerprint: createHash("sha256").update(`${key}:${n}`).digest("hex").slice(0, 32),
      location: { path, lines: { begin: m.line ?? 1 } },
    });
  }
}

writeFileSync(output, JSON.stringify(issues, null, 2));
const errors = issues.filter((i) =&gt; i.severity === "major").length;
console.log(`Code Quality: ${issues.length} รายการ (error ${errors}, warning ${issues.length - errors})`);
for (const i of issues) console.log(`  ${i.severity === "major" ? "✗" : "!"} ${i.location.path}:${i.location.lines.begin} ${i.description}`);</pre>
</div>
                        <p>เพิ่มงาน <code class="inline-code">lint-api</code> ต่อจาก <code class="inline-code">test-api</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.gitlab-ci.yml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>lint-api:
  stage: check
  image: ${HUB}/node:24-alpine
  cache:
    key:
      files: [api/package-lock.json]
    paths: [.npm/]
    policy: pull
  script:
    - cd api
    - npm ci --no-audit --no-fund --cache ../.npm --prefer-offline
    # เก็บผลไว้ก่อน แปลงเป็นรายงาน แล้วจึงหยุดถ้ามี error
    - npx eslint . --format json --output-file eslint.json &amp;&amp; rc=0 || rc=$?
    - node ../ci/codequality.mjs eslint.json gl-code-quality.json
    - exit $rc
  artifacts:
    when: always
    reports:
      codequality: api/gl-code-quality.json</pre>
</div>
                        <p>รวมเข้า main ก่อน เพื่อให้ main มีรายงานไว้เทียบ ในการทดสอบของบทเรียนนี้พบ warning 4 จุดของ <code class="inline-code">console</code> ใน <code class="inline-code">config.js</code> และสคริปต์สร้างบัญชีครู ให้ทีมตัดสินใจว่าจะแก้ ปิดกติกาเฉพาะไฟล์นั้นพร้อมเหตุผล หรือยอมรับไว้</p>
                        <p>กลับไปที่ Branch ของขั้นที่ 2 ผลที่ควรได้: <code class="inline-code">lint-api</code> ล้มด้วย <code class="inline-code">eqeqeq</code> ที่บรรทัด 11 และหน้า Merge Request แสดงปัญหา Code Quality <strong>ใหม่ 1 รายการ</strong> ส่วน warning 4 จุดเดิมไม่ถูกนับซ้ำ เพราะลายนิ้วมือในรายงานไม่ขึ้นกับเลขบรรทัด แก้เป็น <code class="inline-code">!==</code> แล้วเขียนการทดสอบให้ <code class="inline-code">rankStudents</code> จนทั้งสองด่านผ่าน</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ไม่เห็นส่วน Code Quality ใน Merge Request</strong> — main ยังไม่มีรายงานให้เทียบ ให้รวมงาน <code class="inline-code">lint-api</code> เข้า main ก่อน</li>
                                <li><strong>Cannot find package '@eslint/js'</strong> — ยังไม่ได้ส่ง <code class="inline-code">package.json</code> และ <code class="inline-code">package-lock.json</code> ที่เปลี่ยนแล้วขึ้น Git</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>ติดตั้ง SonarQube บนเครื่อง tools (50 นาที)</strong>
                        <p>ในการทดสอบของบทเรียนนี้ SonarQube ใช้ RAM ราว 2.4 GB แม้จำกัด Java ไว้แล้ว รวมกับ GitLab ราว 3.9 GB และงานของ Runner อีกราว 1 GB จึงเกือบเต็ม 8 GB ถ้าทำได้ให้เพิ่ม RAM ของ tools เป็น 12 GB ก่อน แล้วตั้งค่าที่ Elasticsearch ภายใน SonarQube ต้องการ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>echo vm.max_map_count=524288 | sudo tee /etc/sysctl.d/99-sonarqube.conf
sudo sysctl --system
free -h</pre>
</div>
                        <p>เพิ่มบริการสองตัวใน <code class="inline-code">/opt/infra/compose.yaml</code> ตามไฟล์ <code class="inline-code">infra/compose.sonarqube.yaml</code> และเพิ่มชื่อ Volume ทั้งสามท้ายไฟล์:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/opt/infra/compose.yaml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># เพิ่มต่อท้าย services: ใน /opt/infra/compose.yaml และเพิ่มชื่อ Volume ทั้งสามท้ายไฟล์
  sonar-db:
    image: postgres:18-alpine
    restart: unless-stopped
    environment:
      POSTGRES_USER: sonar
      POSTGRES_PASSWORD: ${SONAR_DB_PASSWORD}
      POSTGRES_DB: sonar
    volumes:
      - sonar_db:/var/lib/postgresql

  sonarqube:
    image: sonarqube:26.12.0.136340-community
    restart: unless-stopped
    depends_on: [sonar-db]
    environment:
      SONAR_JDBC_URL: jdbc:postgresql://sonar-db:5432/sonar
      SONAR_JDBC_USERNAME: sonar
      SONAR_JDBC_PASSWORD: ${SONAR_DB_PASSWORD}
      # จำกัดหน่วยความจำ เพราะเครื่อง tools มี GitLab อยู่แล้ว
      SONAR_WEB_JAVAOPTS: -Xmx512m -Xms128m
      SONAR_CE_JAVAOPTS: -Xmx512m -Xms128m
      SONAR_SEARCH_JAVAOPTS: -Xmx512m -Xms512m
    volumes:
      - sonar_data:/opt/sonarqube/data
      - sonar_extensions:/opt/sonarqube/extensions

# volumes:
#   sonar_db:
#   sonar_data:
#   sonar_extensions:</pre>
</div>
                        <p>สร้างรหัสผ่านของฐานข้อมูลเก็บใน <code class="inline-code">.env</code> โดยไม่แสดงบนจอ เพิ่มชื่อ <code class="inline-code">sonar</code> ใน DNS ของทีมแบบเดียวกับ <code class="inline-code">registry</code> ในหน่วยที่ 4 และเพิ่มเว็บใน Caddy:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd /opt/infra
echo "SONAR_DB_PASSWORD=$(openssl rand -hex 24)" &gt;&gt; .env
cat &gt;&gt; Caddyfile &lt;&lt;'EOF'

# เพิ่มต่อท้าย /opt/infra/Caddyfile
sonar.{$TEAM}.vecskill.ovec {
	tls internal
	reverse_proxy sonarqube:9000
}
EOF
docker compose up -d
docker compose restart caddy
docker compose logs -f sonarqube</pre>
</div>
                        <p>รอจนเห็น <code class="inline-code">SonarQube is operational</code> แล้วเปิด <code class="inline-code">https://sonar.team1.vecskill.ovec</code> เข้าด้วย <code class="inline-code">admin</code> / <code class="inline-code">admin</code> ระบบบังคับให้เปลี่ยนรหัสทันที ให้ใช้รหัสยาวและเก็บไว้ในที่ที่ทีมตกลงกัน</p>
                        <p>สร้าง Project แบบ Local ใช้ Project key <code class="inline-code">team1-devops-project</code> และ Main branch <code class="inline-code">main</code> เลือก New code แบบ Previous version จากนั้นสร้าง <strong>Project Analysis Token</strong> สำหรับ Project นี้ เก็บไว้ใช้ในขั้นถัดไป และตั้ง Project เป็น Private ใน Project Settings → Permissions</p>
                        <p>สุดท้ายให้งานใน Pipeline รู้จักชื่อ <code class="inline-code">sonar</code> โดยเพิ่มชื่อใน <code class="inline-code">extra_hosts</code> ของ Runner <code class="inline-code">test</code> แล้วสั่ง <code class="inline-code">docker compose restart runner</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/opt/infra/runner/config.toml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>    extra_hosts = ["gitlab.team1.vecskill.ovec:10.20.30.11", "sonar.team1.vecskill.ovec:10.20.30.11"]</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>max virtual memory areas vm.max_map_count is too low</strong> — ยังไม่ได้ตั้ง sysctl หรือยังไม่ได้สั่ง <code class="inline-code">sysctl --system</code></li>
                                <li><strong>SonarQube หยุดเองหลังเริ่มไม่นาน</strong> — RAM ไม่พอ ดูด้วย <code class="inline-code">docker stats --no-stream</code> และ <code class="inline-code">dmesg | grep -i oom</code></li>
                                <li><strong>Caddy ตอบ 502</strong> — SonarQube ยังเริ่มไม่เสร็จ ครั้งแรกใช้เวลาหลายนาที</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>ให้ Pipeline รอผลของ SonarQube (35 นาที)</strong>
                        <p>ใน GitLab: Settings → CI/CD → Variables เพิ่ม <code class="inline-code">SONAR_HOST_URL</code> ค่า <code class="inline-code">https://sonar.team1.vecskill.ovec</code> และ <code class="inline-code">SONAR_TOKEN</code> เป็น Token จากขั้นที่ 4 เลือก <strong>Masked and hidden</strong> และ <strong>Protect variable</strong> เพราะงานนี้รันบน main เท่านั้น</p>
                        <p>เพิ่มไฟล์ <code class="inline-code">sonar-project.properties</code> ที่ราก Project แล้วเพิ่มงาน <code class="inline-code">sonarqube</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">sonar-project.properties</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># ค่าของ SonarQube วางไว้ที่รากของ Project
sonar.projectKey=team1-devops-project
sonar.projectName=team1 devops-project
sonar.sources=api/src,web/src
sonar.tests=api/tests
sonar.sourceEncoding=UTF-8
# ใช้ผล Coverage จากงาน test-api ไม่ต้องรันการทดสอบซ้ำ
sonar.javascript.lcov.reportPaths=api/coverage/lcov.info
# ส่วนที่ไม่ได้วัด Coverage ด้วยการทดสอบหน่วย ตรงกับ vitest.config.mjs
sonar.coverage.exclusions=api/src/server.js,api/src/scripts/**,web/**</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.gitlab-ci.yml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># SonarQube Community วิเคราะห์ได้เฉพาะ Branch หลัก จึงเป็นด่านหลังรวม ก่อนสร้าง Image
sonarqube:
  stage: check
  image: ${HUB}/node:24-alpine
  needs: [test-api]
  rules:
    - if: $CI_COMMIT_BRANCH == $CI_DEFAULT_BRANCH
  variables:
    SONAR_USER_HOME: ${CI_PROJECT_DIR}/.sonar
    GIT_DEPTH: 0                     # ใช้ประวัติ Git แยกโค้ดใหม่กับโค้ดเดิม
    NODE_USE_SYSTEM_CA: 1
  cache:
    key: sonar
    paths: [.sonar/cache]
  script:
    # ตัวสแกนดาวน์โหลด Java จาก SonarQube เอง ทั้งสองส่วนต้องเชื่อ CA ของทีม
    - cat "$CI_SERVER_TLS_CA_FILE" &gt;&gt; /etc/ssl/certs/ca-certificates.crt
    - npx -y @sonar/scan@5 -Dsonar.qualitygate.wait=true</pre>
</div>
                        <p>งานนี้ใช้ Image <code class="inline-code">node:24-alpine</code> เดิม แทน Image ของ sonar-scanner ที่ใหญ่ราว 1.4 GB ตัวสแกนจะดาวน์โหลด Java จาก SonarQube ของทีมเอง ครั้งแรกจึงช้ากว่าครั้งต่อไป รวมเข้า main แล้วดู Log ต้องจบด้วย <code class="inline-code">QUALITY GATE STATUS: PASSED</code> และ <code class="inline-code">build-images</code> ทำงานต่อ ในการทดสอบของบทเรียนนี้งาน <code class="inline-code">sonarqube</code> ใช้ราว 50–60 วินาที</p>
                        <p>เปิดหน้า Project ใน SonarQube เทียบ Coverage กับตัวเลขจาก Vitest ในการทดสอบได้ 91.4% กับ 95.57% เพราะ SonarQube รวมทั้งบรรทัดและทางแยกเข้าด้วยกัน เครื่องมือต่างกันจึงวัดต่างกันได้ ให้ทีมตกลงว่าใช้ตัวเลขใดเป็นหลัก</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>PKIX path building failed</strong> — ส่วน Java ไม่เชื่อ CA ของทีม ตรวจว่าบรรทัด <code class="inline-code">cat ... &gt;&gt; /etc/ssl/certs/ca-certificates.crt</code> อยู่ก่อนสั่งสแกน</li>
                                <li><strong>Not authorized</strong> — <code class="inline-code">SONAR_TOKEN</code> ผิด หรือเป็น Protected แต่ Branch ไม่ได้ป้องกัน</li>
                                <li><strong>Could not resolve host: sonar…</strong> — ยังไม่ได้เพิ่ม <code class="inline-code">extra_hosts</code> ของ Runner</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>ข้อผิดพลาดที่ผ่านการทดสอบทุกข้อ (40 นาที)</strong>
                        <p>เพิ่มฟังก์ชันหามัธยฐาน พร้อมการทดสอบที่ครอบคลุมทุกบรรทัด:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">api/src/lib/median.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// มัธยฐานของคะแนน ใช้ในรายงานภาพรวมของห้อง
function median(scores) {
  if (scores.length === 0) return null;
  const sorted = [...scores].sort();
  const mid = Math.floor(sorted.length / 2);
  return sorted.length % 2 ? sorted[mid] : (sorted[mid - 1] + sorted[mid]) / 2;
}

module.exports = { median };</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">api/tests/unit/median.test.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const { median } = require("../../src/lib/median");

describe("median", () =&gt; {
  it.each([
    [[3, 1, 2], 2],
    [[4, 1, 3, 2], 2.5],
    [[], null],
  ])("มัธยฐานของ %j คือ %j", (scores, expected) =&gt; {
    expect(median(scores)).toBe(expected);
  });
});</pre>
</div>
                        <p>ผลที่ควรได้: Merge Request ผ่านทุกด่าน แต่หลังรวม <code class="inline-code">sonarqube</code> ล้มด้วย <code class="inline-code">QUALITY GATE STATUS: FAILED</code> และ <code class="inline-code">build-images</code> ถูกข้าม เปิด SonarQube จะพบ Bug ระดับ Critical ที่บรรทัด 4 ว่า <code class="inline-code">sort()</code> เรียงแบบตัวอักษร ทั้งที่ Coverage ของโค้ดใหม่คือ 100%</p>
                        <p>พิสูจน์ด้วยตัวเองก่อนแก้: <code class="inline-code">[9, 10, 100].sort()</code> ได้ <code class="inline-code">[10, 100, 9]</code> มัธยฐานจึงได้ 100 แทน 10 ข้อมูลทดสอบเป็นเลขหลักเดียวทั้งหมดจึงไม่เคยเห็นปัญหา</p>
                        <p>แก้ผ่าน Merge Request ใหม่ โดย<strong>เพิ่มการทดสอบที่จับข้อผิดพลาดนี้ก่อน</strong> แล้วจึงแก้โค้ด:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">แก้</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// median.js
  const sorted = [...scores].sort((a, b) =&gt; a - b);

// median.test.js เพิ่มกรณี
    [[9, 10, 100], 10],   // ตัวเลขหลายหลัก จับการเรียงแบบตัวอักษร</pre>
</div>
                        <p>ถาม: ถ้าไม่มี SonarQube ใครจะพบข้อผิดพลาดนี้ และพบเมื่อใด ระหว่างที่ main มีรุ่นที่ล้ม ทีมทำอะไรได้บ้างและควรหยุดรวมงานอื่นไหม</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>นโยบายคุณภาพของทีม (20 นาที)</strong>
                        <p>เขียน <code class="inline-code">docs/quality-gates.md</code> ให้ครบ:</p>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li>ด่านทั้งหมด เกณฑ์ และตำแหน่งใน Pipeline</li>
                            <li>ใครเปลี่ยนเกณฑ์หรือปิดกติกาได้ และต้องบันทึกเหตุผลที่ใด</li>
                            <li>ทำอย่างไรเมื่อพบการทดสอบที่ผลไม่แน่นอน และเมื่อ main ล้มที่ SonarQube</li>
                            <li>เวลาของ Pipeline ใน Merge Request และบน main ที่ทีมยอมรับได้ ในการทดสอบของบทเรียนนี้คือราว 45 วินาที และราว 2 นาทีรวมการสร้าง Image</li>
                        </ul>
                        <p>ตรวจว่าไม่มี Token ของ SonarQube อยู่ในไฟล์ใดของ Project แล้วส่ง Merge Request ของเอกสารนี้</p>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมการทดสอบส่วนใหญ่ควรเป็นการทดสอบหน่วย ไม่ใช่การทดสอบผ่านหน้าจอ</summary><p style="margin:8px 0 0;">เร็ว ถูก และชี้จุดที่ผิดได้ชัด การทดสอบผ่านหน้าจอช้าและพังง่าย จึงเหลือไว้เฉพาะเส้นทางสำคัญ</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไม warning ของ ESLint จึงไม่ควรหยุด Pipeline ทุกตัว</summary><p style="margin:8px 0 0;">บางกรณีมีเหตุผลที่ดี ถ้าทุกตัวหยุดงาน คนจะปิดกติกาทิ้ง ควรแสดงให้เห็นแล้วตัดสินใจใน Review</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมด่าน SonarQube ในหน่วยนี้อยู่บน main ไม่ใช่ใน Merge Request</summary><p style="margin:8px 0 0;">รุ่น Community วิเคราะห์ได้เฉพาะ Branch หลัก จึงวางไว้หลังรวมแต่ก่อนสร้าง Image ซึ่งยังทันก่อนถึง Staging</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">Coverage ของโค้ดใหม่ 100% แต่ยังมีข้อผิดพลาด เป็นไปได้อย่างไร</summary><p style="margin:8px 0 0;">Coverage วัดว่าบรรทัดถูกรัน ไม่ได้วัดว่าข้อมูลทดสอบครอบคลุมกรณีที่ทำให้ผิด เช่น ข้อมูลเลขหลักเดียวกับ sort()</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">การตัดสินที่โค้ดใหม่ช่วยทีมที่มีโค้ดเก่าจำนวนมากอย่างไร</summary><p style="margin:8px 0 0;">เริ่มใช้ด่านได้ทันทีโดยไม่ต้องแก้ของเก่าทั้งหมดก่อน และคุณภาพจะดีขึ้นตามส่วนที่ถูกแก้</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">พบการทดสอบที่ผลไม่แน่นอน ควรทำอย่างไร</summary><p style="margin:8px 0 0;">หาสาเหตุ เช่น เวลา ข้อมูลค้าง หรือไม่ได้ await ถ้าแก้ทันทีไม่ได้ให้แยกออกพร้อมผู้รับผิดชอบและกำหนดวัน ไม่ใช้การรันซ้ำซ่อนไว้</p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 6: ด่านคุณภาพของทีม</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> งานทีม ส่งเป็นลิงก์ใน GitLab ของทีมก่อนเรียนสัปดาห์ที่ 8:</p>
                <ul style="margin-left: 20px;">
                    <li><strong>Pipeline ที่มีด่านครบ</strong> ผลทดสอบ Coverage Lint และ SonarQube พร้อมภาพหน้า Merge Request</li>
                    <li><strong>หลักฐานว่าด่านหยุดงานได้จริง</strong> Merge Request ที่ถูกล็อก และ Pipeline บน main ที่ถูกหยุดก่อนสร้าง Image</li>
                    <li><strong>การตัดสินใจเรื่อง warning เดิม</strong> พร้อมเหตุผล</li>
                    <li><strong><code class="inline-code">docs/quality-gates.md</code></strong></li>
                    <li><strong>รายบุคคล:</strong> เลือกการทดสอบ 1 ข้อในชุด score-system อธิบายว่าอยู่ชั้นใดของพีระมิด และมีโอกาสให้ผลไม่แน่นอนจากสาเหตุใด</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 10 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• ด่านใน Merge Request ทำงานและแสดงผลถูกต้อง (3 คะแนน)</li>
                    <li>• SonarQube ทำงานและหยุด main ได้จริง (3 คะแนน)</li>
                    <li>• นโยบายและการตัดสินใจมีเหตุผล (2 คะแนน)</li>
                    <li>• คำอธิบายรายบุคคลถูกต้อง (2 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="assets/js/qa-practice.js?v=<?php echo filemtime(__DIR__ . "/assets/js/qa-practice.js"); ?>"></script>
</body>

</html>
