<?php
$base_dir = "../";
$active_nav = "devops";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 8: Infrastructure as Code</title>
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
            <h2>หน่วยที่ 8: Infrastructure as Code</h2>
            <p>สัปดาห์ที่ 10 | เวลาเรียน 5 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 4 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>เขียนสภาพที่ต้องการ ไม่ใช่ขั้นตอน</strong> เครื่องมือหาเองว่าต้องเปลี่ยนอะไรให้ตรง</p>
                    <p><strong>รันซ้ำกี่ครั้งก็ต้องได้ผลเดิม</strong> ครั้งที่สองที่ไม่มีอะไรเปลี่ยนคือหลักฐานว่าโค้ดถูก</p>
                    <p><strong>เครื่องที่ถูกแก้ด้วยมือคือเครื่องที่ไม่มีใครรู้จักจริง</strong> ทุกการเปลี่ยนต้องผ่านโค้ดและ Merge Request</p>
                </div>
            </section>

            <div class="link-course-box">
                📦 <strong>ต่อจากหน่วยที่ 2–7</strong>
                <p style="margin: 8px 0 0;">หน่วยนี้นำทุกสิ่งที่ทีมทำด้วยมือกับเครื่อง staging และ production ตั้งแต่<a href="unit02.php">หน่วยที่ 2</a>ถึง<a href="unit07.php">หน่วยที่ 7</a> มาเขียนเป็นโค้ดใน Project ใหม่ชื่อ <code class="inline-code">infra</code> ไฟล์ทั้งหมดอยู่ใน <a href="assets/lab/iac-kit.zip" download>iac-kit.zip</a></p>
            </div>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบาย Desired state และ Idempotent ได้<br>2. แยกหน้าที่ของ OpenTofu กับ Ansible ได้<br>3. อธิบายความเสี่ยงของ State และวิธีเก็บความลับได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. ตั้งค่าเครื่องด้วย Ansible โดยตรวจก่อนแก้ได้<br>2. อ่านผล tofu plan และสร้าง VM จากโค้ดได้<br>3. ตรวจหา Drift ด้วยมือและตามเวลาได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. ไม่แก้เครื่องด้วยมือโดยไม่บันทึกกลับเป็นโค้ด<br>2. อ่านผล plan และ diff ทุกบรรทัดก่อนสั่งจริง</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 8</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-8-1">เรื่องที่ 8.1: Desired state</a></li>
                    <li><a href="#topic-8-2">เรื่องที่ 8.2: Idempotent</a></li>
                    <li><a href="#topic-8-3">เรื่องที่ 8.3: OpenTofu กับ Ansible</a></li>
                    <li><a href="#topic-8-4">เรื่องที่ 8.4: State และความลับ</a></li>
                    <li><a href="#topic-8-5">เรื่องที่ 8.5: Drift</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: เครื่องของทีมเป็นโค้ด (9 ขั้นตอน)</a></li>
                    <li><a href="#review">คำถามทบทวน</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>หน่วยนี้มี<strong>แบบฝึก 3 ชุด</strong>ในหน้าเว็บ: คำสั่งใดรันซ้ำได้, งานใดเป็นของเครื่องมือใด และอ่านผล tofu plan</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <h4 class="topic-title" id="topic-8-1">เรื่องที่ 8.1: Desired state</h4>
                <p>ตั้งแต่หน่วยที่ 2 ทีมตั้งค่าเครื่องด้วยการพิมพ์คำสั่งทีละบรรทัด ผลคือเครื่องแต่ละเครื่องกลายเป็น <strong>Snowflake</strong> ไม่มีสองเครื่องที่เหมือนกันจริง และไม่มีใครตอบได้ว่าถ้าเครื่องหายต้องทำอะไรบ้าง <strong>Infrastructure as Code</strong> เปลี่ยนจากการบอกขั้นตอนเป็นการเขียน<strong>สภาพที่ต้องการ</strong> แล้วให้เครื่องมือหาเองว่าต้องเปลี่ยนอะไร</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="26%">แบบ</th><th width="40%">ตัวอย่าง</th><th>ข้อสังเกต</th></tr>
                    <tr><td>สั่งทีละขั้น (Imperative)</td><td><code class="inline-code">useradd deploy</code> แล้ว <code class="inline-code">usermod -aG docker deploy</code></td><td>ต้องรู้ว่าเครื่องตอนนี้เป็นอย่างไร</td></tr>
                    <tr><td>ประกาศสภาพ (Declarative)</td><td>ต้องมีผู้ใช้ deploy อยู่ในกลุ่ม docker</td><td>เครื่องมือตรวจแล้วทำเฉพาะส่วนที่ขาด</td></tr>
                </table>
                <p>เมื่อเครื่องสร้างจากโค้ดได้ เราจะดูแลเครื่องเหมือนฝูงสัตว์ (Cattle) ไม่ใช่สัตว์เลี้ยง (Pets) เครื่องที่เสียให้สร้างใหม่จากโค้ด แทนการนั่งซ่อมทีละจุด แต่ต้องรู้เสมอว่า<strong>ข้อมูลอยู่ที่ไหน</strong> เพราะโค้ดสร้างเครื่องได้ แต่สร้างข้อมูลของผู้ใช้คืนไม่ได้</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit08-flow.svg" alt="โค้ดใน Git ผ่าน OpenTofu สร้าง VM เปล่าบน Proxmox แล้ว Ansible ตั้งค่าเครื่องผ่าน SSH จนพร้อมให้ Pipeline ติดตั้งแอป" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 8.1:</strong> สองเครื่องมือ สองหน้าที่
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <h4 class="topic-title" id="topic-8-2">เรื่องที่ 8.2: Idempotent</h4>
                <p><strong>Idempotent</strong> คือรันกี่ครั้งก็ได้ผลเหมือนรันครั้งเดียว เป็นคุณสมบัติที่ทำให้กล้ารันโค้ดกับเครื่องที่ใช้งานอยู่ เพราะถ้าเครื่องตรงอยู่แล้วก็จะไม่มีอะไรเปลี่ยน ลองแยกคำสั่งเหล่านี้:</p>
                <div id="idem-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <p>ผลของ Ansible บอกเป็นตัวเลข <code class="inline-code">changed=</code> การรันครั้งที่สองที่ได้ <code class="inline-code">changed=0</code> คือหลักฐานว่าโค้ด Idempotent ถ้ายังมีงานที่ changed ทุกครั้ง แปลว่างานนั้นเขียนผิด หรือมีบางอย่างแก้เครื่องกลับทุกครั้ง</p>
                <h4 class="topic-title" id="topic-8-3">เรื่องที่ 8.3: OpenTofu กับ Ansible</h4>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="14%">เครื่องมือ</th><th width="34%">หน้าที่</th><th width="26%">ทำงานอย่างไร</th><th>หมายเหตุ</th></tr>
                    <tr><td>OpenTofu</td><td>สร้าง แก้ และลบทรัพยากรผ่าน API เช่น VM, ดิสก์, เครือข่าย</td><td>plan แล้ว apply จำไว้ใน State</td><td>โอเพนซอร์สภายใต้ Linux Foundation ใช้ภาษาเดียวกับ Terraform</td></tr>
                    <tr><td>Ansible</td><td>ตั้งค่าภายในเครื่องที่เปิดอยู่ เช่น แพ็กเกจ ไฟล์ ผู้ใช้ บริการ</td><td>เข้าทาง SSH ไม่ต้องติดตั้งอะไรบนเครื่องปลายทาง</td><td>ใช้ --check --diff ดูก่อนได้</td></tr>
                </table>
                <div id="tool-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <p>ก่อนสั่งจริงทุกครั้ง OpenTofu จะแสดง <strong>plan</strong> สัญลักษณ์หน้าบรรทัดบอกว่าจะเกิดอะไรกับเครื่อง ผู้ตรวจ Merge Request ต้องอ่านให้เป็น:</p>
                <div id="plan-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <h4 class="topic-title" id="topic-8-4">เรื่องที่ 8.4: State และความลับ</h4>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit08-state.svg" alt="สมาชิก A สั่ง apply ขณะที่สมาชิก B ต้องรอเพราะ State ถูกล็อก State อยู่ใน GitLab เข้ารหัสและมีประวัติ และชี้ไปยัง VM จริงบน Proxmox" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 8.2:</strong> State ต้องมีที่เดียว ล็อกได้ และเข้ารหัส
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="30%">ปัญหา</th><th width="34%">ผลที่เกิด</th><th>วิธีในหน่วยนี้</th></tr>
                    <tr><td>เก็บ State ในเครื่องของคนเดียว</td><td>คนอื่นสั่งไม่ได้ หรือสั่งแล้วสร้างเครื่องซ้ำ</td><td>เก็บใน GitLab ของทีม (มีใน CE)</td></tr>
                    <tr><td>สองคนสั่งพร้อมกัน</td><td>State เสีย ไม่ตรงกับของจริง</td><td>ล็อกอัตโนมัติ ค้างเมื่อใดใช้ force-unlock</td></tr>
                    <tr><td>State มีข้อมูลทุกอย่างในรูปข้อความ</td><td>ใครอ่านได้ก็เห็นค่าที่ส่งเข้าไป</td><td>เปิดการเข้ารหัสของ OpenTofu</td></tr>
                    <tr><td>ใส่ Token หรือรหัสผ่านลงในไฟล์ .tf</td><td>หลุดไปกับ Git ตลอดกาล</td><td>ส่งผ่านตัวแปรสภาพแวดล้อม</td></tr>
                    <tr><td>รหัสผ่านใน Ansible</td><td>เห็นในไฟล์และ Log</td><td>Ansible Vault และ no_log</td></tr>
                </table>
                <p>ความลับยังต้องมีที่อยู่สักแห่ง ในหน่วยนี้คือรหัสของ Vault และรหัสเข้ารหัส State ซึ่งต้องเก็บในที่ที่ทีมตกลงกัน เช่น Password manager ของทีม และให้เฉพาะคนที่ต้องใช้ ถ้าหายจะเปิด Vault และ State ไม่ได้อีกเลย</p>
                <h4 class="topic-title" id="topic-8-5">เรื่องที่ 8.5: Drift</h4>
                <p><strong>Drift</strong> คือเครื่องจริงค่อย ๆ ต่างไปจากโค้ด มักเกิดจากการแก้ด้วยมือตอนรีบแก้ปัญหา แล้วลืมบันทึกกลับ ครั้งต่อไปที่รันโค้ด การแก้นั้นจะถูกทับโดยไม่มีใครรู้ หรือแย่กว่านั้นคืออยู่รอดไปเงียบ ๆ:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit08-drift.svg" alt="โค้ดเขียนเรื่อง SSH สิทธิ์ deploy-app และ config.json ไว้ จึงจับได้เมื่อถูกแก้ แต่ไม่ได้เขียนเรื่องพอร์ต 8080 และกลุ่มของผู้ใช้ mind จึงมองไม่เห็น" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 8.3:</strong> ผลจริงจากการทดสอบของบทเรียนนี้
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="20%">วิธี</th><th width="48%">ทำอย่างไร</th><th>ข้อควรรู้</th></tr>
                    <tr><td>ตรวจตามเวลา</td><td>รัน --check หรือ plan ทุกวัน แจ้งเมื่อไม่ตรง</td><td>เห็นช้าสุดหนึ่งวัน</td></tr>
                    <tr><td>ห้ามแก้ด้วยมือ</td><td>ปิดสิทธิ์ sudo ของคนทั่วไป ให้แก้ผ่าน Merge Request</td><td>ต้องมีทางฉุกเฉินที่บันทึกไว้</td></tr>
                    <tr><td>Immutable</td><td>ไม่แก้เครื่องเลย สร้างใหม่แทนทุกครั้ง</td><td>เป็นแนวทางของ Container และ Kubernetes ในหน่วยที่ 10</td></tr>
                </table>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน</h3>
                <p>รวม 4 ชั่วโมง ตัวอย่างใช้ค่าของ<strong>ทีมที่ 1</strong> เครื่องมือทั้งหมดรันใน Container บนเครื่อง tools จึงไม่ต้องติดตั้ง OpenTofu หรือ Ansible ลงเครื่อง ขั้นที่ 7–8 ต้องใช้ Token ของ Proxmox ที่ครูสร้างให้ด้วยไฟล์ <code class="inline-code">proxmox-team.sh</code> ในชุดไฟล์</p>
                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>Project infra (20 นาที)</strong>
                        <p>ใน GitLab สร้าง Project <code class="inline-code">infra</code> แบบ Private ในกลุ่มของทีม ป้องกัน main ตามหน่วยที่ 3 และเปิด Pipelines must succeed แล้วส่งชุดไฟล์ขึ้นจากเครื่อง tools:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd ~ &amp;&amp; unzip iac-kit.zip &amp;&amp; cd iac-kit
mv gitlab-ci.yml .gitlab-ci.yml
git init -b main &amp;&amp; git add . &amp;&amp; git commit -m "Start infrastructure code"
git remote add origin https://gitlab.team1.vecskill.ovec/team1/infra.git
git push -u origin main</pre>
</div>
                        <p>ให้ Runner สองตัวของหน่วยที่ 5 ทำงานกับ Project นี้ด้วย: Settings → CI/CD → Runners ในรายการ Project runners ของ Project อื่น กด <strong>Enable for this project</strong> ทั้ง <code class="inline-code">test</code> และ <code class="inline-code">build</code></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>กุญแจของ Ansible และเครื่องมือ (25 นาที)</strong>
                        <p>สร้างกุญแจเฉพาะของ Ansible บนเครื่อง tools และจดลายนิ้วมือของทั้งสองเครื่อง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh-keygen -t ed25519 -N "" -C ansible@tools -f ~/.ssh/ansible
ssh-keyscan -t ed25519 10.20.30.12 10.20.30.13 &gt;&gt; ~/.ssh/known_hosts
cat ~/.ssh/ansible.pub</pre>
</div>
                        <p>จาก PC ที่เข้าได้อยู่แล้ว เพิ่มกุญแจนี้ให้ผู้ใช้ <code class="inline-code">mind</code> ของทั้งสองเครื่อง Production รับ SSH จาก tools เท่านั้นจึงต้องผ่าน <code class="inline-code">-J</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh mind@10.20.30.12 "echo 'วางกุญแจ ansible.pub' &gt;&gt; ~/.ssh/authorized_keys"
ssh -J mind@10.20.30.11 mind@10.20.30.13 "echo 'วางกุญแจ ansible.pub' &gt;&gt; ~/.ssh/authorized_keys"</pre>
</div>
                        <p>สร้าง Image ของ Ansible จาก <code class="inline-code">Dockerfile</code> ในชุดไฟล์ แล้วตั้งคำสั่งสั้น <code class="inline-code">ans</code> ไว้ใช้ทั้งหน่วย:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ansible/Dockerfile</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># เครื่องมือ Ansible ของทีม ใช้ได้ทั้งบน PC, เครื่อง tools และใน Pipeline
FROM python:3.13-alpine
RUN apk add --no-cache openssh-client git \
 &amp;&amp; pip install --no-cache-dir ansible-core==2.22.1
COPY requirements.yml /tmp/requirements.yml
RUN ansible-galaxy collection install -r /tmp/requirements.yml -p /usr/share/ansible/collections
# ไฟล์บน Windows ผ่าน Docker Desktop ถูกมองว่าเขียนได้ทุกคน Ansible จะไม่อ่าน ansible.cfg เอง จึงระบุไว้ตรง ๆ
ENV ANSIBLE_CONFIG=/work/ansible.cfg PYTHONWARNINGS="ignore:DSA is deprecated"
WORKDIR /work</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd ~/iac-kit/ansible
docker build -t iac-ansible .
ans() { docker run --rm -it -v "$PWD:/work" -v "$HOME/.ssh:/root/.ssh:ro" \
  -e ANSIBLE_PRIVATE_KEY_FILE=/root/.ssh/ansible iac-ansible "$@"; }
ans ansible app -m ping</pre>
</div>
                        <p>ต้องได้ <code class="inline-code">pong</code> ทั้งสองเครื่อง เพิ่มบรรทัด <code class="inline-code">ans() ...</code> ลงใน <code class="inline-code">~/.bashrc</code> เพื่อใช้ครั้งต่อไป</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>Host key verification failed</strong> — ยังไม่ได้ ssh-keyscan หรือเครื่องถูกสร้างใหม่ ให้เทียบลายนิ้วมือก่อนเพิ่ม</li>
                                <li><strong>Bad owner or permissions on /root/.ssh/config</strong> — มีไฟล์ ~/.ssh/config ที่ Container อ่านในฐานะ root ไม่ได้ ให้ย้ายไฟล์นั้นออกจาก ~/.ssh ชั่วคราว</li>
                                <li><strong>Permission denied (publickey)</strong> กับ production — ลืม <code class="inline-code">-J</code> ตอนเพิ่มกุญแจ หรือ Firewall รับเฉพาะ 10.20.30.11</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>Inventory, Role และ Vault (40 นาที)</strong>
                        <p>อ่านโครงของโค้ด เริ่มจากรายชื่อเครื่อง ค่าของทั้งทีม และค่าเฉพาะเครื่อง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ansible/inventory.ini</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>[app]
staging    ansible_host=10.20.30.12
production ansible_host=10.20.30.13</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ansible/group_vars/all/main.yml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>team: 1
domain: "team{{ team }}.vecskill.ovec"
lan_net: "10.20.30.0/25"
tools_ip: "10.20.30.{{ team }}1"
registry: "registry.{{ domain }}"
image_repo: "{{ registry }}/team{{ team }}/devops-project"
timezone: Asia/Bangkok</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ansible/host_vars/production.yml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh_from: "{{ tools_ip }}"   # Production รับ SSH จาก tools เท่านั้น ตามหน่วยที่ 2
site: "app.{{ domain }}"
deploy_key: "ssh-ed25519 AAAA... gitlab-ci-production"</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ansible/site.yml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># สภาพที่ต้องการของเครื่อง staging และ production ทั้งหมดอยู่ในไฟล์นี้
- name: Configure application servers
  hosts: app
  become: true
  roles:
    - base
    - docker
    - deploy</pre>
</div>
                        <p>Role <code class="inline-code">base</code> คือสิ่งที่ทีมทำด้วยมือในหน่วยที่ 2 สังเกตว่าทุกงานเขียนเป็นสภาพที่ต้องการ และใช้ชื่อไฟล์เดิมของหน่วยที่ 2 เพื่อรับช่วงต่อ ไม่ใช่สร้างไฟล์ซ้ำ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ansible/roles/base/tasks/main.yml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>- name: Install base packages
  ansible.builtin.apt:
    name: [ca-certificates, curl, ufw, unattended-upgrades]
    update_cache: true
    cache_valid_time: 3600

- name: Set timezone
  community.general.timezone:
    name: "{{ timezone }}"

- name: Harden SSH
  ansible.builtin.copy:
    dest: /etc/ssh/sshd_config.d/00-team.conf   # ชื่อเดียวกับที่ทำด้วยมือในหน่วยที่ 2
    content: |
      # จัดการโดย Ansible แก้ที่ infra/ansible เท่านั้น
      PermitRootLogin no
      PasswordAuthentication no
      KbdInteractiveAuthentication no
    mode: "0644"
    validate: /usr/sbin/sshd -t -f %s
  notify: Restart ssh

- name: Allow SSH only from where this machine expects it
  community.general.ufw:
    rule: allow
    port: "22"
    proto: tcp
    from_ip: "{{ ssh_from }}"

- name: Allow HTTP and HTTPS from the course network
  community.general.ufw:
    rule: allow
    port: "80,443"
    proto: tcp
    from_ip: "{{ lan_net }}"

- name: Deny everything else and enable the firewall
  community.general.ufw:
    state: enabled
    policy: deny
    direction: incoming</pre>
</div>
                        <p>Role <code class="inline-code">docker</code> และ <code class="inline-code">deploy</code> คือสิ่งที่ทำในหน่วยที่ 2, 4 และ 7 อ่านใน <code class="inline-code">roles/</code> แล้วเติมของที่ต้องมีให้ครบ:</p>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li>วางกุญแจสาธารณะ <code class="inline-code">ci-staging.pub</code> และ <code class="inline-code">ci-production.pub</code> จากหน่วยที่ 7 ลงใน <code class="inline-code">deploy_key</code> ของ host_vars</li>
                            <li>คัดลอก <code class="inline-code">/opt/infra/team-root.crt</code> ไปที่ <code class="inline-code">ansible/files/</code></li>
                            <li>คัดลอก <code class="inline-code">compose.yaml</code>, <code class="inline-code">Caddyfile</code> และโฟลเดอร์ <code class="inline-code">db/</code> จาก <code class="inline-code">deploy/</code> ของ devops-project ไปที่ <code class="inline-code">roles/deploy/files/app/</code></li>
                        </ul>
                        <p>ความลับรวมไว้ในไฟล์เดียวแล้วเข้ารหัส ค่าใน <code class="inline-code">vault_app_secrets</code> <strong>ต้องเป็นค่าเดิม</strong>จาก <code class="inline-code">/opt/app/.env</code> ของแต่ละเครื่อง ถ้าเปลี่ยน ฐานข้อมูลที่มีอยู่จะเข้าไม่ได้ ดูค่าเดิมด้วย <code class="inline-code">sudo grep -E '^(DB_PASSWORD|JWT_SECRET)=' /opt/app/.env</code> โดยไม่เปิดขึ้นจอให้คนอื่นเห็น:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ansible/group_vars/all/vault.yml.example</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># คัดลอกเป็น vault.yml ใส่ค่าจริง แล้วสั่ง ansible-vault encrypt group_vars/all/vault.yml
vault_registry_user: gitlab+deploy-token-1
vault_registry_token: ใส่_Deploy_token_แบบ_read_registry
# ต้องเป็นค่าเดียวกับใน /opt/app/.env ของเครื่องที่มีอยู่
vault_app_secrets:
  staging:
    db_password: ค่าเดิมจาก_staging
    jwt_secret: ค่าเดิมจาก_staging
  production:
    db_password: ค่าเดิมจาก_production
    jwt_secret: ค่าเดิมจาก_production</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cp group_vars/all/vault.yml.example group_vars/all/vault.yml
nano group_vars/all/vault.yml
ans ansible-vault encrypt group_vars/all/vault.yml
head -1 group_vars/all/vault.yml</pre>
</div>
                        <p>บรรทัดแรกต้องเป็น <code class="inline-code">$ANSIBLE_VAULT;1.1;AES256</code> จึงส่งขึ้น Git ได้ เก็บรหัสของ Vault ไว้ใน Password manager ของทีม</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>ตรวจก่อนแก้ (25 นาที)</strong>
                        <p>รันแบบ <code class="inline-code">--check --diff</code> ซึ่งไม่แก้อะไร แต่บอกว่าจะเปลี่ยนอะไรและเปลี่ยนเป็นอะไร:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ans ansible-playbook site.yml --check --diff --ask-vault-pass</pre>
</div>
                        <p>ในการทดสอบของบทเรียนนี้กับเครื่องที่ตั้งตามหน่วยที่ 2–7 ได้ <code class="inline-code">changed=14</code> ต่อเครื่อง เช่น เขตเวลา, ไฟล์ docker.list เดิมที่จะถูกแทนด้วย docker.sources และหัวข้อความในไฟล์ SSH ส่วนกฎ Firewall และผู้ใช้ deploy ไม่เปลี่ยนเพราะตรงอยู่แล้ว ให้ทีมอ่านทุกจุดแล้วตอบว่าจุดใดคือความต่างที่ตั้งใจ และจุดใดคือของที่ทำด้วยมือไม่เหมือนกันสองเครื่อง</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>python3-apt must be installed to use check mode</strong> — Ubuntu Server ปกติมีอยู่แล้ว ถ้าไม่มีให้ติดตั้งด้วยมือครั้งเดียว</li>
                                <li><strong>Attempting to decrypt but no vault secrets found</strong> — ลืม <code class="inline-code">--ask-vault-pass</code></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>สั่งจริงและรันซ้ำ (20 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>time ans ansible-playbook site.yml --ask-vault-pass
time ans ansible-playbook site.yml --ask-vault-pass</pre>
</div>
                        <p>ครั้งที่สองต้องได้ <code class="inline-code">changed=0</code> ทั้งสองเครื่อง ในการทดสอบของบทเรียนนี้ครั้งแรกใช้ราว 44 วินาที ครั้งที่สองราว 26 วินาที จากนั้นเปิด <code class="inline-code">https://staging.team1.vecskill.ovec</code> ตรวจว่าแอปยังทำงาน</p>
                        <p>ใน <code class="inline-code">ansible.cfg</code> มี <code class="inline-code">force_handlers = True</code> เพราะระหว่างทดสอบพบว่าถ้างานถัดไปล้ม Handler ที่รีสตาร์ต sshd จะไม่ทำงาน ไฟล์บนดิสก์ถูกแล้วแต่ sshd ยังรับรหัสผ่านอยู่ และ <code class="inline-code">sshd -T</code> ซึ่งอ่านจากไฟล์ก็ไม่เห็นปัญหานี้</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>ตามหา Drift (30 นาที)</strong>
                        <p>ให้สมาชิกหนึ่งคนแก้เครื่อง staging ด้วยมือ 4 จุดโดยไม่บอกคนอื่น:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง staging (คนแก้)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo sed -i 's/PasswordAuthentication no/PasswordAuthentication yes/' /etc/ssh/sshd_config.d/00-team.conf
sudo chmod 777 /usr/local/bin/deploy-app
sudo ufw allow 8080/tcp
sudo usermod -aG docker mind</pre>
</div>
                        <p>คนอื่นในทีมหาให้เจอด้วย <code class="inline-code">ans ansible-playbook site.yml --check --diff --ask-vault-pass --limit staging</code> ในการทดสอบของบทเรียนนี้จับได้ 2 จุด คือ SSH ซึ่งเห็นบรรทัดที่ต่าง และสิทธิ์ของ deploy-app ส่วนพอร์ต 8080 และกลุ่มของ mind มองไม่เห็น เพราะโค้ดไม่ได้เขียนถึง</p>
                        <p>สั่งจริงเพื่อคืนสองจุดแรก แล้วทีมตัดสินใจว่าสองจุดหลังจะแก้ด้วยมือ หรือเพิ่มเป็นโค้ด เช่น ระบุสมาชิกของกลุ่ม docker ให้ครบ บันทึกเหตุผลใน Merge Request</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>OpenTofu: plan ก่อนสร้าง (40 นาที)</strong>
                        <p>ครูให้ Token ของ Proxmox, ที่อยู่ API และใบรับรอง <code class="inline-code">pve-root-ca.pem</code> กับทีม Token สร้างและแก้ VM ได้เฉพาะใน Pool ของทีม อ่านโค้ดที่ใช้สร้างเครื่องทั้งสอง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">tofu/variables.tf (บางส่วน)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># เครื่องทั้งหมดของทีม: เพิ่มหรือลดเครื่องที่นี่ที่เดียว
variable "machines" {
  type = map(object({
    host   = number # เลขท้ายของ IP: 2 คือ 10.20.30.{team}2
    cores  = number
    memory = number # MB
    disk   = number # GB
  }))
  default = {
    staging    = { host = 2, cores = 2, memory = 2048, disk = 25 }
    production = { host = 3, cores = 2, memory = 2048, disk = 25 }
  }
}</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">tofu/main.tf</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>provider "proxmox" {
  endpoint = var.proxmox_endpoint
  # Token อ่านจากตัวแปรสภาพแวดล้อม PROXMOX_VE_API_TOKEN ไม่เขียนลงไฟล์
  insecure = false
}

locals {
  domain = "team${var.team}.vecskill.ovec"
  ip     = { for name, m in var.machines : name =&gt; "10.20.30.${var.team}${m.host}" }
}

resource "proxmox_virtual_environment_vm" "app" {
  for_each = var.machines

  name        = "team${var.team}-${each.key}"
  description = "สร้างด้วย OpenTofu จาก infra/tofu ห้ามแก้ในหน้าเว็บ"
  tags        = ["team${var.team}", each.key, "opentofu"]
  node_name   = var.node
  pool_id     = "team${var.team}"
  vm_id       = 100 * var.team + 10 + each.value.host # เช่น ทีม 1 staging = 112
  on_boot     = true
  protection  = each.key == "production" # Proxmox ไม่ยอมให้ลบเครื่องจริงโดยไม่ตั้งใจ

  clone {
    vm_id = var.template_id
    full  = true
  }

  cpu {
    cores = each.value.cores
    type  = "x86-64-v2-AES"
  }

  memory {
    dedicated = each.value.memory
  }

  disk {
    datastore_id = "local-lvm"
    interface    = "scsi0"
    size         = each.value.disk
  }

  # การ์ดที่ 1 ออก Internet, การ์ดที่ 2 วง Private ของวิชา (ตามหน่วยที่ 2)
  network_device {
    bridge = "vmbr0"
  }
  network_device {
    bridge = "vmbr1"
  }

  initialization {
    ip_config {
      ipv4 {
        address = "dhcp"
      }
    }
    ip_config {
      ipv4 {
        address = "${local.ip[each.key]}/25"
      }
    }
    dns {
      domain  = local.domain
      servers = ["10.20.30.${var.team}1"]
    }
    user_account {
      username = "mind"
      keys     = [trimspace(var.ssh_public_key)]
    }
  }

  # ต้นแบบไม่มี qemu-guest-agent จึงไม่ให้รอรายงาน IP จาก Agent
  agent {
    enabled = false
  }
}

output "machines" {
  value = { for name, vm in proxmox_virtual_environment_vm.app : name =&gt; { id = vm.vm_id, ip = local.ip[name] } }
}</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">tofu/versions.tf</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>terraform {
  required_version = "&gt;= 1.10"
  # State เก็บใน GitLab ของทีม ค่าที่อยู่ส่งตอน tofu init
  backend "http" {}

  # เข้ารหัส State และ Plan ก่อนออกจากเครื่อง เพราะมีข้อมูลของทุกเครื่องอยู่ในนั้น
  encryption {
    key_provider "pbkdf2" "team" {
      passphrase = var.state_passphrase
    }
    method "aes_gcm" "team" {
      keys = key_provider.pbkdf2.team
    }
    state {
      method   = method.aes_gcm.team
      enforced = true
    }
    plan {
      method   = method.aes_gcm.team
      enforced = true
    }
  }

  required_providers {
    proxmox = {
      source  = "bpg/proxmox"
      version = "~&gt; 0.126"
    }
  }
}</pre>
</div>
                        <p>ความลับทั้งหมดอยู่ในไฟล์บนเครื่อง tools ที่อ่านได้คนเดียว ไม่อยู่ใน Git State เก็บใน GitLab ของ Project infra ซึ่งดูได้ที่ Operate → Terraform states:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">~/.tofu.env บนเครื่อง tools (chmod 600)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>PROXMOX_VE_API_TOKEN=team1-tofu@pve!opentofu=ค่าที่ครูให้
TF_HTTP_ADDRESS=https://gitlab.team1.vecskill.ovec/api/v4/projects/team1%2Finfra/terraform/state/main
TF_HTTP_LOCK_ADDRESS=https://gitlab.team1.vecskill.ovec/api/v4/projects/team1%2Finfra/terraform/state/main/lock
TF_HTTP_UNLOCK_ADDRESS=https://gitlab.team1.vecskill.ovec/api/v4/projects/team1%2Finfra/terraform/state/main/lock
TF_HTTP_LOCK_METHOD=POST
TF_HTTP_UNLOCK_METHOD=DELETE
TF_HTTP_RETRY_WAIT_MIN=5
TF_HTTP_USERNAME=ชื่อผู้ใช้ GitLab
TF_HTTP_PASSWORD=Personal access token ขอบเขต api
TF_VAR_state_passphrase=สุ่มยาวอย่างน้อย 16 ตัว เก็บใน Password manager</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd ~/iac-kit/tofu
cp terraform.tfvars.example terraform.tfvars &amp;&amp; nano terraform.tfvars
tofu() { docker run --rm -it -v "$PWD:/w" -w /w --env-file "$HOME/.tofu.env" \
  -v /opt/infra/team-root.crt:/etc/ssl/certs/team-root.pem:ro \
  -v "$HOME/pve-root-ca.pem:/etc/ssl/certs/pve-root-ca.pem:ro" \
  ghcr.io/opentofu/opentofu:1.13.12 "$@"; }
tofu init
tofu plan</pre>
</div>
                        <p>plan ต้องบอก <code class="inline-code">2 to add</code> คือเครื่อง 112 และ 113 ซึ่งยังไม่มีใน State แม้เครื่องเดิมที่ทำด้วยมือจะมีอยู่แล้ว ส่ง <code class="inline-code">.terraform.lock.hcl</code> ขึ้น Git ด้วย เพราะเป็นตัวล็อกรุ่นของ Provider</p>
                        <p>ลองให้สองคนสั่ง <code class="inline-code">tofu plan</code> พร้อมกัน คนที่สองต้องได้ <code class="inline-code">Error acquiring the state lock</code> แล้วเปิด Operate → Terraform states ดูว่า State ที่เก็บมีแต่ <code class="inline-code">encrypted_data</code></p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>x509: certificate signed by unknown authority</strong> — ยังไม่ได้วาง <code class="inline-code">pve-root-ca.pem</code> หรือ CA ของทีม หรือที่อยู่ API ไม่ตรงกับชื่อในใบรับรอง</li>
                                <li><strong>403 Permission check failed</strong> — Token ไม่มีสิทธิ์ที่ต้องใช้ ส่งข้อความทั้งบรรทัดให้ครู</li>
                                <li><strong>decryption failed</strong> — รหัสเข้ารหัส State ไม่ตรงกับครั้งก่อน</li>
                                <li><strong>State ถูกล็อกค้าง</strong> หลังกด Ctrl+C — ใช้ <code class="inline-code">tofu force-unlock รหัสล็อก</code> เมื่อแน่ใจว่าไม่มีใครใช้อยู่</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong>สร้าง staging ใหม่จากโค้ด (25 นาที)</strong>
                        <p>Staging ไม่มีข้อมูลจริง จึงทดลองสร้างใหม่ได้ <strong>ห้ามทำกับ Production</strong> ปิดเครื่อง staging เดิม (ไม่ลบ) ใน Proxmox แล้วให้ OpenTofu ดูแลเฉพาะ staging ก่อน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">tofu/terraform.tfvars (เพิ่ม)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>machines = {
  staging = { host = 2, cores = 2, memory = 2048, disk = 25 }
}</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>tofu plan
tofu apply
ssh-keygen -R 10.20.30.12
ssh-keyscan -t ed25519 10.20.30.12 &gt;&gt; ~/.ssh/known_hosts
cd ../ansible &amp;&amp; time ans ansible-playbook site.yml --limit staging --ask-vault-pass</pre>
</div>
                        <p>เทียบลายนิ้วมือของเครื่องใหม่กับที่แสดงในหน้า Console ของ Proxmox ก่อนเชื่อ จากนั้นใน GitLab ของ devops-project ไปที่ Operate → Environments → staging แล้วกด <strong>Re-deploy to environment</strong> ให้แอปกลับมา จับเวลาตั้งแต่ <code class="inline-code">tofu apply</code> จนเปิดเว็บได้ แล้วเทียบกับเวลาที่ใช้ในหน่วยที่ 2</p>
                        <p>ถาม: ข้อมูลใน staging เดิมหายไปไหม ถ้าเป็น Production ต้องเตรียมอะไรเพิ่มก่อนจะสร้างใหม่ได้ เมื่อยืนยันว่าเครื่องใหม่ใช้ได้ ให้แจ้งครูลบเครื่องเดิม</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 9</div>
                    <div class="step-detail">
                        <strong>ตรวจ Drift ทุกวัน (15 นาที)</strong>
                        <p>ใน Project infra: Settings → CI/CD → Variables เพิ่ม 3 ตัว ทุกตัวเป็น Type <strong>File</strong> และ <strong>Protect variable</strong>: <code class="inline-code">ANSIBLE_SSH_KEY</code> (เนื้อหา ~/.ssh/ansible), <code class="inline-code">KNOWN_HOSTS</code> และ <code class="inline-code">ANSIBLE_VAULT_PASSWORD_FILE</code> (รหัสของ Vault) ชื่อสุดท้ายคือชื่อที่ Ansible อ่านเอง</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.gitlab-ci.yml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># Pipeline ของ Project infra
workflow:
  rules:
    - if: $CI_PIPELINE_SOURCE == "merge_request_event"
    - if: $CI_PIPELINE_SOURCE == "schedule"
    - if: $CI_COMMIT_BRANCH == $CI_DEFAULT_BRANCH

variables:
  HUB: ${CI_DEPENDENCY_PROXY_GROUP_IMAGE_PREFIX}
  ANSIBLE_CONFIG: ${CI_PROJECT_DIR}/ansible/ansible.cfg
  PYTHONWARNINGS: "ignore:DSA is deprecated"

default:
  image: ${HUB}/python:3.13-alpine
  interruptible: true
  before_script:
    - apk add --no-cache -q openssh-client
    - pip install --quiet --root-user-action=ignore ansible-core==2.22.1
    - ansible-galaxy collection install -r ansible/requirements.yml

syntax:
  tags: [test]
  rules:
    - if: $CI_PIPELINE_SOURCE != "schedule"
  script:
    - cd ansible
    - ansible-playbook --syntax-check site.yml

# ตรวจว่าเครื่องจริงยังตรงกับโค้ด ใช้กุญแจผู้ดูแล จึงรันเฉพาะบน main ด้วย Runner build
drift:
  tags: [build]
  rules:
    - if: $CI_PIPELINE_SOURCE == "schedule"
    - if: $CI_COMMIT_BRANCH == $CI_DEFAULT_BRANCH
      when: manual
      allow_failure: true
  script:
    - install -d -m 700 ~/.ssh
    - cp "$ANSIBLE_SSH_KEY" ~/.ssh/id_ed25519 &amp;&amp; chmod 600 ~/.ssh/id_ed25519
    - cp "$KNOWN_HOSTS" ~/.ssh/known_hosts
    - cd ansible
    - sh drift.sh
  artifacts:
    when: always
    paths: [ansible/drift.log]
    expire_in: 30 days</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ansible/drift.sh</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>#!/bin/sh
# ตรวจ Drift: รันแบบ --check ไม่แก้อะไร ถ้ามีงานที่ "จะเปลี่ยน" แปลว่าเครื่องไม่ตรงกับโค้ด
ansible-playbook site.yml --check --diff &gt; drift.log 2&gt;&amp;1
rc=$?
sed -n '/PLAY RECAP/,$p' drift.log
if [ "$rc" -ne 0 ] || grep -Eq 'changed=[1-9]|unreachable=[1-9]|failed=[1-9]' drift.log; then
  echo "พบ Drift, เข้าเครื่องไม่ได้ หรือมีงานที่ล้ม ดูรายละเอียดใน drift.log"
  exit 1
fi
echo "ไม่พบ Drift"</pre>
</div>
                        <p>Build → Pipeline schedules → <strong>New schedule</strong> ตั้งทุกวัน 07:00 เขตเวลา Bangkok บน main แล้วกด ▶ เพื่อลองทันที ต้องผ่าน จากนั้นแก้ staging ด้วยมือหนึ่งจุดแล้วสั่งอีกครั้ง ต้องล้มและมี <code class="inline-code">drift.log</code> ให้ดาวน์โหลด งานนี้ล้มได้เมื่อเน็ตหลุดด้วย เพราะ Ansible ตรวจกุญแจของ Docker จากอินเทอร์เน็ต จึงต้องอ่าน Log ทุกครั้งก่อนสรุปว่ามีคนแก้เครื่อง</p>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมการรัน Ansible ครั้งที่สองควรได้ changed=0</summary><p style="margin:8px 0 0;">แสดงว่าโค้ด Idempotent เครื่องตรงกับสภาพที่ต้องการแล้ว ถ้ายัง changed ทุกครั้งแปลว่างานเขียนผิดหรือมีอะไรแก้กลับ</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไม OpenTofu ต้องมี State และต้องเก็บไว้ที่เดียว</summary><p style="margin:8px 0 0;">เพื่อรู้ว่าทรัพยากรใดเป็นของโค้ดนี้ ถ้าแยกกันหรือหาย จะสร้างซ้ำหรือลบผิดเครื่อง และต้องล็อกไม่ให้สองคนแก้พร้อมกัน</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมต้องเข้ารหัส State</summary><p style="margin:8px 0 0;">State เก็บค่าทุกอย่างของทรัพยากรเป็นข้อความ ใครอ่าน State ได้ก็เห็นค่าเหล่านั้น</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">--check --diff จับ Drift ได้ทุกแบบไหม</summary><p style="margin:8px 0 0;">ไม่ได้ จับได้เฉพาะสิ่งที่ประกาศไว้ในโค้ด สิ่งที่ถูกเพิ่มนอกโค้ด เช่น กฎ Firewall ใหม่ จะมองไม่เห็น</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">plan แสดง -/+ กับเครื่อง Production ควรทำอย่างไร</summary><p style="margin:8px 0 0;">หยุดก่อน apply เพราะจะลบแล้วสร้างใหม่ ข้อมูลบนดิสก์จะหาย ต้องหาว่าค่าใดบังคับให้สร้างใหม่และข้อมูลอยู่ที่ไหน</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมค่า DB_PASSWORD ใน Vault ต้องเป็นค่าเดิมของเครื่อง</summary><p style="margin:8px 0 0;">ฐานข้อมูลที่มีอยู่ตั้งรหัสไว้ตอนสร้างครั้งแรก ถ้า .env เปลี่ยนเป็นค่าใหม่ API จะเข้าฐานข้อมูลไม่ได้</p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 8: เครื่องของทีมเป็นโค้ด</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> งานทีม ส่งเป็นลิงก์ใน GitLab ของ Project infra ก่อนเรียนสัปดาห์ที่ 11:</p>
                <ul style="margin-left: 20px;">
                    <li><strong>Project infra</strong> ที่ Ansible รันซ้ำได้ changed=0 ทั้งสองเครื่อง พร้อมผล --check ครั้งแรกกับเครื่องที่ทำด้วยมือ</li>
                    <li><strong>ผลการตามหา Drift</strong> จุดที่จับได้ จุดที่จับไม่ได้ และการตัดสินใจของทีม</li>
                    <li><strong>plan ของ OpenTofu</strong> และเวลาที่ใช้สร้าง staging ใหม่เทียบกับหน่วยที่ 2</li>
                    <li><strong>Pipeline schedule</strong> ที่ตรวจ Drift ได้ ทั้งรอบที่ผ่านและรอบที่ล้ม</li>
                    <li><strong>รายบุคคล:</strong> อธิบายว่าถ้า Production เสียทั้งเครื่อง ทีมจะสร้างคืนอย่างไร อะไรสร้างจากโค้ดได้ และอะไรต้องมาจากข้อมูลสำรอง</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 10 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• Ansible ครบและ Idempotent (3 คะแนน)</li>
                    <li>• State, ความลับ และ plan ถูกต้อง (2 คะแนน)</li>
                    <li>• ตรวจ Drift ได้ทั้งด้วยมือและตามเวลา (2 คะแนน)</li>
                    <li>• คำอธิบายรายบุคคลถูกต้อง (3 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="assets/js/iac-practice.js?v=<?php echo filemtime(__DIR__ . "/assets/js/iac-practice.js"); ?>"></script>
</body>

</html>
