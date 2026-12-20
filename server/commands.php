<?php
$base_dir = "../";
$active_nav = "server";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยเสริม: ชุดคำสั่งที่ต้องใช้</title>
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
            <h2>หน่วยเสริม: ชุดคำสั่งที่ต้องใช้</h2>
            <p>เรียนเพิ่มเติมได้ตลอดเทอม | ไม่มีคะแนนแยก | ใช้เปิดค้นระหว่างทำแล็บทุกหน่วย</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>จำหน้าที่ ไม่ต้องจำตัวเลือก</strong> รู้ว่างานนี้ใช้คำสั่งใด แล้วค้นวิธีเขียนจากหน้านี้หรือ <code class="inline-code">--help</code></p>
                    <p><strong>ต่อคำสั่งเล็กให้เป็นงานใหญ่</strong> grep หา, awk เลือกคอลัมน์, sort และ uniq นับ</p>
                    <p><strong>ซ้อมก่อนทำจริง</strong> ดูรายการก่อนลบ ดูผลก่อนบันทึก และขอให้หยุดก่อนบังคับ</p>
                </div>
            </section>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. เลือกคำสั่งให้ตรงกับงานในแต่ละหมวดได้<br>2. อธิบายโหมดของ vim และส่วนประกอบของคำสั่ง sed ได้<br>3. อธิบายความต่างของ SIGTERM กับ SIGKILL ได้<br>4. บอกลำดับการตรวจเครือข่ายและความหมายของข้อความผิดพลาดได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. แก้ไฟล์ด้วย nano และ vim จนบันทึกและออกได้<br>2. ค้นหา แปลงข้อความ และสรุป Log ด้วยการต่อคำสั่ง<br>3. หาและหยุด Process ที่มีปัญหา และทำงานใน tmux ได้<br>4. สำรอง ตรวจ และกู้คืนด้วย tar กับ rsync ได้<br>5. หาชั้นที่เครือข่ายเสียด้วย ip, ss, dig, nc, curl และ tcpdump ได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. ตรวจเป้าหมายก่อนสั่งสิ่งที่ย้อนไม่ได้<br>2. จับข้อมูลเครือข่ายเฉพาะที่ได้รับอนุญาต</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยเสริม</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-0-1">เรื่องที่ 1: พิมพ์ให้เร็วขึ้นด้วย Bash</a></li>
                    <li><a href="#topic-0-2">เรื่องที่ 2: คลังคำสั่ง 14 หมวด</a></li>
                    <li><a href="#topic-0-3">เรื่องที่ 3: แก้ไฟล์ด้วย nano และ vim</a></li>
                    <li><a href="#topic-0-4">เรื่องที่ 4: Regex, sed และ awk</a></li>
                    <li><a href="#topic-0-5">เรื่องที่ 5: Process, Job และสัญญาณ</a></li>
                    <li><a href="#topic-0-6">เรื่องที่ 6: tmux: งานไม่หายแม้ SSH หลุด</a></li>
                    <li><a href="#topic-0-7">เรื่องที่ 7: ไล่ปัญหาเครือข่ายเป็นชั้น</a></li>
                    <li><a href="#topic-0-8">เรื่องที่ 8: นิสัยที่ป้องกันความเสียหาย</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: ใช้คำสั่งกับงานจริง (9 ขั้นตอน)</a></li>
                    <li><a href="#review">คำถามทบทวน</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>หน้านี้มีช่องค้นหาคำสั่ง และ<strong>แบบฝึก 4 ชุด</strong>: vim จำลอง, sed จำลอง, เลือกสัญญาณหยุดโปรแกรม และเลือกคำสั่งให้ตรงงาน ไม่กระทบเครื่องจริง ลองผิดได้เต็มที่</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <style>
                    .cmd-cat { border: 1px solid #cbd5e1; border-radius: 8px; margin: 8px 0; background: #fff; overflow: hidden; }
                    .cmd-cat > summary { cursor: pointer; padding: 12px 16px; justify-content: flex-start; gap: 10px; background: #f8fafc; }
                    .cmd-cat > summary, .cmd-cat[open] > summary { color: #0f172a; }
                    .cmd-cat[open] > summary { background: #dbeafe; }
                    .cmd-cat > summary > span { flex: 1; text-align: left; }
                    .cmd-cat > summary small { color: #475569; font-weight: 400; margin-left: 6px; }
                    .cmd-body { padding: 4px 14px 14px; }
                    .cmd-sub { margin: 14px 0 6px; font-size: 0.95rem; color: #0f172a; }
                    .cmd-cat td { vertical-align: top; line-height: 1.7; }
                    .cmd-ex { display: flex; flex-wrap: wrap; gap: 2px 10px; align-items: baseline; margin-top: 5px; }
                    .cmd-ex span { color: #475569; }
                    .cmd-pre { margin: 6px 0; padding: 9px 12px; background: #0f172a; color: #e2e8f0; border-radius: 6px; font-size: 0.82rem; line-height: 1.6; white-space: pre-wrap; overflow-wrap: anywhere; }
                    .cmd-warn { margin: 12px 0 0; padding: 9px 12px; background: #fef3c7; border-left: 4px solid #d97706; border-radius: 4px; color: #78350f; }
                    @media (max-width: 640px) { .cmd-cat tr:not(.cmd-row) { display: none; } .cmd-cat .cmd-row, .cmd-cat .cmd-row td { display: block; width: auto; } .cmd-cat .cmd-basic td:first-child { border-bottom: 0; padding-bottom: 0; } }
                    #vim-lab [style*="monospace"] * { font-family: inherit; }
                    .cmd-cat [hidden], .cmd-cat[hidden] { display: none !important; }
                </style>
                <h4 class="topic-title" id="topic-0-1">เรื่องที่ 1: พิมพ์ให้เร็วขึ้นด้วย Bash</h4>
                <p>ผู้ดูแลระบบที่ทำงานเร็วไม่ได้พิมพ์เร็ว แต่<strong>พิมพ์น้อย</strong> ปุ่มลัดเหล่านี้ใช้ได้ทันทีใน Bash โดยไม่ต้องติดตั้งอะไร ฝึกให้ติดมือก่อนเรื่องอื่น:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="28%">ปุ่ม</th><th>ผล</th></tr>
                    <tr><td><code class="inline-code">Tab</code></td><td>เติมชื่อไฟล์และคำสั่ง กดสองครั้งเพื่อดูตัวเลือก ช่วยลดการพิมพ์ผิดมากที่สุด</td></tr>
                    <tr><td><code class="inline-code">Ctrl+R</code></td><td>ค้นคำสั่งที่เคยพิมพ์ กดซ้ำเพื่อดูรายการก่อนหน้า กด Enter เพื่อรัน หรือลูกศรเพื่อแก้ก่อน</td></tr>
                    <tr><td><code class="inline-code">Alt+.</code></td><td>ใส่คำสุดท้ายของคำสั่งก่อนหน้า เช่น สร้างโฟลเดอร์แล้วเข้าไปต่อ</td></tr>
                    <tr><td><code class="inline-code">Ctrl+A</code> และ <code class="inline-code">Ctrl+E</code></td><td>ไปต้นบรรทัด และท้ายบรรทัด</td></tr>
                    <tr><td><code class="inline-code">Ctrl+W</code> และ <code class="inline-code">Ctrl+U</code></td><td>ลบหนึ่งคำ และลบทั้งหมดที่อยู่หน้าเคอร์เซอร์ กด <code class="inline-code">Ctrl+Y</code> เพื่อวางคืน</td></tr>
                    <tr><td><code class="inline-code">Ctrl+X</code> แล้ว <code class="inline-code">Ctrl+E</code></td><td>เปิดคำสั่งยาวใน Editor แก้เสร็จบันทึกแล้วคำสั่งจะรันทันที</td></tr>
                </table>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="28%">พิมพ์</th><th>ผล</th></tr>
                    <tr><td><code class="inline-code">sudo !!</code></td><td>สั่งคำสั่งก่อนหน้าซ้ำด้วย sudo ใช้เมื่อเพิ่งได้ Permission denied</td></tr>
                    <tr><td><code class="inline-code">cd !$</code></td><td><code class="inline-code">!$</code> คือคำสุดท้ายของคำสั่งก่อนหน้า</td></tr>
                    <tr><td><code class="inline-code">^old^new</code></td><td>สั่งคำสั่งก่อนหน้าซ้ำ โดยเปลี่ยน old เป็น new</td></tr>
                    <tr><td><code class="inline-code">cp app.conf{,.bak}</code></td><td>ปีกกาขยายเป็น <code class="inline-code">app.conf app.conf.bak</code></td></tr>
                    <tr><td><code class="inline-code">cd -</code></td><td>สลับกลับโฟลเดอร์ก่อนหน้า</td></tr>
                </table>
                <p><code class="inline-code">!!</code> กับ <code class="inline-code">!$</code> รันทันทีโดยไม่ให้ดูก่อน ถ้าไม่แน่ใจให้ใช้ลูกศรขึ้นหรือ <code class="inline-code">Alt+.</code> ซึ่งเห็นข้อความจริงก่อนกด Enter</p>
                <h4 class="topic-title" id="topic-0-2">เรื่องที่ 2: คลังคำสั่ง 14 หมวด</h4>
                <p>รวม 117 คำสั่ง แต่ละหมวดมีส่วนพื้นฐานและขั้นสูงซึ่งเขียนเป็นโจทย์จากงานจริง 80 เรื่อง <strong>ไม่ต้องจำทั้งหมด</strong> เริ่มจาก 61 คำสั่งที่มี ⭐ ที่เหลือค้นเมื่อต้องใช้:</p>
                <div id="cmd-finder"></div>
                <details class="cmd-cat" id="cmd-shell" data-k="ช่วยเหลือและ Shell help history alias ประวัติ ตัวแปร"><summary><span>🧭 <strong>ช่วยเหลือและ Shell</strong> <small>8 คำสั่ง, ขั้นสูง 6 เรื่อง</small></span></summary>
                <div class="cmd-body">
                <h5 class="cmd-sub">พื้นฐาน</h5>
                <table class="grading-table">
                    <tr><th width="20%">คำสั่ง</th><th>หน้าที่และตัวอย่าง</th></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">man</code></strong> ⭐</td><td>คู่มือเต็มของคำสั่ง ค้นด้วย <code class="inline-code">/คำ</code> ออกด้วย <code class="inline-code">q</code><div class="cmd-ex"><code class="inline-code">man 5 crontab</code><span>เลข 5 คือหมวดรูปแบบไฟล์ตั้งค่า ส่วน 1 คือคำสั่งทั่วไป และ 8 คือคำสั่งผู้ดูแล</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">--help</code></strong> ⭐</td><td>สรุปตัวเลือกแบบสั้น<div class="cmd-ex"><code class="inline-code">tar --help | less</code><span>เปิดอ่านทีละหน้า</span></div><div class="cmd-ex"><code class="inline-code">help cd</code><span>คำสั่งที่อยู่ใน Bash เองใช้ help</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">apropos</code></strong></td><td>ค้นหาคำสั่งจากหน้าที่ เมื่อจำชื่อไม่ได้<div class="cmd-ex"><code class="inline-code">apropos -s1 compress</code><span>หาคำสั่งทั่วไปที่เกี่ยวกับการบีบอัด</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">type</code></strong></td><td>บอกว่าคำสั่งนั้นเป็น alias, builtin หรือไฟล์ใด<div class="cmd-ex"><code class="inline-code">type ls cd grep</code><span>ใช้เมื่อคำสั่งทำงานไม่เหมือนในคู่มือ</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">history</code></strong> ⭐</td><td>คำสั่งที่เคยพิมพ์<div class="cmd-ex"><code class="inline-code">history | grep tar</code><span>หาคำสั่ง tar ที่เคยใช้</span></div><div class="cmd-ex"><code class="inline-code">history 20</code><span>เฉพาะ 20 รายการล่าสุด</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">alias</code></strong></td><td>ตั้งชื่อย่อให้คำสั่ง<div class="cmd-ex"><code class="inline-code">alias ports='sudo ss -tulpn'</code><span>ใช้ได้จนปิด Shell ถ้าให้อยู่ถาวรใส่ใน ~/.bash_aliases</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">export</code></strong></td><td>ตั้งตัวแปรให้โปรแกรมลูกเห็น<div class="cmd-ex"><code class="inline-code">export EDITOR=vim</code><span>ให้โปรแกรมอื่นเปิดไฟล์ด้วย vim</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">clear</code></strong></td><td>ล้างหน้าจอ หรือกด <code class="inline-code">Ctrl+L</code></td></tr>
                </table>
                <h5 class="cmd-sub">⚙️ ขั้นสูง</h5>
                <table class="grading-table">
                    <tr><th>โจทย์และวิธีทำ</th></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ทำต่อเมื่อสำเร็จเท่านั้น</strong><pre class="cmd-pre">mkdir -p backup &amp;&amp; cp conf/app.conf backup/</pre><code class="inline-code">&amp;&amp;</code> ทำต่อเมื่อคำสั่งหน้าสำเร็จ <code class="inline-code">||</code> ทำเมื่อล้มเหลว ส่วน <code class="inline-code">;</code> ทำต่อเสมอ</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>นำผลของคำสั่งมาใช้</strong><pre class="cmd-pre">echo "วันนี้ $(date +%F) บน $(hostname)"</pre><code class="inline-code">$( )</code> แทนที่ด้วยผลลัพธ์ นิยมใช้ตั้งชื่อไฟล์สำรองตามวันที่</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ทำซ้ำกับหลายไฟล์</strong><pre class="cmd-pre">for f in conf/*.conf; do echo "$f $(wc -l &lt; "$f")"; done</pre>ครอบ <code class="inline-code">"$f"</code> ไว้เสมอ ชื่อที่มีช่องว่างจึงไม่ถูกแยก</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>เทียบผลของสองคำสั่งโดยไม่สร้างไฟล์</strong><pre class="cmd-pre">diff &lt;(ls conf) &lt;(ls backup)</pre><code class="inline-code">&lt;( )</code> ทำให้ผลของคำสั่งใช้แทนไฟล์ได้ (Process substitution)</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>เขียนไฟล์หลายบรรทัดในคำสั่งเดียว</strong><pre class="cmd-pre">cat &gt; note.txt &lt;&lt;'EOF'
บรรทัดแรก
บรรทัดที่สอง
EOF</pre>ครอบ <code class="inline-code">'EOF'</code> เพื่อไม่ให้ Shell แปลง <code class="inline-code">$</code> ข้างใน</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>เขียนไฟล์ที่ต้องใช้สิทธิ์ root</strong><pre class="cmd-pre">echo 'Authorized users only' | sudo tee /etc/issue.test</pre><code class="inline-code">sudo echo ... &gt; ไฟล์</code> ไม่ได้ผล เพราะ Shell ของเราเป็นผู้เปิดไฟล์ ไม่ใช่ sudo</td></tr>
                </table>
                </div>
                </details>
                <details class="cmd-cat" id="cmd-file" data-k="ไฟล์และโฟลเดอร์ directory copy move delete ลบ คัดลอก ย้าย สร้าง"><summary><span>📁 <strong>ไฟล์และโฟลเดอร์</strong> <small>13 คำสั่ง, ขั้นสูง 5 เรื่อง</small></span></summary>
                <div class="cmd-body">
                <h5 class="cmd-sub">พื้นฐาน</h5>
                <table class="grading-table">
                    <tr><th width="20%">คำสั่ง</th><th>หน้าที่และตัวอย่าง</th></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">pwd</code></strong> ⭐</td><td>บอกว่าอยู่โฟลเดอร์ใด</td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">ls</code></strong> ⭐</td><td>แสดงรายการไฟล์<div class="cmd-ex"><code class="inline-code">ls -la</code><span>ละเอียด รวมไฟล์ที่ซ่อน</span></div><div class="cmd-ex"><code class="inline-code">ls -lht logs</code><span>เรียงใหม่สุดก่อน ขนาดอ่านง่าย</span></div><div class="cmd-ex"><code class="inline-code">ls -lhS logs</code><span>เรียงจากใหญ่ไปเล็ก</span></div><div class="cmd-ex"><code class="inline-code">ls -ld conf</code><span>ดูตัวโฟลเดอร์เอง ไม่ใช่ข้างใน</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">cd</code></strong> ⭐</td><td>ย้ายโฟลเดอร์<div class="cmd-ex"><code class="inline-code">cd -</code><span>กลับที่ก่อนหน้า</span></div><div class="cmd-ex"><code class="inline-code">cd</code><span>กลับบ้านของผู้ใช้</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">mkdir</code></strong> ⭐</td><td>สร้างโฟลเดอร์<div class="cmd-ex"><code class="inline-code">mkdir -p web/{html,log,conf}</code><span>สร้างทุกชั้น และสามโฟลเดอร์ในคำสั่งเดียว</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">touch</code></strong></td><td>สร้างไฟล์ว่าง หรือเปลี่ยนเวลาของไฟล์<div class="cmd-ex"><code class="inline-code">touch web/html/index.html</code><span>สร้างไฟล์ว่าง</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">cp</code></strong> ⭐</td><td>คัดลอก<div class="cmd-ex"><code class="inline-code">cp -a conf conf.old</code><span>ทั้งโฟลเดอร์ รักษาสิทธิ์ เจ้าของ และเวลา</span></div><div class="cmd-ex"><code class="inline-code">cp -i conf/app.conf backup/</code><span>ถามก่อนเขียนทับ</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">mv</code></strong> ⭐</td><td>ย้ายหรือเปลี่ยนชื่อ<div class="cmd-ex"><code class="inline-code">mv -v conf.old conf.2026</code><span>-v บอกว่าทำอะไรไป</span></div><div class="cmd-ex"><code class="inline-code">mv -n a.txt b.txt</code><span>ไม่เขียนทับถ้ามี b.txt อยู่แล้ว</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">rm</code></strong> ⭐</td><td>ลบ ไม่มีถังขยะ<div class="cmd-ex"><code class="inline-code">rm -ri conf.2026</code><span>ลบทั้งโฟลเดอร์ ถามทีละไฟล์</span></div><div class="cmd-ex"><code class="inline-code">rm -- -x.txt</code><span>ลบไฟล์ที่ชื่อขึ้นต้นด้วย -</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">rmdir</code></strong></td><td>ลบเฉพาะโฟลเดอร์ว่าง ปลอดภัยกว่า rm -r<div class="cmd-ex"><code class="inline-code">rmdir web/conf</code><span>ถ้ามีไฟล์อยู่จะไม่ลบ</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">ln</code></strong></td><td>สร้างทางลัด<div class="cmd-ex"><code class="inline-code">ln -s ~/cmd-lab/logs ~/cmd-lab/log-now</code><span>ต้นทางก่อน ชื่อทางลัดทีหลัง</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">stat</code></strong></td><td>ข้อมูลของไฟล์ทั้งหมด<div class="cmd-ex"><code class="inline-code">stat -c '%a %U %s %n' conf/app.conf</code><span>สิทธิ์เป็นเลข เจ้าของ ขนาด และชื่อ</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">file</code></strong></td><td>บอกชนิดจากเนื้อหา ไม่ใช่นามสกุล<div class="cmd-ex"><code class="inline-code">file logs/access.log</code><span>ใช้ก่อนเปิดไฟล์ที่ไม่รู้จัก</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">tree</code></strong></td><td>แสดงเป็นแผนผัง (ติดตั้งเพิ่ม)<div class="cmd-ex"><code class="inline-code">tree -L 2 ~/cmd-lab</code><span>ลึกไม่เกิน 2 ชั้น</span></div></td></tr>
                </table>
                <h5 class="cmd-sub">⚙️ ขั้นสูง</h5>
                <table class="grading-table">
                    <tr><th>โจทย์และวิธีทำ</th></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>สำรองก่อนแก้ด้วยการพิมพ์ชื่อครั้งเดียว</strong><pre class="cmd-pre">cp conf/app.conf{,.bak}</pre>ปีกกาขยายเป็น <code class="inline-code">conf/app.conf conf/app.conf.bak</code></td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>สำรองพร้อมวันเวลา</strong><pre class="cmd-pre">cp -a conf/app.conf conf/app.conf.$(date +%F-%H%M)</pre>แก้หลายรอบในวันเดียวก็ไม่ทับกัน</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>เปลี่ยนนามสกุลหลายไฟล์</strong><pre class="cmd-pre">mkdir -p web/log &amp;&amp; touch web/log/{a,b}.log
for f in web/log/*.log; do mv -v "$f" "${f%.log}.txt"; done</pre><code class="inline-code">${f%.log}</code> คือชื่อที่ตัด <code class="inline-code">.log</code> ท้ายออก ลองใส่ <code class="inline-code">echo</code> หน้า <code class="inline-code">mv</code> ดูก่อน</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ล้างเนื้อหาโดยไม่ลบไฟล์</strong><pre class="cmd-pre">cp logs/access.log copy.log &amp;&amp; truncate -s 0 copy.log &amp;&amp; ls -l copy.log</pre>ใช้กับ Log ที่โปรแกรมยังเปิดอยู่ ถ้าใช้ <code class="inline-code">rm</code> พื้นที่จะยังไม่คืน</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>หาไฟล์ที่เนื้อหาเหมือนกัน</strong><pre class="cmd-pre">md5sum conf/* | sort | uniq -w32 -D</pre>ค่าแฮช 32 ตัวแรกตรงกันคือไฟล์เดียวกัน ใช้หาไฟล์ซ้ำเท่านั้น ไม่ใช้ตรวจความปลอดภัย</td></tr>
                </table>
                <p class="cmd-warn">⚠️ ตรวจด้วย <code class="inline-code">pwd</code> และ <code class="inline-code">ls</code> ก่อน <code class="inline-code">rm -r</code> ทุกครั้ง ช่องว่างที่เกินมาเปลี่ยนความหมายได้ เช่น <code class="inline-code">rm -r logs *</code> ลบทุกอย่างในโฟลเดอร์</p>
                </div>
                </details>
                <details class="cmd-cat" id="cmd-read" data-k="อ่านและแสดงข้อความ view print log แสดง ดูไฟล์"><summary><span>📖 <strong>อ่านและแสดงข้อความ</strong> <small>8 คำสั่ง, ขั้นสูง 4 เรื่อง</small></span></summary>
                <div class="cmd-body">
                <h5 class="cmd-sub">พื้นฐาน</h5>
                <table class="grading-table">
                    <tr><th width="20%">คำสั่ง</th><th>หน้าที่และตัวอย่าง</th></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">cat</code></strong> ⭐</td><td>แสดงทั้งไฟล์ เหมาะกับไฟล์สั้น<div class="cmd-ex"><code class="inline-code">cat -n conf/app.conf</code><span>ใส่เลขบรรทัด</span></div><div class="cmd-ex"><code class="inline-code">cat -A conf/app.conf</code><span>เห็นอักขระที่มองไม่เห็น Tab เป็น ^I และไฟล์จาก Windows จะลงท้าย ^M$</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">less</code></strong> ⭐</td><td>อ่านทีละหน้า <code class="inline-code">/</code> ค้นหา <code class="inline-code">G</code> ไปท้าย <code class="inline-code">q</code> ออก<div class="cmd-ex"><code class="inline-code">less +G logs/access.log</code><span>เปิดที่ท้ายไฟล์</span></div><div class="cmd-ex"><code class="inline-code">less -S logs/access.log</code><span>ไม่ตัดบรรทัดยาว เลื่อนข้างด้วยลูกศร</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">head</code></strong> ⭐</td><td>ส่วนต้น<div class="cmd-ex"><code class="inline-code">head -n 5 logs/access.log</code><span>5 บรรทัดแรก</span></div><div class="cmd-ex"><code class="inline-code">head -n -2 conf/app.conf</code><span>ทั้งหมดยกเว้น 2 บรรทัดท้าย</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">tail</code></strong> ⭐</td><td>ส่วนท้าย<div class="cmd-ex"><code class="inline-code">tail -n 20 logs/access.log</code><span>20 บรรทัดสุดท้าย</span></div><div class="cmd-ex"><code class="inline-code">tail -F logs/access.log</code><span>ดูสดต่อเนื่อง แม้ไฟล์ถูกหมุนเปลี่ยน</span></div><div class="cmd-ex"><code class="inline-code">tail -n +2 conf/app.conf</code><span>ตั้งแต่บรรทัดที่ 2 เป็นต้นไป</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">echo</code></strong> ⭐</td><td>พิมพ์ข้อความหรือค่าตัวแปร<div class="cmd-ex"><code class="inline-code">echo "บ้านของฉันคือ $HOME"</code><span>คำพูดคู่แปลงตัวแปร</span></div><div class="cmd-ex"><code class="inline-code">echo 'ราคา $5'</code><span>คำพูดเดี่ยวพิมพ์ตามตัวอักษร</span></div><div class="cmd-ex"><code class="inline-code">echo $?</code><span>รหัสจบของคำสั่งก่อนหน้า 0 คือสำเร็จ</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">printf</code></strong></td><td>พิมพ์ตามรูปแบบ ผลแน่นอนกว่า echo<div class="cmd-ex"><code class="inline-code">printf '%-10s %5d\n' web 80 db 3306</code><span>จัดคอลัมน์ให้ตรง</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">tee</code></strong></td><td>แสดงบนจอและเขียนไฟล์พร้อมกัน<div class="cmd-ex"><code class="inline-code">df -h | tee disk.txt</code><span>เก็บหลักฐานระหว่างทำงาน</span></div><div class="cmd-ex"><code class="inline-code">uptime | tee -a disk.txt</code><span>-a ต่อท้าย ไม่ทับ</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">wc</code></strong> ⭐</td><td>นับบรรทัด คำ และไบต์<div class="cmd-ex"><code class="inline-code">wc -l logs/access.log</code><span>จำนวนบรรทัด</span></div></td></tr>
                </table>
                <h5 class="cmd-sub">⚙️ ขั้นสูง</h5>
                <table class="grading-table">
                    <tr><th>โจทย์และวิธีทำ</th></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ดู Log สด เฉพาะบรรทัดที่สนใจ</strong><pre class="cmd-pre">tail -F logs/access.log | grep --line-buffered ' 404 '</pre><code class="inline-code">--line-buffered</code> ทำให้ผลออกทันที ไม่รอให้ครบก้อน</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ดูหลายไฟล์พร้อมกัน</strong><pre class="cmd-pre">tail -n 2 logs/access.log conf/app.conf</pre>มีหัวบอกชื่อไฟล์แต่ละชุด ใช้กับ <code class="inline-code">-F</code> ได้ด้วย</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>อ่าน Log ที่บีบอัดแล้ว</strong><pre class="cmd-pre">gzip -k logs/access.log; zgrep -c ' 404 ' logs/access.log.gz</pre><code class="inline-code">zcat</code>, <code class="inline-code">zless</code> และ <code class="inline-code">zgrep</code> อ่าน .gz ได้โดยไม่ต้องคลาย</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ดึงเฉพาะช่วงบรรทัด</strong><pre class="cmd-pre">sed -n '100,105p' logs/access.log</pre>เร็วกว่าเปิดทั้งไฟล์ใน Editor</td></tr>
                </table>
                </div>
                </details>
                <details class="cmd-cat" id="cmd-text" data-k="ค้นหาและแปลงข้อความ search replace regex filter ค้นหา แทนที่ กรอง เรียง"><summary><span>🔎 <strong>ค้นหาและแปลงข้อความ</strong> <small>10 คำสั่ง, ขั้นสูง 7 เรื่อง</small></span></summary>
                <div class="cmd-body">
                <h5 class="cmd-sub">พื้นฐาน</h5>
                <table class="grading-table">
                    <tr><th width="20%">คำสั่ง</th><th>หน้าที่และตัวอย่าง</th></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">grep</code></strong> ⭐</td><td>หาบรรทัดที่มีคำ<div class="cmd-ex"><code class="inline-code">grep -n port conf/app.conf</code><span>พร้อมเลขบรรทัด</span></div><div class="cmd-ex"><code class="inline-code">grep -i company conf/app.conf</code><span>ไม่สนตัวพิมพ์เล็กใหญ่</span></div><div class="cmd-ex"><code class="inline-code">grep -rn vecskill conf</code><span>ทุกไฟล์ในโฟลเดอร์</span></div><div class="cmd-ex"><code class="inline-code">grep -v '^#' conf/app.conf</code><span>บรรทัดที่ไม่ตรง</span></div><div class="cmd-ex"><code class="inline-code">grep -c ' 404 ' logs/access.log</code><span>นับจำนวนบรรทัด</span></div><div class="cmd-ex"><code class="inline-code">grep -C 2 debug conf/app.conf</code><span>พร้อมบริบทก่อนและหลัง 2 บรรทัด</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">sed</code></strong> ⭐</td><td>แก้ข้อความเป็นชุด ดูเรื่องที่ 4<div class="cmd-ex"><code class="inline-code">sed 's/80/8080/' conf/app.conf</code><span>แทนที่และแสดงผล ไฟล์ยังไม่เปลี่ยน</span></div><div class="cmd-ex"><code class="inline-code">sed -i.bak '/^port/s/80/8080/' conf/app.conf</code><span>แก้ไฟล์จริง เก็บของเดิมเป็น .bak</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">awk</code></strong> ⭐</td><td>ทำงานกับคอลัมน์ ดูเรื่องที่ 4<div class="cmd-ex"><code class="inline-code">awk '{print $1, $9}' logs/access.log | head</code><span>คอลัมน์ที่ 1 และ 9</span></div><div class="cmd-ex"><code class="inline-code">awk -F: '{print $1}' /etc/passwd</code><span>แบ่งคอลัมน์ด้วย :</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">cut</code></strong></td><td>ตัดคอลัมน์แบบง่าย<div class="cmd-ex"><code class="inline-code">cut -d: -f1,7 /etc/passwd</code><span>ช่องที่ 1 และ 7 คั่นด้วย :</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">sort</code></strong> ⭐</td><td>เรียงลำดับ<div class="cmd-ex"><code class="inline-code">sort -n ports.txt</code><span>เรียงแบบตัวเลข 80 มาก่อน 443</span></div><div class="cmd-ex"><code class="inline-code">sort -t: -k3 -n /etc/passwd</code><span>เรียงตามช่องที่ 3</span></div><div class="cmd-ex"><code class="inline-code">du -sh logs/* | sort -h</code><span>เข้าใจหน่วย K M G</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">uniq</code></strong> ⭐</td><td>รวมบรรทัดซ้ำที่อยู่ติดกัน ใช้หลัง sort<div class="cmd-ex"><code class="inline-code">sort ports.txt | uniq -c</code><span>นับจำนวนครั้ง</span></div><div class="cmd-ex"><code class="inline-code">sort ports.txt | uniq -d</code><span>เฉพาะค่าที่ซ้ำ</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">tr</code></strong></td><td>แปลงหรือลบตัวอักษร<div class="cmd-ex"><code class="inline-code">echo server01 | tr a-z A-Z</code><span>เป็นตัวพิมพ์ใหญ่</span></div><div class="cmd-ex"><code class="inline-code">tr -d '\r' &lt; win.txt &gt; unix.txt</code><span>ลบ ^M จากไฟล์ที่มาจาก Windows</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">diff</code></strong> ⭐</td><td>เทียบสองไฟล์<div class="cmd-ex"><code class="inline-code">diff -u conf/app.conf.bak conf/app.conf</code><span>- คือของเดิม + คือของใหม่</span></div><div class="cmd-ex"><code class="inline-code">diff -rq conf backup</code><span>ทั้งโฟลเดอร์ บอกเฉพาะชื่อไฟล์ที่ต่าง</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">column</code></strong></td><td>จัดเป็นตาราง<div class="cmd-ex"><code class="inline-code">column -t -s: /etc/passwd | less -S</code><span>อ่าน /etc/passwd ง่ายขึ้น</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">jq</code></strong></td><td>อ่านและกรอง JSON<div class="cmd-ex"><code class="inline-code">ip -j addr | jq -r '.[].ifname'</code><span>ชื่อการ์ดเครือข่ายทุกใบ</span></div></td></tr>
                </table>
                <h5 class="cmd-sub">⚙️ ขั้นสูง</h5>
                <table class="grading-table">
                    <tr><th>โจทย์และวิธีทำ</th></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>IP ใดเรียกเว็บมากที่สุด</strong><pre class="cmd-pre">awk '{print $1}' logs/access.log | sort | uniq -c | sort -rn | head -5</pre>สูตรนับและจัดอันดับที่ใช้ได้กับ Log ทุกชนิด</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ดึงเฉพาะส่วนที่ตรง ไม่เอาทั้งบรรทัด</strong><pre class="cmd-pre">grep -oE '^([0-9]{1,3}\.){3}[0-9]{1,3}' logs/access.log | sort -u | wc -l</pre><code class="inline-code">-o</code> พิมพ์เฉพาะส่วนที่ตรง ได้จำนวน IP ที่ไม่ซ้ำ</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>นับรหัสผลลัพธ์ทั้งหมดรอบเดียว</strong><pre class="cmd-pre">awk '{n[$9]++} END {for (c in n) print c, n[c]}' logs/access.log</pre><code class="inline-code">n[ ]</code> คือตารางสะสม ไม่ต้องใช้ sort กับ uniq จึงเร็วกว่ากับไฟล์ใหญ่</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>แยกตามชั่วโมง</strong><pre class="cmd-pre">awk -F: '{n[$2]++} END {for (h in n) print h, n[h]}' logs/access.log | sort</pre>แบ่งด้วย <code class="inline-code">:</code> ช่องที่ 2 ของ Log เว็บจึงเป็นชั่วโมง</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>หาสิ่งที่มีในไฟล์หนึ่งแต่ไม่มีในอีกไฟล์</strong><pre class="cmd-pre">comm -23 &lt;(sort -u ports.txt) &lt;(sort -u ports-allow.txt)</pre><code class="inline-code">comm</code> ต้องได้ข้อมูลที่เรียงแล้ว <code class="inline-code">-23</code> เหลือเฉพาะที่มีในไฟล์แรก</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ดูเฉพาะค่าที่มีผลใน Config</strong><pre class="cmd-pre">grep -vE '^[[:space:]]*(#|$)' /etc/ssh/sshd_config</pre>ตัดหมายเหตุและบรรทัดว่าง ไฟล์ร้อยบรรทัดมักเหลือไม่ถึงสิบ</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>รวมหลายบรรทัดเป็นบรรทัดเดียว</strong><pre class="cmd-pre">paste -sd, ports.txt</pre>ได้ค่าคั่นด้วย <code class="inline-code">,</code> พร้อมนำไปใส่คำสั่งอื่น</td></tr>
                </table>
                </div>
                </details>
                <details class="cmd-cat" id="cmd-find" data-k="ค้นหาไฟล์ locate which xargs ค้นหา"><summary><span>🗂️ <strong>ค้นหาไฟล์</strong> <small>4 คำสั่ง, ขั้นสูง 6 เรื่อง</small></span></summary>
                <div class="cmd-body">
                <h5 class="cmd-sub">พื้นฐาน</h5>
                <table class="grading-table">
                    <tr><th width="20%">คำสั่ง</th><th>หน้าที่และตัวอย่าง</th></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">find</code></strong> ⭐</td><td>ค้นหาสดตามเงื่อนไข<div class="cmd-ex"><code class="inline-code">find conf -name '*.conf'</code><span>ตามชื่อ ครอบคำพูดทุกครั้ง</span></div><div class="cmd-ex"><code class="inline-code">find logs -type f -size +10M</code><span>ไฟล์ใหญ่กว่า 10 MB</span></div><div class="cmd-ex"><code class="inline-code">find logs -mtime +30</code><span>แก้ล่าสุดเกิน 30 วัน</span></div><div class="cmd-ex"><code class="inline-code">find conf -mmin -60</code><span>แก้ภายใน 60 นาที ใช้หาว่าเพิ่งเปลี่ยนอะไร</span></div><div class="cmd-ex"><code class="inline-code">find ~ -maxdepth 1 -type d</code><span>เฉพาะโฟลเดอร์ ไม่ลงชั้นลึก</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">which</code></strong></td><td>ไฟล์ของคำสั่งอยู่ที่ใด<div class="cmd-ex"><code class="inline-code">which nano</code><span>ไม่มีผลคือยังไม่ได้ติดตั้ง</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">locate</code></strong></td><td>ค้นจากฐานข้อมูล เร็วแต่ไม่สด (ติดตั้ง plocate)<div class="cmd-ex"><code class="inline-code">locate sshd_config</code><span>สั่ง sudo updatedb เพื่อปรับฐานข้อมูลก่อน</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">xargs</code></strong></td><td>นำรายการที่รับเข้ามาเป็นเป้าหมายของคำสั่ง<div class="cmd-ex"><code class="inline-code">find conf -name '*.conf' -print0 | xargs -0 grep -l port</code><span>ใช้ -print0 คู่กับ -0 เสมอ ชื่อที่มีช่องว่างจึงไม่พัง</span></div></td></tr>
                </table>
                <h5 class="cmd-sub">⚙️ ขั้นสูง</h5>
                <table class="grading-table">
                    <tr><th>โจทย์และวิธีทำ</th></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ทำงานกับทุกไฟล์ที่พบ</strong><pre class="cmd-pre">find logs -name '*.log' -mtime +30 -exec gzip -v {} +</pre><code class="inline-code">+</code> ส่งหลายไฟล์ต่อครั้ง เร็วกว่า <code class="inline-code">\;</code> ที่เรียกใหม่ทีละไฟล์</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>หลายเงื่อนไขรวมกัน</strong><pre class="cmd-pre">find logs \( -name '*.log' -o -name '*.gz' \) -size +10k</pre><code class="inline-code">-o</code> คือหรือ ต้องมีวงเล็บพร้อม <code class="inline-code">\</code> นำหน้า</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>หาไฟล์สิทธิ์หละหลวม</strong><pre class="cmd-pre">sudo find /srv /etc -xdev -type f -perm -o+w</pre>ไฟล์ที่ใครก็เขียนได้ <code class="inline-code">-xdev</code> ไม่ข้ามไประบบไฟล์อื่น</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ไฟล์ใหม่กว่าไฟล์อ้างอิง</strong><pre class="cmd-pre">sudo find /etc -newer /etc/hostname -type f</pre>ตอบคำถามว่าหลังจากนั้นมีค่าตั้งใดเปลี่ยนบ้าง</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ไฟล์ที่ใหญ่ที่สุด</strong><pre class="cmd-pre">sudo find /var -xdev -type f -printf '%s %p\n' | sort -rn | head | numfmt --field=1 --to=iec</pre><code class="inline-code">numfmt</code> แปลงไบต์เป็น K M G</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ทำงานขนานหลายตัว</strong><pre class="cmd-pre">find conf -type f -print0 | xargs -0 -P 4 -n 1 sha256sum</pre><code class="inline-code">-P 4</code> ทำพร้อมกัน 4 งาน <code class="inline-code">-n 1</code> งานละหนึ่งไฟล์</td></tr>
                </table>
                <p class="cmd-warn">⚠️ <code class="inline-code">-delete</code> ต้องอยู่<strong>ท้ายสุด</strong> ถ้าวางก่อนเงื่อนไข จะลบทุกไฟล์ที่พบ ให้สั่งโดยไม่ใส่ <code class="inline-code">-delete</code> เพื่อดูรายการก่อนทุกครั้ง</p>
                </div>
                </details>
                <details class="cmd-cat" id="cmd-proc" data-k="Process และงานเบื้องหลัง kill cpu memory signal หยุด โปรแกรม ค้าง"><summary><span>⚙️ <strong>Process และงานเบื้องหลัง</strong> <small>13 คำสั่ง, ขั้นสูง 6 เรื่อง</small></span></summary>
                <div class="cmd-body">
                <h5 class="cmd-sub">พื้นฐาน</h5>
                <table class="grading-table">
                    <tr><th width="20%">คำสั่ง</th><th>หน้าที่และตัวอย่าง</th></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">ps</code></strong> ⭐</td><td>ภาพนิ่งของ Process<div class="cmd-ex"><code class="inline-code">ps aux</code><span>ทุกตัวของทุกคน</span></div><div class="cmd-ex"><code class="inline-code">ps aux --sort=-%cpu | head</code><span>ใช้ CPU มากสุดก่อน เปลี่ยนเป็น -%mem ได้</span></div><div class="cmd-ex"><code class="inline-code">ps -fp 1</code><span>เฉพาะ PID ที่ระบุ</span></div><div class="cmd-ex"><code class="inline-code">ps -u sysadmin</code><span>เฉพาะของผู้ใช้</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">top</code></strong> ⭐</td><td>ดูสด <code class="inline-code">P</code> เรียง CPU <code class="inline-code">M</code> เรียงหน่วยความจำ <code class="inline-code">1</code> แยกแกน <code class="inline-code">q</code> ออก<div class="cmd-ex"><code class="inline-code">top -u www-data</code><span>เฉพาะของผู้ใช้</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">htop</code></strong></td><td>เหมือน top แต่ใช้ง่ายกว่า <code class="inline-code">F4</code> กรอง <code class="inline-code">F5</code> แผนผัง <code class="inline-code">F9</code> ส่งสัญญาณ</td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">pgrep</code></strong> ⭐</td><td>หา PID จากชื่อ<div class="cmd-ex"><code class="inline-code">pgrep -a ssh</code><span>พร้อมคำสั่งเต็ม</span></div><div class="cmd-ex"><code class="inline-code">pgrep -af 'sleep 300'</code><span>-f เทียบกับทั้งบรรทัดคำสั่ง</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">kill</code></strong> ⭐</td><td>ส่งสัญญาณถึง PID ดูเรื่องที่ 5<div class="cmd-ex"><code class="inline-code">kill 1234</code><span>ขอให้หยุดตามปกติ (SIGTERM)</span></div><div class="cmd-ex"><code class="inline-code">kill -9 1234</code><span>บังคับหยุด ใช้เมื่อวิธีแรกไม่ได้ผล</span></div><div class="cmd-ex"><code class="inline-code">kill -l</code><span>รายชื่อสัญญาณทั้งหมด</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">pkill</code></strong> ⭐</td><td>ส่งสัญญาณตามชื่อ<div class="cmd-ex"><code class="inline-code">pkill -f stubborn.sh</code><span>ตรวจด้วย pgrep -af ก่อน จะได้ไม่โดนตัวอื่น</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">killall</code></strong></td><td>หยุดทุกตัวที่ชื่อตรงกันพอดี<div class="cmd-ex"><code class="inline-code">killall sleep</code><span>ทุก sleep ของเรา</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">jobs</code></strong> ⭐</td><td>งานของ Shell นี้ ใช้คู่กับ <code class="inline-code">bg</code> และ <code class="inline-code">fg</code><div class="cmd-ex"><code class="inline-code">sleep 300 &amp;</code><span>& ทำเบื้องหลังตั้งแต่แรก</span></div><div class="cmd-ex"><code class="inline-code">jobs -l</code><span>รายการพร้อม PID</span></div><div class="cmd-ex"><code class="inline-code">fg %1</code><span>ดึงงานที่ 1 กลับมาหน้าจอ</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">nohup</code></strong></td><td>ไม่หยุดเมื่อออกจากระบบ<div class="cmd-ex"><code class="inline-code">nohup ./stubborn.sh &gt; run.log 2&gt;&amp;1 &amp;</code><span>งานยาวที่ต้องโต้ตอบใช้ tmux ดีกว่า</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">nice</code></strong></td><td>ลดลำดับความสำคัญ เลขมากคือยอมให้ผู้อื่นก่อน<div class="cmd-ex"><code class="inline-code">nice -n 10 sha256sum logs/big.log</code><span>ทำงานหนักโดยรบกวนบริการน้อยลง</span></div><div class="cmd-ex"><code class="inline-code">sudo renice -n 5 -p 1234</code><span>ปรับตัวที่ทำงานอยู่</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">pstree</code></strong></td><td>แสดงแม่และลูก<div class="cmd-ex"><code class="inline-code">pstree -p | less</code><span>พร้อม PID</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">watch</code></strong></td><td>สั่งซ้ำทุกช่วงเวลา<div class="cmd-ex"><code class="inline-code">watch -n 2 -d 'df -h /'</code><span>ทุก 2 วินาที -d เน้นค่าที่เปลี่ยน</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">timeout</code></strong></td><td>จำกัดเวลา<div class="cmd-ex"><code class="inline-code">timeout 3 ping 172.16.3.1</code><span>หยุดเองใน 3 วินาที รหัสจบ 124 คือหมดเวลา</span></div></td></tr>
                </table>
                <h5 class="cmd-sub">⚙️ ขั้นสูง</h5>
                <table class="grading-table">
                    <tr><th>โจทย์และวิธีทำ</th></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>เลือกคอลัมน์ที่อยากเห็น</strong><pre class="cmd-pre">ps -eo pid,ppid,user,%cpu,%mem,stat,etime,cmd --sort=-%mem | head -5</pre><code class="inline-code">etime</code> คือทำงานมานานเท่าใด <code class="inline-code">ppid</code> คือตัวแม่</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>Process นี้เปิดไฟล์และพอร์ตใดอยู่</strong><pre class="cmd-pre">sudo lsof -p $(pgrep -o sshd) | tail -5</pre><code class="inline-code">pgrep -o</code> เลือกตัวที่เก่าที่สุด ซึ่งมักเป็นตัวแม่</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ใครใช้ดิสก์นี้อยู่</strong><pre class="cmd-pre">sudo fuser -vm /srv/data</pre>ใช้เมื่อ <code class="inline-code">umount</code> แจ้งว่า target is busy</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>โปรแกรมค้างเพราะรออะไร</strong><pre class="cmd-pre">strace -f -e trace=connect curl -s -m 3 -o /dev/null http://127.0.0.1 2&gt;&amp;1 | grep 'connect('</pre>เห็นปลายทางที่โปรแกรมพยายามต่อ ใช้กับตัวที่ทำงานอยู่ได้ด้วย <code class="inline-code">sudo strace -p PID</code></td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>จำกัดทรัพยากรของงานหนึ่งงาน</strong><pre class="cmd-pre">sudo systemd-run --scope -p MemoryMax=200M -p CPUQuota=50% sleep 1</pre>งานหนักจะไม่ทำให้บริการอื่นช้าตาม</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>รอให้งานเบื้องหลังเสร็จทั้งหมด</strong><pre class="cmd-pre">sleep 2 &amp; sleep 3 &amp; wait; echo เสร็จแล้ว</pre><code class="inline-code">wait</code> ใช้ในสคริปต์ที่ทำหลายงานพร้อมกัน</td></tr>
                </table>
                <p class="cmd-warn">⚠️ เริ่มจาก <code class="inline-code">kill</code> ธรรมดาเสมอ <code class="inline-code">kill -9</code> ไม่ให้โปรแกรมบันทึกข้อมูลหรือปิดไฟล์ ฐานข้อมูลอาจเสียหาย ส่วนบริการของ systemd ให้ใช้ <code class="inline-code">systemctl stop</code> มิฉะนั้นอาจถูกเปิดขึ้นใหม่เอง</p>
                </div>
                </details>
                <details class="cmd-cat" id="cmd-pack" data-k="บีบอัดและสำรอง tar gzip zip archive compress backup"><summary><span>📦 <strong>บีบอัดและสำรอง</strong> <small>5 คำสั่ง, ขั้นสูง 5 เรื่อง</small></span></summary>
                <div class="cmd-body">
                <h5 class="cmd-sub">พื้นฐาน</h5>
                <table class="grading-table">
                    <tr><th width="20%">คำสั่ง</th><th>หน้าที่และตัวอย่าง</th></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">tar</code></strong> ⭐</td><td>รวมหลายไฟล์เป็นไฟล์เดียว รักษาสิทธิ์ไว้<div class="cmd-ex"><code class="inline-code">tar -czf backup/conf.tar.gz conf</code><span>สร้าง: c สร้าง z gzip f ชื่อไฟล์</span></div><div class="cmd-ex"><code class="inline-code">tar -tzf backup/conf.tar.gz</code><span>t ดูรายการ ยังไม่แตกไฟล์</span></div><div class="cmd-ex"><code class="inline-code">tar -xzf backup/conf.tar.gz -C restore</code><span>x แตกไฟล์ -C ไปที่ restore</span></div><div class="cmd-ex"><code class="inline-code">tar -xzf backup/conf.tar.gz -C restore conf/app.conf</code><span>เอาเฉพาะไฟล์เดียว</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">gzip</code></strong></td><td>บีบอัดไฟล์เดียว<div class="cmd-ex"><code class="inline-code">gzip -kf logs/access.log</code><span>-k เก็บต้นฉบับ -f ทับไฟล์ .gz เดิม</span></div><div class="cmd-ex"><code class="inline-code">gunzip -c logs/access.log.gz | head -2</code><span>อ่านโดยไม่แตกไฟล์</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">zstd</code></strong></td><td>บีบอัดรุ่นใหม่ เร็ว และไฟล์มักเล็กกว่า gzip<div class="cmd-ex"><code class="inline-code">tar -caf backup/all.tar.zst conf logs</code><span>-a เลือกวิธีบีบอัดจากนามสกุล</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">zip</code></strong></td><td>เมื่อผู้รับใช้ Windows (ติดตั้งเพิ่ม)<div class="cmd-ex"><code class="inline-code">zip -r conf.zip conf</code><span>-r ทั้งโฟลเดอร์</span></div><div class="cmd-ex"><code class="inline-code">unzip -l conf.zip</code><span>ดูรายการก่อนแตก</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">sha256sum</code></strong></td><td>ตรวจว่าไฟล์ไม่เสียหาย<div class="cmd-ex"><code class="inline-code">sha256sum backup/*.tar.* &gt; SHA256SUMS</code><span>บันทึกค่าไว้</span></div><div class="cmd-ex"><code class="inline-code">sha256sum -c SHA256SUMS</code><span>ตรวจหลังย้าย ต้องได้ OK</span></div></td></tr>
                </table>
                <h5 class="cmd-sub">⚙️ ขั้นสูง</h5>
                <table class="grading-table">
                    <tr><th>โจทย์และวิธีทำ</th></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ยกเว้นบางไฟล์</strong><pre class="cmd-pre">tar --exclude='*.bak' --exclude=big.log -czf backup/lab.tar.gz conf logs</pre>วาง <code class="inline-code">--exclude</code> ก่อนรายชื่อโฟลเดอร์</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>สำรองเฉพาะที่เปลี่ยน</strong><pre class="cmd-pre">tar -g backup/snap.db -czf backup/inc-$(date +%F-%H%M%S).tar.gz conf</pre>ครั้งแรกเก็บทั้งหมด ครั้งต่อไปเก็บเฉพาะที่เปลี่ยน ตามบันทึกใน <code class="inline-code">snap.db</code></td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ส่งเข้าอีกเครื่องโดยไม่สร้างไฟล์พัก</strong><pre class="cmd-pre">tar -cz conf | ssh server01 'tar -xz -C restore'</pre>ใช้เมื่อดิสก์ต้นทางใกล้เต็ม และมักเร็วกว่า scp เมื่อมีไฟล์เล็กจำนวนมาก</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>แบ่งไฟล์ใหญ่เป็นชิ้น</strong><pre class="cmd-pre">split -b 10K backup/all.tar.zst part- &amp;&amp; cat part-* | cmp - backup/all.tar.zst &amp;&amp; echo เหมือนเดิม</pre>รวมกลับด้วย <code class="inline-code">cat</code> แล้วตรวจว่าตรงกับต้นฉบับ</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>เทียบไฟล์สำรองกับของจริง</strong><pre class="cmd-pre">tar -dzf backup/conf.tar.gz &amp;&amp; echo ตรงกัน</pre><code class="inline-code">-d</code> บอกไฟล์ที่ต่างจากในดิสก์</td></tr>
                </table>
                <p class="cmd-warn">⚠️ ดูรายการด้วย <code class="inline-code">-t</code> ก่อนแตกไฟล์จากผู้อื่น และแตกในโฟลเดอร์ใหม่เสมอ เพราะไฟล์ชื่อเดียวกันจะถูกเขียนทับทันที</p>
                </div>
                </details>
                <details class="cmd-cat" id="cmd-disk" data-k="ดิสก์และพื้นที่ storage mount เต็ม พื้นที่"><summary><span>💽 <strong>ดิสก์และพื้นที่</strong> <small>7 คำสั่ง, ขั้นสูง 4 เรื่อง</small></span></summary>
                <div class="cmd-body">
                <h5 class="cmd-sub">พื้นฐาน</h5>
                <table class="grading-table">
                    <tr><th width="20%">คำสั่ง</th><th>หน้าที่และตัวอย่าง</th></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">df</code></strong> ⭐</td><td>พื้นที่ของแต่ละระบบไฟล์<div class="cmd-ex"><code class="inline-code">df -h</code><span>หน่วยอ่านง่าย</span></div><div class="cmd-ex"><code class="inline-code">df -hT -x tmpfs</code><span>พร้อมชนิด ตัดระบบไฟล์ชั่วคราว</span></div><div class="cmd-ex"><code class="inline-code">df -i /</code><span>จำนวน inode</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">du</code></strong> ⭐</td><td>ขนาดของโฟลเดอร์<div class="cmd-ex"><code class="inline-code">du -sh logs</code><span>รวมเป็นค่าเดียว</span></div><div class="cmd-ex"><code class="inline-code">sudo du -xh --max-depth=1 /var | sort -h</code><span>โฟลเดอร์ใดใหญ่ ใหญ่สุดอยู่ล่าง</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">lsblk</code></strong> ⭐</td><td>ดิสก์และพาร์ทิชันเป็นแผนผัง<div class="cmd-ex"><code class="inline-code">lsblk -f</code><span>พร้อมชนิดระบบไฟล์ UUID และจุด mount</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">findmnt</code></strong></td><td>จุด mount ทั้งหมด<div class="cmd-ex"><code class="inline-code">findmnt /srv/data</code><span>ของจุดเดียว</span></div><div class="cmd-ex"><code class="inline-code">sudo findmnt --verify</code><span>ตรวจ fstab ก่อนรีบูต</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">mount</code></strong></td><td>นำระบบไฟล์มาต่อ<div class="cmd-ex"><code class="inline-code">sudo mount -a</code><span>ทำตาม fstab ทั้งหมด</span></div><div class="cmd-ex"><code class="inline-code">sudo umount /mnt</code><span>ถอดออก</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">blkid</code></strong></td><td>UUID และชนิดของระบบไฟล์<div class="cmd-ex"><code class="inline-code">sudo blkid</code><span>นำ UUID ไปใส่ fstab</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">ncdu</code></strong></td><td>สำรวจพื้นที่แบบเมนู (ติดตั้งเพิ่ม)<div class="cmd-ex"><code class="inline-code">sudo ncdu -x /var</code><span>ลูกศรเลือก d ลบ q ออก</span></div></td></tr>
                </table>
                <h5 class="cmd-sub">⚙️ ขั้นสูง</h5>
                <table class="grading-table">
                    <tr><th>โจทย์และวิธีทำ</th></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ดิสก์เต็มแต่หาไฟล์ใหญ่ไม่พบ</strong><pre class="cmd-pre">sudo lsof +L1</pre>ไฟล์ที่ถูกลบแล้วแต่ยังมีโปรแกรมเปิดอยู่ เริ่มบริการนั้นใหม่พื้นที่จึงคืน</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>วัดความเร็วเขียนอย่างคร่าว ๆ</strong><pre class="cmd-pre">dd if=/dev/zero of=$HOME/dd.test bs=1M count=200 oflag=direct; rm ~/dd.test</pre><code class="inline-code">oflag=direct</code> ไม่ผ่านหน่วยความจำ ตรวจชื่อหลัง <code class="inline-code">of=</code> ให้ดี</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ดิสก์ทำงานหนักหรือไม่</strong><pre class="cmd-pre">iostat -xz 1 2</pre>ดู <code class="inline-code">%util</code> ใกล้ 100 และ <code class="inline-code">w_await</code> สูงคือดิสก์ตามไม่ทัน</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ขยาย LV ขณะใช้งาน</strong><pre class="cmd-pre">sudo lvextend -r -L +2G /dev/ubuntu-vg/ubuntu-lv</pre><code class="inline-code">-r</code> ขยายระบบไฟล์ให้ด้วย ต้องมีที่ว่างใน VG ตรวจด้วย <code class="inline-code">sudo vgs</code></td></tr>
                </table>
                <p class="cmd-warn">⚠️ <code class="inline-code">dd</code> และ <code class="inline-code">mkfs</code> เขียนทับดิสก์ที่ระบุทันที ดู <code class="inline-code">lsblk</code> ก่อนทุกครั้งว่าเลือกถูกลูก</p>
                </div>
                </details>
                <details class="cmd-cat" id="cmd-user" data-k="ผู้ใช้ กลุ่ม และสิทธิ์ permission chmod chown sudo password รหัสผ่าน สิทธิ์"><summary><span>👤 <strong>ผู้ใช้ กลุ่ม และสิทธิ์</strong> <small>9 คำสั่ง, ขั้นสูง 5 เรื่อง</small></span></summary>
                <div class="cmd-body">
                <h5 class="cmd-sub">พื้นฐาน</h5>
                <table class="grading-table">
                    <tr><th width="20%">คำสั่ง</th><th>หน้าที่และตัวอย่าง</th></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">id</code></strong> ⭐</td><td>UID และกลุ่มของผู้ใช้<div class="cmd-ex"><code class="inline-code">id sysadmin</code><span>ตรวจหลังเพิ่มเข้ากลุ่ม</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">sudo</code></strong> ⭐</td><td>ทำงานด้วยสิทธิ์ root<div class="cmd-ex"><code class="inline-code">sudo -l</code><span>มีสิทธิ์สั่งอะไรบ้าง</span></div><div class="cmd-ex"><code class="inline-code">sudo -u www-data id</code><span>ทำในฐานะผู้ใช้อื่น</span></div><div class="cmd-ex"><code class="inline-code">sudo -i</code><span>เปิด Shell ของ root ออกด้วย exit</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">adduser</code></strong> ⭐</td><td>สร้างบัญชีแบบถามตอบ<div class="cmd-ex"><code class="inline-code">sudo adduser mana</code><span>สร้างบ้านและตั้งรหัสให้ครบ</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">usermod</code></strong> ⭐</td><td>แก้บัญชี<div class="cmd-ex"><code class="inline-code">sudo usermod -aG sudo mana</code><span>เพิ่มเข้ากลุ่ม ถ้าลืม -a จะหลุดจากกลุ่มเสริมเดิมทั้งหมด</span></div><div class="cmd-ex"><code class="inline-code">sudo usermod -L mana</code><span>ล็อกการใช้รหัสผ่าน</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">deluser</code></strong></td><td>ลบบัญชี<div class="cmd-ex"><code class="inline-code">sudo deluser --remove-home mana</code><span>ลบบ้านด้วย สำรองก่อน</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">passwd</code></strong> ⭐</td><td>เปลี่ยนรหัสผ่าน<div class="cmd-ex"><code class="inline-code">sudo passwd -S mana</code><span>ดูสถานะ</span></div><div class="cmd-ex"><code class="inline-code">sudo passwd mana</code><span>ตั้งให้ผู้อื่น</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">chmod</code></strong> ⭐</td><td>เปลี่ยนสิทธิ์<div class="cmd-ex"><code class="inline-code">chmod 640 conf/app.conf</code><span>เจ้าของอ่านเขียน กลุ่มอ่าน</span></div><div class="cmd-ex"><code class="inline-code">chmod u+x stubborn.sh</code><span>เพิ่มสิทธิ์ให้รันได้</span></div><div class="cmd-ex"><code class="inline-code">chmod -R u=rwX,g=rX,o= conf</code><span>X ใหญ่ให้ x เฉพาะโฟลเดอร์</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">chown</code></strong> ⭐</td><td>เปลี่ยนเจ้าของ<div class="cmd-ex"><code class="inline-code">sudo chown -R sysadmin:sysadmin conf</code><span>ทั้งเจ้าของและกลุ่ม</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">w</code></strong></td><td>ใครอยู่ในระบบและทำอะไร<div class="cmd-ex"><code class="inline-code">w</code><span>มาจาก IP ใด เริ่มเมื่อใด</span></div></td></tr>
                </table>
                <h5 class="cmd-sub">⚙️ ขั้นสูง</h5>
                <table class="grading-table">
                    <tr><th>โจทย์และวิธีทำ</th></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ทำไมผู้ใช้นี้เปิดไฟล์ไม่ได้</strong><pre class="cmd-pre">namei -l ~/cmd-lab/conf/app.conf</pre>แสดงสิทธิ์ทุกชั้นของเส้นทาง ติดที่ชั้นใดเห็นทันที</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ทดสอบแทนผู้ใช้โดยไม่ต้องรู้รหัส</strong><pre class="cmd-pre">sudo -u nobody test -r ~/cmd-lab/conf/app.conf &amp;&amp; echo อ่านได้ || echo อ่านไม่ได้</pre>ตรวจสิทธิ์จริงก่อนแจ้งว่าแก้แล้ว</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ให้สิทธิ์เพิ่มคนเดียวโดยไม่แตะกลุ่ม</strong><pre class="cmd-pre">setfacl -m u:www-data:r conf/app.conf &amp;&amp; getfacl conf/app.conf</pre>ยกเลิกด้วย <code class="inline-code">setfacl -b</code></td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>แก้ sudoers อย่างปลอดภัย</strong><pre class="cmd-pre">sudo visudo -c</pre><code class="inline-code">-c</code> ตรวจอย่างเดียว เวลาแก้ให้ใช้ <code class="inline-code">sudo visudo -f /etc/sudoers.d/ชื่อ</code> เพราะตรวจไวยากรณ์ก่อนบันทึก</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>คัดลอกสิทธิ์จากไฟล์ต้นแบบ</strong><pre class="cmd-pre">chmod --reference=conf/app.conf ports.txt</pre>ใช้กับ <code class="inline-code">chown</code> ได้เช่นกัน</td></tr>
                </table>
                <p class="cmd-warn">⚠️ <code class="inline-code">chmod -R 777</code> ไม่ใช่วิธีแก้ Permission denied เพราะทำให้ทุกคนแก้ไฟล์ได้ หาชั้นที่ติดด้วย <code class="inline-code">namei -l</code> แล้วแก้เฉพาะจุด</p>
                </div>
                </details>
                <details class="cmd-cat" id="cmd-pkg" data-k="แพ็กเกจ apt install update ติดตั้ง ถอน"><summary><span>🧩 <strong>แพ็กเกจ</strong> <small>6 คำสั่ง, ขั้นสูง 4 เรื่อง</small></span></summary>
                <div class="cmd-body">
                <h5 class="cmd-sub">พื้นฐาน</h5>
                <table class="grading-table">
                    <tr><th width="20%">คำสั่ง</th><th>หน้าที่และตัวอย่าง</th></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">apt update</code></strong> ⭐</td><td>โหลดรายการล่าสุด ยังไม่ติดตั้ง<div class="cmd-ex"><code class="inline-code">sudo apt update</code><span>ทำก่อนติดตั้งทุกครั้ง</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">apt upgrade</code></strong> ⭐</td><td>ปรับรุ่นทั้งหมด<div class="cmd-ex"><code class="inline-code">apt list --upgradable</code><span>ดูก่อนว่าจะเปลี่ยนอะไร</span></div><div class="cmd-ex"><code class="inline-code">sudo apt upgrade</code><span>ปรับรุ่น</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">apt install</code></strong> ⭐</td><td>ติดตั้ง<div class="cmd-ex"><code class="inline-code">sudo apt install tree plocate ncdu zip</code><span>หลายตัวพร้อมกัน</span></div><div class="cmd-ex"><code class="inline-code">apt install -s nginx</code><span>-s จำลอง ยังไม่ทำจริง</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">apt remove</code></strong></td><td>ถอน<div class="cmd-ex"><code class="inline-code">sudo apt purge tree</code><span>ลบไฟล์ตั้งค่าด้วย ส่วน remove เก็บไว้</span></div><div class="cmd-ex"><code class="inline-code">sudo apt autoremove</code><span>ลบตัวที่ไม่มีใครใช้แล้ว</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">apt search</code></strong></td><td>ค้นหาและดูรายละเอียด<div class="cmd-ex"><code class="inline-code">apt search --names-only '^tmux'</code><span>ค้นเฉพาะชื่อ</span></div><div class="cmd-ex"><code class="inline-code">apt show tmux</code><span>รุ่น ขนาด คำอธิบาย</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">dpkg</code></strong></td><td>ข้อมูลของที่ติดตั้งแล้ว<div class="cmd-ex"><code class="inline-code">dpkg -L openssh-server</code><span>แพ็กเกจนี้วางไฟล์ใดบ้าง</span></div><div class="cmd-ex"><code class="inline-code">dpkg -S /usr/bin/less</code><span>ไฟล์นี้มาจากแพ็กเกจใด</span></div></td></tr>
                </table>
                <h5 class="cmd-sub">⚙️ ขั้นสูง</h5>
                <table class="grading-table">
                    <tr><th>โจทย์และวิธีทำ</th></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>มาจากที่ใดและมีรุ่นใดบ้าง</strong><pre class="cmd-pre">apt policy openssh-server</pre>ดูรุ่นที่ติดตั้ง รุ่นที่จะได้ และ Repository ต้นทาง</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>หยุดไม่ให้ปรับรุ่นชั่วคราว</strong><pre class="cmd-pre">sudo apt-mark hold nginx; apt-mark showhold; sudo apt-mark unhold nginx</pre>ใช้ระหว่างรอทดสอบรุ่นใหม่ อย่าลืมปลด เพราะจะไม่ได้รับการแก้ช่องโหว่</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ดูว่าติดตั้งอะไรไปเมื่อใด</strong><pre class="cmd-pre">grep ' install ' /var/log/dpkg.log | tail -5</pre>ใช้ไล่หาสาเหตุเมื่อระบบเริ่มผิดปกติ</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ไฟล์ของแพ็กเกจถูกแก้หรือไม่</strong><pre class="cmd-pre">sudo dpkg --verify openssh-server</pre>ไม่มีข้อความคือยังเหมือนตอนติดตั้ง</td></tr>
                </table>
                </div>
                </details>
                <details class="cmd-cat" id="cmd-sys" data-k="บริการ Log และสถานะเครื่อง systemctl journalctl service reboot cron เวลา"><summary><span>🖥️ <strong>บริการ Log และสถานะเครื่อง</strong> <small>10 คำสั่ง, ขั้นสูง 6 เรื่อง</small></span></summary>
                <div class="cmd-body">
                <h5 class="cmd-sub">พื้นฐาน</h5>
                <table class="grading-table">
                    <tr><th width="20%">คำสั่ง</th><th>หน้าที่และตัวอย่าง</th></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">systemctl</code></strong> ⭐</td><td>ควบคุมบริการ<div class="cmd-ex"><code class="inline-code">systemctl status ssh</code><span>สถานะและ Log ล่าสุด</span></div><div class="cmd-ex"><code class="inline-code">sudo systemctl restart nginx</code><span>เริ่มใหม่</span></div><div class="cmd-ex"><code class="inline-code">sudo systemctl reload nginx</code><span>อ่านค่าใหม่โดยไม่ตัดผู้ใช้</span></div><div class="cmd-ex"><code class="inline-code">sudo systemctl enable --now nginx</code><span>เปิดเดี๋ยวนี้และทุกครั้งที่เปิดเครื่อง</span></div><div class="cmd-ex"><code class="inline-code">systemctl --failed</code><span>บริการที่ล้มเหลว</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">journalctl</code></strong> ⭐</td><td>อ่าน Log ของระบบ<div class="cmd-ex"><code class="inline-code">journalctl -u ssh -n 20 --no-pager</code><span>20 บรรทัดล่าสุดของบริการ</span></div><div class="cmd-ex"><code class="inline-code">journalctl -fu nginx</code><span>ดูสด</span></div><div class="cmd-ex"><code class="inline-code">journalctl -p err -b --no-pager</code><span>เฉพาะ error ตั้งแต่เปิดเครื่อง</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">uptime</code></strong></td><td>เปิดมานานเท่าใดและภาระงาน<div class="cmd-ex"><code class="inline-code">uptime; nproc</code><span>load average เทียบกับจำนวนแกนจาก nproc</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">free</code></strong> ⭐</td><td>หน่วยความจำ<div class="cmd-ex"><code class="inline-code">free -h</code><span>ดูช่อง available ไม่ใช่ free</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">hostnamectl</code></strong></td><td>ชื่อเครื่องและรุ่นระบบ<div class="cmd-ex"><code class="inline-code">hostnamectl</code><span>ดูทั้งหมด</span></div><div class="cmd-ex"><code class="inline-code">sudo hostnamectl set-hostname server01</code><span>ตั้งชื่อ</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">timedatectl</code></strong></td><td>เวลาและเขตเวลา<div class="cmd-ex"><code class="inline-code">timedatectl</code><span>ต้องเห็น synchronized: yes</span></div><div class="cmd-ex"><code class="inline-code">sudo timedatectl set-timezone Asia/Bangkok</code><span>ตั้งเป็นเวลาไทย</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">date</code></strong></td><td>วันเวลาตามรูปแบบ<div class="cmd-ex"><code class="inline-code">date +%F_%H%M</code><span>เช่น 2026-12-20_1430</span></div><div class="cmd-ex"><code class="inline-code">date -d '7 days ago' +%F</code><span>คำนวณย้อนหลัง</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">crontab</code></strong> ⭐</td><td>ตั้งเวลางาน<div class="cmd-ex"><code class="inline-code">crontab -l</code><span>ดูของเรา</span></div><div class="cmd-ex"><code class="inline-code">crontab -e</code><span>แก้ ช่องเรียงเป็น นาที ชั่วโมง วัน เดือน วันในสัปดาห์</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">reboot</code></strong> ⭐</td><td>เริ่มเครื่องใหม่ และปิดด้วย <code class="inline-code">poweroff</code><div class="cmd-ex"><code class="inline-code">sudo shutdown -r +5 'ปรับรุ่นระบบ'</code><span>อีก 5 นาที พร้อมแจ้งผู้ใช้</span></div><div class="cmd-ex"><code class="inline-code">sudo shutdown -c</code><span>ยกเลิก</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">dmesg</code></strong></td><td>ข้อความจาก Kernel<div class="cmd-ex"><code class="inline-code">sudo dmesg -T --level=err,warn | tail</code><span>ดิสก์หรือหน่วยความจำมีปัญหามักเห็นที่นี่</span></div></td></tr>
                </table>
                <h5 class="cmd-sub">⚙️ ขั้นสูง</h5>
                <table class="grading-table">
                    <tr><th>โจทย์และวิธีทำ</th></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>Log ช่วงเวลาที่เกิดเหตุ</strong><pre class="cmd-pre">journalctl --since '1 hour ago' -p warning --no-pager | tail</pre>ใส่เวลาตรง ๆ ได้ เช่น <code class="inline-code">--since '2026-12-20 08:00' --until '2026-12-20 09:00'</code></td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>Log ก่อนรีบูตครั้งล่าสุด</strong><pre class="cmd-pre">journalctl -b -1 -n 20 --no-pager</pre>ใช้หาว่าเครื่องดับเพราะอะไร <code class="inline-code">--list-boots</code> ดูรอบทั้งหมด</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ใครพยายามเข้าแล้วไม่สำเร็จ</strong><pre class="cmd-pre">journalctl -u ssh --no-pager | grep -E 'Failed|Invalid' | grep -oE '([0-9]+\.){3}[0-9]+' | sort | uniq -c | sort -rn</pre>ได้ IP เรียงตามจำนวนครั้ง</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>เปิดเครื่องช้าเพราะบริการใด</strong><pre class="cmd-pre">systemd-analyze blame --no-pager | head -5</pre>เรียงจากใช้เวลามากที่สุด</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ปรับค่าบริการโดยไม่แก้ไฟล์เดิม</strong><pre class="cmd-pre">systemctl cat ssh</pre>ดูไฟล์ที่มีผลทั้งหมด แก้ด้วย <code class="inline-code">sudo systemctl edit ssh</code> ซึ่งสร้างไฟล์แยกไว้ทับเฉพาะค่าที่ต้องการ</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>Log กินพื้นที่เท่าใด</strong><pre class="cmd-pre">journalctl --disk-usage</pre>ลดด้วย <code class="inline-code">sudo journalctl --vacuum-time=...</code> แต่ต้องตรวจข้อกำหนดการเก็บ Log ในหน่วยที่ 13 ก่อน</td></tr>
                </table>
                </div>
                </details>
                <details class="cmd-cat" id="cmd-net" data-k="ระบบเครือข่าย network ip dns port firewall ping เครือข่าย พอร์ต"><summary><span>🌐 <strong>ระบบเครือข่าย</strong> <small>15 คำสั่ง, ขั้นสูง 13 เรื่อง</small></span></summary>
                <div class="cmd-body">
                <h5 class="cmd-sub">พื้นฐาน</h5>
                <table class="grading-table">
                    <tr><th width="20%">คำสั่ง</th><th>หน้าที่และตัวอย่าง</th></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">ip addr</code></strong> ⭐</td><td>IP ของการ์ด ย่อเป็น <code class="inline-code">ip a</code><div class="cmd-ex"><code class="inline-code">ip -br a</code><span>บรรทัดละการ์ด อ่านง่ายที่สุด</span></div><div class="cmd-ex"><code class="inline-code">ip -4 a show ens33</code><span>เฉพาะ IPv4 ของการ์ดเดียว</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">ip route</code></strong> ⭐</td><td>เส้นทาง ย่อเป็น <code class="inline-code">ip r</code><div class="cmd-ex"><code class="inline-code">ip r</code><span>บรรทัด default คือ Gateway</span></div><div class="cmd-ex"><code class="inline-code">ip route get 1.1.1.1</code><span>ถ้าจะไปที่นี่ ออกการ์ดใด ใช้ IP ใด</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">ip neigh</code></strong></td><td>ตาราง ARP จับคู่ IP กับ MAC<div class="cmd-ex"><code class="inline-code">ip neigh</code><span>FAILED คือไม่มีเครื่องตอบในวง</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">ip link</code></strong></td><td>สถานะการ์ดในชั้นสาย<div class="cmd-ex"><code class="inline-code">ip -s link show ens32</code><span>จำนวนที่รับส่ง errors และ dropped</span></div><div class="cmd-ex"><code class="inline-code">sudo ip link set ens33 up</code><span>เปิดการ์ด</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">ping</code></strong> ⭐</td><td>ถึงกันหรือไม่ และใช้เวลาเท่าใด<div class="cmd-ex"><code class="inline-code">ping -c 4 172.16.3.1</code><span>ส่ง 4 ครั้งแล้วหยุด</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">ss</code></strong> ⭐</td><td>พอร์ตและการเชื่อมต่อ<div class="cmd-ex"><code class="inline-code">sudo ss -tulpn</code><span>โปรแกรมใดรอรับที่พอร์ตใด</span></div><div class="cmd-ex"><code class="inline-code">ss -tn state established</code><span>ใครต่ออยู่ตอนนี้</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">dig</code></strong> ⭐</td><td>ถาม DNS<div class="cmd-ex"><code class="inline-code">dig +short www.vecskill.ovec @192.168.10.10</code><span>ถามเซิร์ฟเวอร์ที่ระบุ</span></div><div class="cmd-ex"><code class="inline-code">dig -x 192.168.10.10 +short @192.168.10.10</code><span>จาก IP เป็นชื่อ</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">resolvectl</code></strong></td><td>เครื่องนี้ใช้ DNS ใด<div class="cmd-ex"><code class="inline-code">resolvectl status --no-pager</code><span>แยกตามการ์ด</span></div><div class="cmd-ex"><code class="inline-code">sudo resolvectl flush-caches</code><span>ล้างคำตอบที่จำไว้</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">curl</code></strong> ⭐</td><td>ขอหน้าเว็บจาก Terminal<div class="cmd-ex"><code class="inline-code">curl -I https://example.com</code><span>เฉพาะ Header</span></div><div class="cmd-ex"><code class="inline-code">curl -fsSL -o page.html https://example.com</code><span>บันทึกไฟล์ และแจ้งผิดพลาดเมื่อได้ 404</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">wget</code></strong></td><td>ดาวน์โหลด<div class="cmd-ex"><code class="inline-code">wget -c https://example.com/index.html</code><span>-c ทำต่อจากที่ค้าง</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">nc</code></strong> ⭐</td><td>พอร์ตเปิดถึงหรือไม่<div class="cmd-ex"><code class="inline-code">nc -zv -w 2 127.0.0.1 22</code><span>succeeded คือเปิด refused คือไม่มีผู้รับ timed out มักเป็น Firewall</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">netplan</code></strong> ⭐</td><td>ตั้งค่า IP แบบถาวร<div class="cmd-ex"><code class="inline-code">sudo netplan get</code><span>ค่าที่รวมแล้ว</span></div><div class="cmd-ex"><code class="inline-code">sudo netplan try</code><span>ทดลอง 120 วินาที ถ้าไม่ยืนยันจะกลับค่าเดิม</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">networkctl</code></strong></td><td>สถานะจาก systemd-networkd<div class="cmd-ex"><code class="inline-code">networkctl status ens33 --no-pager</code><span>ไฟล์ตั้งค่า Driver และ Log ของการ์ด</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">ufw</code></strong> ⭐</td><td>Firewall<div class="cmd-ex"><code class="inline-code">sudo ufw status numbered</code><span>กฎพร้อมลำดับ</span></div><div class="cmd-ex"><code class="inline-code">sudo ufw allow from 192.168.10.0/24 to any port 22 proto tcp</code><span>เปิดเฉพาะวง LAB</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">tracepath</code></strong></td><td>ผ่าน Router ใดบ้าง<div class="cmd-ex"><code class="inline-code">tracepath -n -m 8 1.1.1.1</code><span>ไม่ต้องใช้ sudo บอก MTU ด้วย -m จำกัดจำนวนช่วง</span></div></td></tr>
                </table>
                <h5 class="cmd-sub">⚙️ ขั้นสูง</h5>
                <table class="grading-table">
                    <tr><th>โจทย์และวิธีทำ</th></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>เพิ่ม IP ชั่วคราวเพื่อทดสอบ</strong><pre class="cmd-pre">sudo ip addr add 192.168.10.11/24 dev ens33
ip -4 -br a show ens33
sudo ip addr del 192.168.10.11/24 dev ens33</pre>การ์ดใบเดียวมีหลาย IP ได้ ค่าจาก <code class="inline-code">ip</code> หายเมื่อรีบูต ถ้าต้องการถาวรใช้ Netplan</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>เพิ่มเส้นทางชั่วคราว</strong><pre class="cmd-pre">sudo ip route add 10.99.0.0/24 via 172.16.3.1
ip route get 10.99.0.5
sudo ip route del 10.99.0.0/24</pre>บอกว่าวงนี้ให้ไปทาง Router ตัวใด</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ดึงเฉพาะเลข IP ไปใช้ในสคริปต์</strong><pre class="cmd-pre">ip -j -4 addr show ens33 | jq -r '.[0].addr_info[0].local'</pre><code class="inline-code">-j</code> ให้ผลเป็น JSON แน่นอนกว่าตัดข้อความเอง</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ใครใช้พอร์ตนี้อยู่</strong><pre class="cmd-pre">sudo ss -tlnp 'sport = :22'</pre>ใช้เมื่อบริการแจ้งว่า Address already in use อีกวิธีคือ <code class="inline-code">sudo lsof -i :22 -P -n</code></td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>นับการเชื่อมต่อตามสถานะ</strong><pre class="cmd-pre">ss -tan | awk 'NR&gt;1{print $1}' | sort | uniq -c</pre>SYN-RECV มากผิดปกติอาจถูกโจมตี ส่วน TIME-WAIT เป็นเรื่องปกติ</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>เว็บช้าที่ขั้นใด</strong><pre class="cmd-pre">curl -s -o /dev/null -w 'dns %{time_namelookup} tcp %{time_connect} tls %{time_appconnect} total %{time_total}\n' https://example.com</pre>ค่าเป็นวินาทีสะสมจากจุดเริ่ม ช่วงที่กระโดดมากคือขั้นที่ช้า</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ทดสอบ Virtual Host ก่อนแก้ DNS</strong><pre class="cmd-pre">curl -k --resolve www.vecskill.ovec:443:127.0.0.1 https://www.vecskill.ovec/</pre>บังคับให้ชื่อนี้ชี้ไป IP ที่ต้องการเฉพาะคำสั่งนี้ <code class="inline-code">-k</code> ข้ามการตรวจใบรับรอง ใช้ในแล็บเท่านั้น</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ดูข้อมูลที่วิ่งบนสาย</strong><pre class="cmd-pre">sudo tcpdump -nni any -c 10 'port 53 or icmp'</pre><code class="inline-code">-nn</code> ไม่แปลงชื่อ <code class="inline-code">-c</code> จำนวนที่จับ ถ้าเห็นคำขอเข้าแต่ไม่มีคำตอบออก ให้หาสาเหตุในเครื่องนี้ก่อน</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>เก็บไปเปิดใน Wireshark</strong><pre class="cmd-pre">sudo tcpdump -nni ens33 -c 100 -w lab.pcap 'host 192.168.10.50'</pre>กรองเท่าที่จำเป็น เพราะไฟล์นี้อาจมีข้อมูลของผู้อื่น จับได้เฉพาะเครือข่ายที่ได้รับอนุญาต</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ปัญหา MTU: เว็บเล็กเปิดได้ ไฟล์ใหญ่ค้าง</strong><pre class="cmd-pre">ping -c 1 -M do -s 1472 172.16.3.1</pre>1472 บวก Header 28 เท่ากับ 1500 ถ้า 1472 ไม่ผ่านแต่ค่าน้อยกว่าผ่าน แปลว่าระหว่างทางมี MTU เล็กกว่า เช่น VPN</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ข้อมูลหายที่ช่วงใด</strong><pre class="cmd-pre">mtr -rnc 10 1.1.1.1</pre>ดู Loss% ถ้าหายเฉพาะจุดกลางแต่ปลายทางไม่หายถือว่าปกติ เพราะ Router หลายตัวไม่ตอบหรือจำกัดการตอบ</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ไล่ DNS ตั้งแต่ Root</strong><pre class="cmd-pre">dig +trace example.com</pre>เห็นว่าคำตอบผิดที่ชั้นใด ใช้คู่กับหน่วยที่ 7</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ความเร็วและสายของการ์ด</strong><pre class="cmd-pre">sudo ethtool ens32 | grep -E 'Speed|Duplex|Link'</pre>ได้ 100Mb/s ทั้งที่ควรได้ 1000 ให้ตรวจสายก่อน</td></tr>
                </table>
                <p class="cmd-warn">⚠️ เปลี่ยน IP, เส้นทาง หรือ Firewall ผ่าน SSH อาจตัดตัวเองออกจากเครื่อง ใช้ <code class="inline-code">netplan try</code> เปิด Session สำรองไว้ หรือทำจากหน้าจอ VMware</p>
                </div>
                </details>
                <details class="cmd-cat" id="cmd-remote" data-k="ทำงานระยะไกล ssh scp rsync tmux screen โอนไฟล์"><summary><span>🔑 <strong>ทำงานระยะไกล</strong> <small>5 คำสั่ง, ขั้นสูง 6 เรื่อง</small></span></summary>
                <div class="cmd-body">
                <h5 class="cmd-sub">พื้นฐาน</h5>
                <table class="grading-table">
                    <tr><th width="20%">คำสั่ง</th><th>หน้าที่และตัวอย่าง</th></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">ssh</code></strong> ⭐</td><td>เข้าเครื่องอื่น<div class="cmd-ex"><code class="inline-code">ssh server01 'df -h /'</code><span>สั่งคำสั่งเดียวแล้วออก</span></div><div class="cmd-ex"><code class="inline-code">ssh -v server01</code><span>ดูขั้นตอนเมื่อเข้าไม่ได้</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">scp</code></strong> ⭐</td><td>คัดลอกไฟล์ผ่าน SSH<div class="cmd-ex"><code class="inline-code">scp conf/app.conf server01:</code><span>ส่งไป ลืม : ไม่ได้</span></div><div class="cmd-ex"><code class="inline-code">scp -r server01:/etc/nginx .</code><span>ดึงทั้งโฟลเดอร์</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">rsync</code></strong> ⭐</td><td>ส่งเฉพาะส่วนที่ต่าง<div class="cmd-ex"><code class="inline-code">rsync -avn conf/ backup/conf/</code><span>-n ซ้อมก่อน ยังไม่ทำจริง</span></div><div class="cmd-ex"><code class="inline-code">rsync -avP logs server01:backup/</code><span>-P เห็นความคืบหน้าและทำต่อได้</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">ssh-keygen</code></strong></td><td>สร้างและจัดการกุญแจ<div class="cmd-ex"><code class="inline-code">ssh-keygen -t ed25519 -C 'mana@notebook'</code><span>สร้างคู่กุญแจ</span></div><div class="cmd-ex"><code class="inline-code">ssh-keygen -R server01</code><span>ลบลายนิ้วมือเก่าหลังติดตั้งเครื่องใหม่</span></div></td></tr>
                    <tr class="cmd-row cmd-basic cmd-star"><td><strong><code class="inline-code">tmux</code></strong> ⭐</td><td>งานไม่หยุดแม้ SSH หลุด ดูเรื่องที่ 6<div class="cmd-ex"><code class="inline-code">tmux new -s work</code><span>เปิด Session ชื่อ work</span></div><div class="cmd-ex"><code class="inline-code">tmux attach -t work</code><span>กลับเข้าไป</span></div><div class="cmd-ex"><code class="inline-code">tmux ls</code><span>มี Session ใดบ้าง</span></div></td></tr>
                </table>
                <h5 class="cmd-sub">⚙️ ขั้นสูง</h5>
                <table class="grading-table">
                    <tr><th>โจทย์และวิธีทำ</th></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ทำให้ปลายทางเหมือนต้นทางทุกไฟล์</strong><pre class="cmd-pre">rsync -avn --delete conf/ backup/conf/</pre><code class="inline-code">--delete</code> ลบไฟล์ที่ต้นทางไม่มี ดูผลจาก <code class="inline-code">-n</code> ก่อนเสมอ</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ชุดสำรองรายวันที่ใช้พื้นที่น้อย</strong><pre class="cmd-pre">rsync -a conf/ backup/day1/
rsync -a --link-dest=../day1 conf/ backup/day2/</pre>ไฟล์ที่ไม่เปลี่ยนใช้ข้อมูลร่วมกับชุดก่อนด้วย Hard link แต่ละชุดยังเปิดดูได้ครบ</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>สั่งสคริปต์ในเครื่องเราให้ทำงานที่ปลายทาง</strong><pre class="cmd-pre">ssh server01 'bash -s' &lt; check.sh</pre>ไม่ต้องคัดลอกสคริปต์ไปก่อน</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>เปิดเว็บภายในผ่าน SSH</strong><pre class="cmd-pre">ssh -L 9090:localhost:9090 server01</pre>เปิด https://localhost:9090 บนเครื่องเรา รายละเอียดในหน่วยที่ 5</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>เข้าเครื่องหลังประตู</strong><pre class="cmd-pre">ssh -J sysadmin@172.16.3.10 sysadmin@192.168.10.50</pre>ผ่าน Jump Server ในหน่วยที่ 5</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>เทียบไฟล์กับเครื่องอื่น</strong><pre class="cmd-pre">diff conf/app.conf &lt;(ssh server01 cat cmd-lab/conf/app.conf)</pre>ตรวจว่าค่าตั้งสองเครื่องตรงกัน</td></tr>
                </table>
                <p class="cmd-warn">⚠️ เครื่องหมาย <code class="inline-code">/</code> ท้ายต้นทางของ rsync มีผล <code class="inline-code">conf/</code> คือของข้างใน ส่วน <code class="inline-code">conf</code> คือทั้งโฟลเดอร์</p>
                </div>
                </details>
                <details class="cmd-cat" id="cmd-util" data-k="ช่วยงานประจำ คำนวณ calculator random generate ตัวเลข"><summary><span>🛠️ <strong>ช่วยงานประจำ</strong> <small>4 คำสั่ง, ขั้นสูง 3 เรื่อง</small></span></summary>
                <div class="cmd-body">
                <h5 class="cmd-sub">พื้นฐาน</h5>
                <table class="grading-table">
                    <tr><th width="20%">คำสั่ง</th><th>หน้าที่และตัวอย่าง</th></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">seq</code></strong></td><td>สร้างลำดับตัวเลข<div class="cmd-ex"><code class="inline-code">seq -w 1 10</code><span>01 ถึง 10 เติมศูนย์ให้ครบหลัก</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">bc</code></strong></td><td>คำนวณทศนิยม<div class="cmd-ex"><code class="inline-code">echo 'scale=2; 201455/1024' | bc</code><span>ได้ 196.73</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">sleep</code></strong></td><td>รอ<div class="cmd-ex"><code class="inline-code">sleep 5 &amp;&amp; echo ครบแล้ว</code><span>ใช้ในสคริปต์</span></div></td></tr>
                    <tr class="cmd-row cmd-basic"><td><strong><code class="inline-code">openssl</code></strong></td><td>สุ่มรหัสและตรวจใบรับรอง<div class="cmd-ex"><code class="inline-code">openssl rand -base64 18</code><span>สุ่มรหัสผ่าน</span></div></td></tr>
                </table>
                <h5 class="cmd-sub">⚙️ ขั้นสูง</h5>
                <table class="grading-table">
                    <tr><th>โจทย์และวิธีทำ</th></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ตรวจวันหมดอายุใบรับรองของเว็บ</strong><pre class="cmd-pre">echo | openssl s_client -connect example.com:443 -servername example.com 2&gt;/dev/null | openssl x509 -noout -enddate</pre>ไม่ต้องเปิดเบราว์เซอร์ นำไปตั้งเตือนได้</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>ลองใหม่จนกว่าจะสำเร็จ</strong><pre class="cmd-pre">until nc -z -w 1 127.0.0.1 22; do sleep 2; done; echo พร้อมแล้ว</pre>ใช้รอเครื่องหรือบริการเปิดหลังรีบูต</td></tr>
                    <tr class="cmd-row cmd-adv"><td><strong>วัดเวลาของคำสั่ง</strong><pre class="cmd-pre">time sort logs/access.log &gt; /dev/null</pre>ดูบรรทัด <code class="inline-code">real</code> คือเวลาที่รอจริง</td></tr>
                </table>
                </div>
                </details>
                <p>ตัวอย่างใช้ไฟล์ในโฟลเดอร์ <code class="inline-code">~/cmd-lab</code> ซึ่งจะสร้างในปฏิบัติการขั้นตอนที่ 1 ส่วนเลข PID (<code class="inline-code">1234</code>) ชื่อผู้ใช้ <code class="inline-code">mana</code> และ IP ให้เปลี่ยนตามเครื่องของตนเอง ถ้าขึ้น <code class="inline-code">command not found</code> ให้ติดตั้งก่อน เช่น <code class="inline-code">sudo apt install mtr-tiny sysstat jq acl</code></p>
                <h4 class="topic-title" id="topic-0-3">เรื่องที่ 3: แก้ไฟล์ด้วย nano และ vim</h4>
                <p><strong>nano</strong> เปิดแล้วพิมพ์ได้เลย เหมาะกับการแก้ค่าไม่กี่บรรทัด <strong>vim</strong> ต้องฝึกก่อน แต่แก้งานซ้ำ ๆ ได้เร็วกว่ามาก และโปรแกรมตระกูล vi มีเกือบทุกเครื่อง แม้ในเครื่องที่ไม่มี nano จึงต้องใช้ให้พอ<strong>แก้ บันทึก และออก</strong>เป็น</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="24%">งาน</th><th width="34%">nano</th><th>vim</th></tr>
                    <tr><td>ค้นหา</td><td><code class="inline-code">Ctrl+F</code></td><td><code class="inline-code">/คำ</code> แล้ว <code class="inline-code">n</code> ไปตัวถัดไป</td></tr>
                    <tr><td>แทนที่</td><td><code class="inline-code">Ctrl+\</code></td><td><code class="inline-code">:%s/เดิม/ใหม่/g</code></td></tr>
                    <tr><td>ไปบรรทัดที่ 50</td><td><code class="inline-code">Ctrl+/</code> แล้วพิมพ์ 50</td><td><code class="inline-code">50G</code> หรือ <code class="inline-code">:50</code></td></tr>
                    <tr><td>ตัดทั้งบรรทัด และวาง</td><td><code class="inline-code">Ctrl+K</code> และ <code class="inline-code">Ctrl+U</code></td><td><code class="inline-code">dd</code> และ <code class="inline-code">p</code></td></tr>
                    <tr><td>คัดลอกทั้งบรรทัด</td><td><code class="inline-code">Alt+6</code></td><td><code class="inline-code">yy</code></td></tr>
                    <tr><td>ย้อน และทำซ้ำ</td><td><code class="inline-code">Alt+U</code> และ <code class="inline-code">Alt+E</code></td><td><code class="inline-code">u</code> และ <code class="inline-code">Ctrl+R</code></td></tr>
                    <tr><td>แสดงเลขบรรทัด</td><td>เปิดด้วย <code class="inline-code">nano -l</code></td><td><code class="inline-code">:set nu</code></td></tr>
                    <tr><td>บันทึก</td><td><code class="inline-code">Ctrl+O</code> แล้ว Enter</td><td><code class="inline-code">:w</code></td></tr>
                    <tr><td>ออก</td><td><code class="inline-code">Ctrl+X</code></td><td><code class="inline-code">:q</code> ถ้าไม่ต้องการที่แก้ไว้ใช้ <code class="inline-code">:q!</code></td></tr>
                </table>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/cmd-vim.svg" alt="vim เริ่มที่ NORMAL กด i, a หรือ o เข้า INSERT กด : หรือ / เข้า COMMAND และกด Esc กลับ NORMAL" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 1:</strong> สามโหมดของ vim และปุ่มที่ใช้สลับ
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>ฝึกกับ vim จำลองด้านล่าง ทำได้ทั้งที่โรงเรียนและบนมือถือ ปุ่มที่กดใช้กับ vim จริงได้เหมือนกัน:</p>
                <div id="vim-lab"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="36%">ขั้นสูงใน vim</th><th>ผล</th></tr>
                    <tr><td><code class="inline-code">ciw</code></td><td>เปลี่ยนคำที่เคอร์เซอร์อยู่ แม้อยู่กลางคำ ส่วน <code class="inline-code">ci"</code> เปลี่ยนข้อความในเครื่องหมายคำพูด</td></tr>
                    <tr><td><code class="inline-code">.</code></td><td>ทำการแก้ล่าสุดซ้ำ ใช้คู่กับ <code class="inline-code">n</code>: แก้จุดแรก แล้ว <code class="inline-code">n</code> <code class="inline-code">.</code> <code class="inline-code">n</code> <code class="inline-code">.</code> ตรวจทีละจุดได้</td></tr>
                    <tr><td><code class="inline-code">:g/^#/d</code></td><td>ลบทุกบรรทัดที่ขึ้นต้นด้วย # ส่วน <code class="inline-code">:v/คำ/d</code> ลบบรรทัดที่<strong>ไม่มี</strong>คำนั้น</td></tr>
                    <tr><td><code class="inline-code">0</code> <code class="inline-code">Ctrl+V</code> เลือกลงมา แล้ว <code class="inline-code">I</code> <code class="inline-code">#</code> <code class="inline-code">Esc</code></td><td>ใส่ # หน้าหลายบรรทัดพร้อมกัน</td></tr>
                    <tr><td><code class="inline-code">:%s/old/www/gc</code></td><td>c ถามทุกจุดก่อนแทนที่</td></tr>
                    <tr><td><code class="inline-code">vimdiff a.conf b.conf</code></td><td>เทียบสองไฟล์คู่กันพร้อมสี ออกด้วย <code class="inline-code">:qa</code></td></tr>
                </table>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="36%">ข้อความที่พบบ่อย</th><th>ความหมายและวิธีแก้</th></tr>
                    <tr><td><code class="inline-code">E37: No write since last change</code></td><td>มีการแก้ที่ยังไม่บันทึก ใช้ <code class="inline-code">:wq</code> หรือ <code class="inline-code">:q!</code></td></tr>
                    <tr><td><code class="inline-code">W10: Warning: Changing a readonly file</code></td><td>เปิดไฟล์ระบบโดยไม่ใช้ sudo ออกด้วย <code class="inline-code">:q!</code> แล้วใช้ <code class="inline-code">sudoedit ไฟล์</code></td></tr>
                    <tr><td><code class="inline-code">E325: ATTENTION</code></td><td>มีไฟล์ <code class="inline-code">.swp</code> ค้าง คือเปิดอยู่อีกหน้าต่าง หรือครั้งก่อนหลุด ถ้ามีคำว่า STILL RUNNING ให้กด <code class="inline-code">Q</code> แล้วกลับไปหน้าต่างเดิมหรือสั่ง <code class="inline-code">fg</code> ถ้าไม่มีให้กด <code class="inline-code">R</code> กู้คืน</td></tr>
                    <tr><td>กดปุ่มแล้วไม่มีอะไรเกิดขึ้น</td><td>แป้นพิมพ์เป็นภาษาไทย หรือไม่ได้อยู่ใน NORMAL กด <code class="inline-code">Esc</code> แล้วสลับภาษา</td></tr>
                </table>
                <p>แก้ไฟล์ระบบด้วย <code class="inline-code">sudoedit</code> ดีกว่า <code class="inline-code">sudo vim</code> เพราะ Editor ทำงานด้วยสิทธิ์ของเราเอง มีเพียงการบันทึกที่ใช้สิทธิ์ root</p>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://vimhelp.org/quickref.txt.html" target="_blank" rel="noopener">Vim Quick Reference</a> (ภาษาอังกฤษ)</p>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://www.nano-editor.org/dist/latest/cheatsheet.html" target="_blank" rel="noopener">nano Cheatsheet</a> (ภาษาอังกฤษ)</p>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&p=initial_conf&f=6" target="_blank" rel="noopener">Vim Settings บน Ubuntu 26.04 จาก server-world.info</a> (ภาษาอังกฤษ)</p>
                <h4 class="topic-title" id="topic-0-4">เรื่องที่ 4: Regex, sed และ awk</h4>
                <p><code class="inline-code">grep</code>, <code class="inline-code">sed</code>, <code class="inline-code">awk</code>, <code class="inline-code">less</code> และ vim ใช้ <strong>Regular Expression (Regex)</strong> เหมือนกัน รู้เพียงเท่านี้ก็ใช้ได้กับงานส่วนใหญ่:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="24%">เครื่องหมาย</th><th width="38%">ความหมาย</th><th>ตัวอย่าง</th></tr>
                    <tr><td><code class="inline-code">^</code> และ <code class="inline-code">$</code></td><td>ต้นบรรทัด และท้ายบรรทัด</td><td><code class="inline-code">^#</code> บรรทัดหมายเหตุ  <code class="inline-code">^$</code> บรรทัดว่าง</td></tr>
                    <tr><td><code class="inline-code">.</code></td><td>ตัวอักษรใดก็ได้หนึ่งตัว ถ้าต้องการจุดจริงใช้ <code class="inline-code">\.</code></td><td><code class="inline-code">192\.168\.10\.</code></td></tr>
                    <tr><td><code class="inline-code">*</code></td><td>ตัวหน้ากี่ครั้งก็ได้ รวมศูนย์ครั้ง</td><td><code class="inline-code"> *</code> ช่องว่างกี่ตัวก็ได้</td></tr>
                    <tr><td><code class="inline-code">[ ]</code></td><td>ตัวใดตัวหนึ่งในวงเล็บ</td><td><code class="inline-code">[0-9]</code> ตัวเลข  <code class="inline-code">[^0-9]</code> ไม่ใช่ตัวเลข</td></tr>
                    <tr><td><code class="inline-code">+</code> <code class="inline-code">?</code> <code class="inline-code">|</code> <code class="inline-code">( )</code> <code class="inline-code">{2,4}</code></td><td>หนึ่งครั้งขึ้นไป, มีหรือไม่มี, หรือ, จัดกลุ่ม, จำนวนครั้ง</td><td>ใช้กับ <code class="inline-code">grep -E</code> และ <code class="inline-code">sed -E</code></td></tr>
                </table>
                <p><strong>sed</strong> แก้ข้อความทีละบรรทัดโดยไม่ต้องเปิดไฟล์ จึงใช้ในสคริปต์และแก้หลายเครื่องพร้อมกันได้:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/cmd-sed.svg" alt="คำสั่ง sed ประกอบด้วยตัวเลือก -i.bak ที่อยู่ /^port/ คำสั่ง s ของเดิม 80 ของใหม่ 8080 แฟลก g และชื่อไฟล์" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 2:</strong> ส่วนประกอบของคำสั่ง sed
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="30%">คำสั่ง</th><th>ผล</th></tr>
                    <tr><td><code class="inline-code">s/เดิม/ใหม่/</code></td><td>แทนที่แห่งแรกของแต่ละบรรทัด เติม <code class="inline-code">g</code> เพื่อทำทุกแห่ง เติม <code class="inline-code">I</code> เพื่อไม่สนตัวพิมพ์</td></tr>
                    <tr><td><code class="inline-code">/คำ/d</code></td><td>ลบบรรทัดที่มีคำ</td></tr>
                    <tr><td><code class="inline-code">-n '/คำ/p'</code></td><td>แสดงเฉพาะบรรทัดที่มีคำ</td></tr>
                    <tr><td><code class="inline-code">/คำ/a ข้อความ</code></td><td>เพิ่มบรรทัดใต้ <code class="inline-code">i</code> เพิ่มเหนือ <code class="inline-code">c</code> แทนทั้งบรรทัด</td></tr>
                    <tr><td><code class="inline-code">2,4</code> หรือ <code class="inline-code">/เริ่ม/,/จบ/</code></td><td>ที่อยู่เป็นช่วงบรรทัด</td></tr>
                    <tr><td><code class="inline-code">&amp;</code> และ <code class="inline-code">\1</code></td><td>ข้อความที่ตรงทั้งหมด และกลุ่มที่ 1 เช่น <code class="inline-code">s/80$/&amp;80/</code> ได้ 8080</td></tr>
                </table>
                <div id="sed-lab"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <p><strong>awk</strong> เหมาะกับข้อมูลที่เป็นคอลัมน์ รูปแบบคือ <code class="inline-code">'เงื่อนไข {สิ่งที่ทำ}'</code> โดย <code class="inline-code">$1</code> คือคอลัมน์ที่ 1, <code class="inline-code">$NF</code> คือคอลัมน์สุดท้าย และ <code class="inline-code">NR</code> คือเลขบรรทัด:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="56%">คำสั่ง</th><th>ได้อะไร</th></tr>
                    <tr><td><code class="inline-code">awk '$9 == 404 {print $1, $7}' logs/access.log</code></td><td>ใครเปิดหน้าใดแล้วไม่พบ</td></tr>
                    <tr><td><code class="inline-code">awk '{s += $10} END {print s/1024/1024, "MB"}' logs/access.log</code></td><td>รวมปริมาณข้อมูลที่ส่งออก</td></tr>
                    <tr><td><code class="inline-code">awk -F: '$3 &gt;= 1000 &amp;&amp; $3 &lt; 60000 {print $1}' /etc/passwd</code></td><td>บัญชีของคนจริง ไม่รวมบัญชีของบริการ</td></tr>
                    <tr><td><code class="inline-code">df -h | awk 'NR &gt; 1 &amp;&amp; $5+0 &gt; 80 {print $6, $5}'</code></td><td>จุด mount ที่ใช้เกิน 80%</td></tr>
                </table>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> เลือกเครื่องมือตามงาน: หาบรรทัดใช้ <code class="inline-code">grep</code> เปลี่ยนข้อความใช้ <code class="inline-code">sed</code> ทำงานกับคอลัมน์หรือคำนวณใช้ <code class="inline-code">awk</code></div>
                <h4 class="topic-title" id="topic-0-5">เรื่องที่ 5: Process, Job และสัญญาณ</h4>
                <p><strong>Process</strong> คือโปรแกรมที่กำลังทำงาน มีเลขประจำตัวเรียกว่า <strong>PID</strong> ส่วน <strong>Job</strong> คืองานที่สั่งจาก Shell นี้ อ้างด้วย <code class="inline-code">%1</code>, <code class="inline-code">%2</code> งานหนึ่งย้ายระหว่างหน้าจอกับเบื้องหลังได้:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/cmd-jobs.svg" alt="Ctrl+Z พักงาน bg ทำต่อเบื้องหลัง fg กลับมาหน้าจอ Ctrl+C หยุดงานหน้าจอ และ kill หยุดงานเบื้องหลัง" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 3:</strong> การย้ายงานและการหยุดงาน
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="10%">เลข</th><th width="24%">ชื่อ</th><th width="24%">ส่งด้วย</th><th>ความหมาย</th></tr>
                    <tr><td>2</td><td><code class="inline-code">SIGINT</code></td><td><code class="inline-code">Ctrl+C</code></td><td>ผู้ใช้ขอให้หยุด</td></tr>
                    <tr><td>15</td><td><code class="inline-code">SIGTERM</code></td><td><code class="inline-code">kill PID</code></td><td>ขอให้หยุดตามปกติ โปรแกรมบันทึกงานก่อนได้ <strong>ใช้ก่อนเสมอ</strong></td></tr>
                    <tr><td>9</td><td><code class="inline-code">SIGKILL</code></td><td><code class="inline-code">kill -9 PID</code></td><td>Kernel หยุดทันที โปรแกรมปฏิเสธไม่ได้และไม่ได้เก็บงาน</td></tr>
                    <tr><td>1</td><td><code class="inline-code">SIGHUP</code></td><td><code class="inline-code">kill -HUP PID</code></td><td>ปิด Terminal บริการหลายตัวใช้เป็นสัญญาณให้อ่าน Config ใหม่</td></tr>
                    <tr><td>20, 18</td><td><code class="inline-code">SIGTSTP</code>, <code class="inline-code">SIGCONT</code></td><td><code class="inline-code">Ctrl+Z</code>, <code class="inline-code">bg</code> หรือ <code class="inline-code">fg</code></td><td>พัก และทำต่อ</td></tr>
                </table>
                <p>ช่อง <code class="inline-code">STAT</code> ใน <code class="inline-code">ps</code> บอกสถานะ: <code class="inline-code">R</code> กำลังใช้ CPU, <code class="inline-code">S</code> รองาน ซึ่งปกติ, <code class="inline-code">T</code> ถูกพัก, <code class="inline-code">D</code> รอดิสก์หรือเครือข่าย <code class="inline-code">kill -9</code> ก็ยังไม่ได้ผลจนกว่าจะรอเสร็จ และ <code class="inline-code">Z</code> จบแล้วแต่ตัวแม่ยังไม่รับผล ต้องแก้ที่ตัวแม่</p>
                <div id="signal-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://manpages.ubuntu.com/manpages/resolute/en/man7/signal.7.html" target="_blank" rel="noopener">คู่มือ signal ของ Ubuntu 26.04</a> (ภาษาอังกฤษ)</p>
                <h4 class="topic-title" id="topic-0-6">เรื่องที่ 6: tmux: งานไม่หายแม้ SSH หลุด</h4>
                <p>งานที่สั่งผ่าน SSH ผูกกับการเชื่อมต่อ เมื่อหลุดงานอาจหยุดกลางคัน อันตรายมากระหว่างปรับรุ่นระบบหรือย้ายข้อมูล <strong>tmux</strong> เปิด Session ไว้บนเครื่องแม่ข่าย เราเข้าออกเมื่อใดก็ได้ และแบ่งจอได้ คำสั่งใน tmux เริ่มด้วย <code class="inline-code">Ctrl+B</code> ปล่อยมือ แล้วกดปุ่มถัดไป:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="36%">กดหรือพิมพ์</th><th>ผล</th></tr>
                    <tr><td><code class="inline-code">tmux new -s work</code></td><td>เปิด Session ชื่อ work</td></tr>
                    <tr><td><code class="inline-code">Ctrl+B</code> แล้ว <code class="inline-code">d</code></td><td>ออกมาโดยงานยังทำต่อ (detach)</td></tr>
                    <tr><td><code class="inline-code">tmux attach -t work</code></td><td>กลับเข้าไป แม้เข้าจากเครื่องอื่น</td></tr>
                    <tr><td><code class="inline-code">Ctrl+B</code> แล้ว <code class="inline-code">%</code> หรือ <code class="inline-code">"</code></td><td>แบ่งจอซ้ายขวา หรือบนล่าง</td></tr>
                    <tr><td><code class="inline-code">Ctrl+B</code> แล้วลูกศร</td><td>ย้ายไปช่องข้าง ๆ</td></tr>
                    <tr><td><code class="inline-code">Ctrl+B</code> แล้ว <code class="inline-code">c</code>, <code class="inline-code">n</code></td><td>เปิดหน้าต่างใหม่ และไปหน้าต่างถัดไป</td></tr>
                    <tr><td><code class="inline-code">Ctrl+B</code> แล้ว <code class="inline-code">[</code></td><td>เลื่อนดูข้อความเก่า ออกด้วย <code class="inline-code">q</code></td></tr>
                </table>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://manpages.ubuntu.com/manpages/resolute/en/man1/tmux.1.html" target="_blank" rel="noopener">คู่มือ tmux ของ Ubuntu 26.04</a> (ภาษาอังกฤษ)</p>
                <h4 class="topic-title" id="topic-0-7">เรื่องที่ 7: ไล่ปัญหาเครือข่ายเป็นชั้น</h4>
                <p>เมื่อได้ยินว่า “เน็ตเสีย” หรือ “เข้าเว็บไม่ได้” อย่าเดา ให้ตรวจจากชั้นล่างขึ้นบน หยุดที่ชั้นแรกที่ไม่ผ่านแล้วแก้ที่ชั้นนั้น ชั้นที่อยู่เหนือขึ้นไปจะไม่ผ่านตามอยู่แล้ว:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/cmd-net.svg" alt="หกชั้นจากล่างขึ้นบน การ์ดและ IP, Gateway, ออกนอกวง, ชื่อ, พอร์ต และโปรแกรม พร้อมคำสั่งตรวจและสาเหตุ" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 4:</strong> คำสั่งตรวจและสาเหตุของแต่ละชั้น
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="28%">ข้อความ</th><th width="32%">ความหมาย</th><th>ตรวจต่อ</th></tr>
                    <tr><td><code class="inline-code">Connection refused</code></td><td>ถึงเครื่องแล้ว แต่ไม่มีโปรแกรมรอที่ IP และพอร์ตนั้น</td><td><code class="inline-code">sudo ss -tlnp</code> บริการเปิดหรือไม่ รอที่ 127.0.0.1 อย่างเดียวหรือไม่</td></tr>
                    <tr><td><code class="inline-code">timed out</code></td><td>ไม่มีคำตอบกลับมา</td><td>Firewall ระหว่างทาง IP ผิด หรือเครื่องปิด</td></tr>
                    <tr><td><code class="inline-code">No route to host</code></td><td>ไม่พบเครื่องในวง หรือถูกปฏิเสธระหว่างทาง</td><td><code class="inline-code">ip route get IP</code> และ <code class="inline-code">ip neigh</code></td></tr>
                    <tr><td><code class="inline-code">Temporary failure in name resolution</code></td><td>ถาม DNS ไม่ได้</td><td><code class="inline-code">resolvectl status</code> แล้ว <code class="inline-code">dig @IPของDNS ชื่อ</code></td></tr>
                </table>
                <p><strong>ใช้คำสั่งชุดใหม่:</strong> <code class="inline-code">ifconfig</code>, <code class="inline-code">route</code>, <code class="inline-code">arp</code> และ <code class="inline-code">netstat</code> ไม่มากับ Ubuntu Server 26.04 ใช้ <code class="inline-code">ip a</code>, <code class="inline-code">ip r</code>, <code class="inline-code">ip neigh</code> และ <code class="inline-code">ss</code> แทน ค่าที่ตั้งด้วย <code class="inline-code">ip</code> หายเมื่อรีบูต ส่วนค่าถาวรอยู่ใน Netplan (หน่วยที่ 4)</p>
                <h4 class="topic-title" id="topic-0-8">เรื่องที่ 8: นิสัยที่ป้องกันความเสียหาย</h4>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="24%">นิสัย</th><th>ทำอย่างไร</th></tr>
                    <tr><td>ซ้อมก่อนทำ</td><td><code class="inline-code">rsync -n</code>, <code class="inline-code">find</code> ที่ยังไม่ใส่ <code class="inline-code">-delete</code>, <code class="inline-code">sed</code> ที่ยังไม่ใส่ <code class="inline-code">-i</code>, <code class="inline-code">apt -s</code></td></tr>
                    <tr><td>สำรองก่อนแก้</td><td><code class="inline-code">cp -a ไฟล์{,.bak}</code> และ <code class="inline-code">sed -i.bak</code></td></tr>
                    <tr><td>ตรวจก่อนโหลดใหม่</td><td><code class="inline-code">sudo nginx -t</code>, <code class="inline-code">sudo sshd -t</code>, <code class="inline-code">sudo findmnt --verify</code>, <code class="inline-code">sudo visudo -c</code></td></tr>
                    <tr><td>ดูผลหลังทำ</td><td><code class="inline-code">systemctl status</code>, <code class="inline-code">journalctl -u</code> และลองใช้จากเครื่องลูกข่าย</td></tr>
                    <tr><td>เปิดทางหนีไว้</td><td>เปิด SSH อีกหน้าต่างก่อนแก้ SSH หรือ Firewall และทำ Snapshot</td></tr>
                </table>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="30%">อย่าทำ</th><th>เพราะ</th></tr>
                    <tr><td><code class="inline-code">rm -rf "$DIR"/*</code></td><td>ถ้าตัวแปร DIR ว่าง จะกลายเป็นลบ <code class="inline-code">/*</code> ให้เขียน <code class="inline-code">"${DIR:?}"/*</code> ซึ่งหยุดทันทีเมื่อว่าง</td></tr>
                    <tr><td><code class="inline-code">คำสั่ง file &gt; file</code></td><td>Shell ล้างไฟล์ก่อนอ่าน ไฟล์จะว่างเปล่า เขียนลงชื่ออื่นแล้วค่อย <code class="inline-code">mv</code></td></tr>
                    <tr><td><code class="inline-code">curl ... | sudo bash</code></td><td>รันโค้ดที่ยังไม่ได้อ่านด้วยสิทธิ์ root ให้ดาวน์โหลดแล้วเปิดอ่านก่อน</td></tr>
                    <tr><td><code class="inline-code">kill -9</code> เป็นคำสั่งแรก</td><td>ข้อมูลที่ยังไม่บันทึกสูญหาย</td></tr>
                    <tr><td><code class="inline-code">chmod -R 777</code></td><td>ใครก็แก้ไฟล์ได้ และบางโปรแกรม เช่น SSH จะไม่ยอมใช้กุญแจ</td></tr>
                </table>
                <p>เลือกคำสั่งให้ตรงกับงาน ทบทวนทั้งหน่วยก่อนลงมือปฏิบัติ:</p>
                <div id="pick-command"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน: ใช้คำสั่งกับงานจริง</h3>
                <p>ทำบน <strong>server01</strong> ผ่าน SSH ใช้เวลารวมประมาณ 3 ชั่วโมง แบ่งทำทีละขั้นได้ ต้องมี <code class="inline-code">~/unit2-lab</code> จากหน่วยที่ 2 (ถ้าลบไปแล้วดาวน์โหลด <a href="assets/lab/unit2-lab.tar.gz" download>unit2-lab.tar.gz</a>) ผลลัพธ์ที่แสดงมาจาก Ubuntu Server 26.04 เลข PID และเวลาจะต่างกัน</p>
                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>เตรียมพื้นที่ทดลอง และตั้งชื่อย่อ (15 นาที)</strong>
                        <p>คัดลอกทั้งชุดนี้ไปวางได้ เพราะเป็นการเตรียมไฟล์ <strong>ถ้าทดลองจนไฟล์เปลี่ยนไปแล้ว ลบด้วย <code class="inline-code">rm -r ~/cmd-lab</code> แล้ววางชุดนี้ใหม่ได้เสมอ</strong>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>mkdir -p ~/cmd-lab/{conf,logs,backup,restore}
cd ~/cmd-lab
cp ~/unit2-lab/logs/access.log logs/
cat &gt; conf/app.conf &lt;&lt;'EOF'
# Company web app
server_name = old.vecskill.ovec
port = 80
debug = true
# max_users = 80
mail = admin@old.ovec, root@old.ovec
root_dir = /var/www/old

log_level = info
EOF
touch -d "40 days ago" logs/app-{1..5}.log
touch logs/app-6.log "logs/app 7.log"
head -c 30M /dev/zero &gt; logs/big.log
printf '%s\n' 80 443 22 8080 80 443 &gt; ports.txt
printf '%s\n' 22 80 443 &gt; ports-allow.txt
cat &gt; stubborn.sh &lt;&lt;'EOF'
#!/bin/bash
trap 'echo "ได้รับ SIGTERM แต่ไม่ยอมหยุด"' TERM
while true; do sleep 1; done
EOF
chmod +x stubborn.sh</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo apt install tree plocate ncdu zip
tree ~/cmd-lab</pre>
</div>
                        <p>เพิ่มชื่อย่อที่ใช้บ่อยใน <code class="inline-code">~/.bash_aliases</code> ซึ่ง Ubuntu อ่านให้ทุกครั้งที่เข้าเครื่อง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cat &gt;&gt; ~/.bash_aliases &lt;&lt;'EOF'
alias ports='sudo ss -tulpn'
alias topmem='ps -eo pid,user,%mem,%cpu,cmd --sort=-%mem | head'
alias conf='grep -vE "^[[:space:]]*(#|$)"'
EOF
source ~/.bash_aliases
conf /etc/ssh/sshd_config</pre>
</div>
                        <p>ลองปุ่มลัด: พิมพ์ <code class="inline-code">cat /etc/shadow</code> แล้วตามด้วย <code class="inline-code">sudo !!</code> จากนั้นกด <code class="inline-code">Ctrl+R</code> พิมพ์ <code class="inline-code">shadow</code> เพื่อเรียกคำสั่งเดิมกลับมา</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>ค้นหาและจัดการไฟล์จำนวนมาก (25 นาที)</strong>
                        <p>หา Log ที่เก่ากว่า 30 วัน ดูรายการก่อน แล้วจึงลบ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd ~/cmd-lab
find logs -name 'app*.log' -mtime +30
find logs -name 'app*.log' -mtime +30 -delete
ls logs</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลของ ls</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>access.log
'app 7.log'
app-6.log
big.log</pre>
</div>
                        <p>ชื่อที่มีช่องว่างทำให้ <code class="inline-code">xargs</code> แบบธรรมดาพัง เทียบสองคำสั่งนี้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>find logs -name 'app*.log' | xargs ls -l
find logs -name 'app*.log' -print0 | xargs -0 ls -l</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลของบรรทัดแรก (บางส่วน)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ls: cannot access 'logs/app': No such file or directory
ls: cannot access '7.log': No such file or directory</pre>
</div>
                        <p><code class="inline-code">-print0</code> กับ <code class="inline-code">-0</code> คั่นชื่อด้วยอักขระว่างพิเศษแทนช่องว่าง จึงใช้คู่กันเป็นนิสัย ต่อไปหาไฟล์ใหญ่และไฟล์ที่เพิ่งเปลี่ยน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>find logs -size +10M -exec ls -lh {} +
sudo find /etc -mtime -1 -type f
sudo find /var -xdev -type f -printf '%s %p\n' | sort -rn | head -5 | numfmt --field=1 --to=iec</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">find: missing argument to `-exec'</code></strong>: ลืม <code class="inline-code">+</code> หรือ <code class="inline-code">\;</code> ท้ายคำสั่ง</li>
                                <li><strong>ค้นแล้วได้ไม่ครบ</strong>: ไม่ได้ครอบ <code class="inline-code">'*.log'</code> ด้วยคำพูด Shell จึงขยาย <code class="inline-code">*</code> ก่อนส่งให้ find</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>แก้ Config ด้วย sed และตอบคำถามด้วย awk (30 นาที)</strong>
                        <p>ทำให้ถูกในแบบฝึก sed ด้านบนก่อน แล้วทำกับไฟล์จริง ดูผลต่างด้วย <code class="inline-code">diff</code> ก่อนใส่ <code class="inline-code">-i</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sed '/^port/s/80/8080/' conf/app.conf | diff conf/app.conf -
sed -i.bak -e '/^port/s/80/8080/' -e 's/old/www/g' -e 's/^debug = true/debug = false/' conf/app.conf
diff -u conf/app.conf.bak conf/app.conf</pre>
</div>
                        <p><code class="inline-code">diff</code> ตัวแรกแสดงเพียงบรรทัดเดียวที่จะเปลี่ยน (<code class="inline-code">&lt;</code> เดิม <code class="inline-code">&gt;</code> ใหม่) แปลว่า <code class="inline-code">max_users = 80</code> ไม่ถูกแตะ ถ้าพลาดกู้ด้วย <code class="inline-code">mv conf/app.conf.bak conf/app.conf</code> ต่อไปตอบคำถามจาก Log 2,040 บรรทัด:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>awk '{n[$9]++} END {for (c in n) print c, n[c]}' logs/access.log
awk '$9 == 401 {print $1}' logs/access.log | sort | uniq -c
awk '{s += $10} END {printf "%.1f MB\n", s/1024/1024}' logs/access.log</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้ (ลำดับบรรทัดอาจต่างกัน)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>200 1647
401 240
404 128
500 25
    240 198.51.100.77
19.8 MB</pre>
</div>
                        <p>รหัส 401 ทั้ง 240 ครั้งมาจาก IP เดียวซึ่งเป็น Public IP ลักษณะนี้คือการเดารหัสผ่าน</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">sed: -e expression #1 ... unterminated `s' command</code></strong>: ตัวคั่นไม่ครบ 3 ตัว</li>
                                <li><strong>ใช้ <code class="inline-code">sed -i</code> แล้วไฟล์เสีย</strong>: ไม่ได้ใส่ <code class="inline-code">.bak</code> จึงกู้ไม่ได้ ใส่ทุกครั้งจนกว่าจะชำนาญ</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>ใช้ vim แก้ไฟล์จริง (30 นาที)</strong>
                        <p>ทำภารกิจใน vim จำลองให้ครบ 5 ข้อก่อน แล้วสร้างไฟล์นี้บน server01:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cat &gt; web.conf &lt;&lt;'EOF'
# web server settings
server_name old.vecskill.ovec;
listen 80;
# test only
# remove me
root /var/www/old;
access_log /var/log/nginx/old.log;
EOF
vim web.conf</pre>
</div>
                        <p>ทำตามลำดับใน vim:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="54%">กด</th><th>ผล</th></tr>
                    <tr><td><code class="inline-code">/80</code> Enter แล้ว <code class="inline-code">cw</code> พิมพ์ <code class="inline-code">8080</code> กด Esc</td><td>เปลี่ยนพอร์ต</td></tr>
                    <tr><td><code class="inline-code">:%s/old/www/g</code> Enter</td><td>ขึ้น <code class="inline-code">3 substitutions on 3 lines</code></td></tr>
                    <tr><td><code class="inline-code">/test</code> Enter แล้ว <code class="inline-code">2dd</code></td><td>ลบหมายเหตุสองบรรทัด</td></tr>
                    <tr><td><code class="inline-code">G</code> <code class="inline-code">o</code> พิมพ์ <code class="inline-code">client_max_body_size 10m;</code> กด Esc</td><td>เพิ่มบรรทัดท้ายไฟล์</td></tr>
                    <tr><td><code class="inline-code">yy</code> <code class="inline-code">p</code> แล้ว <code class="inline-code">u</code></td><td>คัดลอก วาง แล้วย้อน</td></tr>
                    <tr><td><code class="inline-code">:wq</code> Enter</td><td>บันทึกและออก</td></tr>
                </table>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลของ cat web.conf</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># web server settings
server_name www.vecskill.ovec;
listen 8080;
root /var/www/www;
access_log /var/log/nginx/www.log;
client_max_body_size 10m;</pre>
</div>
                        <p>ฝึกเหตุที่จะเจอจริง: เปิด <code class="inline-code">vim web.conf</code> แก้ตัวอักษรหนึ่งตัว กด <code class="inline-code">Ctrl+Z</code> แล้วสั่ง <code class="inline-code">vim web.conf</code> อีกครั้ง จะพบ <code class="inline-code">E325: ATTENTION</code> พร้อมคำว่า <code class="inline-code">STILL RUNNING</code> กด <code class="inline-code">Q</code> แล้วสั่ง <code class="inline-code">fg</code> เพื่อกลับไปไฟล์เดิม</p>
                        <p>อยากฝึกต่อ สั่ง <code class="inline-code">vimtutor</code> เป็นบทเรียนในตัว vim ใช้เวลาประมาณ 30 นาที ถ้าต้องการให้โปรแกรมต่าง ๆ เปิดด้วย vim ใช้ <code class="inline-code">sudo update-alternatives --config editor</code></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>หาและหยุด Process ที่มีปัญหา (25 นาที)</strong>
                        <p>สร้างโปรแกรมที่ใช้ CPU เต็ม แล้วหาตัวให้พบเสมือนไม่รู้มาก่อน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>yes &gt; /dev/null &amp;
uptime
ps -eo pid,user,%cpu,etime,cmd --sort=-%cpu | head -4
pgrep -a yes
kill $(pgrep -x yes)
pgrep -a yes</pre>
</div>
                        <p><code class="inline-code">ps</code> บรรทัดแรกอาจเป็นตัว <code class="inline-code">ps</code> เอง ให้ดูช่อง <code class="inline-code">ELAPSED</code> ประกอบ บรรทัดสุดท้ายไม่มีผลคือหยุดแล้ว ต่อไปลองกับโปรแกรมที่ไม่ยอมหยุด:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>nohup ./stubborn.sh &gt; run.log 2&gt;&amp;1 &amp;
pgrep -af stubborn
pkill -f stubborn.sh
sleep 2; cat run.log; pgrep -af stubborn
pkill -9 -f stubborn.sh
pgrep -af stubborn</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">หลัง pkill ครั้งแรก</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ได้รับ SIGTERM แต่ไม่ยอมหยุด
3686 /bin/bash ./stubborn.sh</pre>
</div>
                        <p>สคริปต์รับ SIGTERM ได้จึงเลือกไม่หยุด แต่รับ SIGKILL ไม่ได้ ต่อไปฝึกย้ายงาน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sleep 300        # กด Ctrl+Z
jobs
bg %1
jobs -l
fg %1            # กด Ctrl+C</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">pkill -f</code> โดนโปรแกรมอื่น</strong>: <code class="inline-code">-f</code> เทียบทั้งบรรทัดคำสั่ง คำสั้นเกินไปจะตรงหลายตัว สั่ง <code class="inline-code">pgrep -af</code> ด้วยคำเดียวกันก่อนทุกครั้ง</li>
                                <li><strong><code class="inline-code">Operation not permitted</code></strong>: เป็น Process ของผู้อื่น ตรวจให้แน่ใจก่อนใช้ sudo</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>บีบอัด ตรวจ และกู้คืน (20 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>tar --exclude='*.bak' --exclude=big.log -czf backup/lab.tar.gz conf logs
tar -tzf backup/lab.tar.gz
ls -lh backup
sha256sum backup/lab.tar.gz | tee SHA256SUMS
sha256sum -c SHA256SUMS</pre>
</div>
                        <p>สำรองที่ยังไม่เคยลองกู้ถือว่ายังไม่มี จึงแตกไปโฟลเดอร์อื่นแล้วเทียบ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>tar -xzf backup/lab.tar.gz -C restore conf/app.conf
diff conf/app.conf restore/conf/app.conf &amp;&amp; echo เหมือนกัน
rsync -avn --delete conf/ backup/conf/
rsync -av --delete conf/ backup/conf/</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>ทำงานใน tmux (15 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>tmux new -s work
ping 172.16.3.1</pre>
</div>
                        <p>กด <code class="inline-code">Ctrl+B</code> แล้ว <code class="inline-code">%</code> เพื่อแบ่งจอ สั่ง <code class="inline-code">htop</code> ในช่องใหม่ จากนั้น<strong>ปิดหน้าต่าง Terminal ของ Windows ทั้งบาน</strong> เพื่อจำลอง SSH หลุด แล้วเข้าใหม่:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01 (เข้า SSH ใหม่)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>tmux ls
tmux attach -t work</pre>
</div>
                        <p><code class="inline-code">ping</code> ยังทำงานต่อ ดูเลข <code class="inline-code">icmp_seq</code> จบด้วย <code class="inline-code">Ctrl+C</code> แล้ว <code class="inline-code">exit</code> ทั้งสองช่อง</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong>ไล่ปัญหาเครือข่าย (35 นาที)</strong>
                        <p>ตรวจทีละชั้นตามรูปในเรื่องที่ 7 แล้วจดค่าปกติของเครื่องตนเองไว้เทียบตอนเสีย:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ip -br a
ip route get 1.1.1.1
ping -c 2 172.16.3.1
dig +short example.com
nc -zv -w 3 example.com 443
curl -sI https://example.com | head -1
curl -s -o /dev/null -w 'dns %{time_namelookup} tcp %{time_connect} tls %{time_appconnect} total %{time_total}\n' https://example.com</pre>
</div>
                        <p>สร้างเว็บทดสอบที่มีปัญหา ใช้ Python ที่มากับระบบ <strong>เปิดใน tmux ช่องหนึ่ง แล้วตรวจอีกช่องหนึ่ง</strong>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01 (ช่องที่ 1)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>mkdir -p web &amp;&amp; echo '&lt;h1&gt;ทดสอบ&lt;/h1&gt;' &gt; web/index.html
python3 -m http.server 8099 --bind 127.0.0.1 --directory web</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01 (ช่องที่ 2)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>curl http://127.0.0.1:8099/
nc -zv -w 2 172.16.3.10 8099
sudo ss -tlnp 'sport = :8099'</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>nc: connect to 172.16.3.10 port 8099 (tcp) failed: Connection refused
LISTEN 0  5  127.0.0.1:8099  0.0.0.0:*  users:(("python3",pid=8709,fd=3))</pre>
</div>
                        <p>ได้ <strong>refused</strong> ทั้งที่โปรแกรมทำงาน เพราะรอที่ <code class="inline-code">127.0.0.1</code> เท่านั้น กด Ctrl+C แล้วเปิดใหม่โดยไม่ใส่ <code class="inline-code">--bind</code> จะรอที่ <code class="inline-code">0.0.0.0</code> จากนั้นลองจาก Windows:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>curl.exe -m 6 http://172.16.3.10:8099/</pre>
</div>
                        <p>คราวนี้<strong>หมดเวลา</strong> ดูว่าข้อมูลมาถึงเครื่องหรือไม่ เปิดคำสั่งแรกทิ้งไว้ แล้วสั่งจาก Windows อีกครั้ง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01 (ช่องที่ 2)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo tcpdump -nni ens32 -c 3 'tcp port 8099'
sudo journalctl -k --since '2 min ago' | grep 'UFW BLOCK' | grep 8099</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลของ tcpdump (ย่อ)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>14:23:41 IP 172.16.3.2.26578 &gt; 172.16.3.10.8099: Flags [S], length 0
14:23:42 IP 172.16.3.2.26578 &gt; 172.16.3.10.8099: Flags [S], length 0
14:23:44 IP 172.16.3.2.26578 &gt; 172.16.3.10.8099: Flags [S], length 0</pre>
</div>
                        <p><code class="inline-code">[S]</code> คือคำขอเริ่มเชื่อมต่อ มาถึง 3 ครั้งแต่ไม่มีคำตอบ <code class="inline-code">[S.]</code> กลับไป และ Log ยืนยันว่า UFW ทิ้ง เปิดเฉพาะวงที่จำเป็น ลองใหม่ แล้วลบกฎทิ้ง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01 (ช่องที่ 2)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo ufw allow from 172.16.3.0/24 to any port 8099 proto tcp
# ลองจาก Windows อีกครั้ง ต้องเห็นหน้าเว็บ แล้วลบกฎ
sudo ufw delete allow from 172.16.3.0/24 to any port 8099 proto tcp</pre>
</div>
                        <p>รวมการตรวจเป็นสคริปต์ที่หยุดตรงชั้นแรกที่เสีย:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">netcheck.sh</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>#!/bin/bash
# ตรวจเครือข่ายทีละชั้น หยุดที่ชั้นแรกที่ไม่ผ่าน : ./netcheck.sh ชื่อเว็บ พอร์ต
name=${1:-example.com}; port=${2:-443}
gw=$(ip -j route show default | jq -r '.[0].gateway')
check() {
    local label=$1; shift
    if "$@" &gt;/dev/null 2&gt;&amp;1; then echo "ผ่าน     $label"
    else echo "ไม่ผ่าน  $label"; exit 1; fi
}
has_ip() { ip -4 -br addr show up scope global | grep -q .; }
check "1 การ์ดมี IP"       has_ip
check "2 ถึง Gateway $gw"  ping -c 1 -W 2 "$gw"
check "3 ออกอินเทอร์เน็ต"  ping -c 1 -W 2 1.1.1.1
check "4 แปลงชื่อ $name"   getent ahostsv4 "$name"
check "5 พอร์ต $port เปิด" nc -z -w 3 "$name" "$port"
echo "ครบทุกชั้น ปัญหาน่าจะอยู่ที่ตัวโปรแกรม"</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>chmod +x netcheck.sh
./netcheck.sh example.com 443
./netcheck.sh nothere.vecskill.ovec</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลของคำสั่งสุดท้าย</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ผ่าน     1 การ์ดมี IP
ผ่าน     2 ถึง Gateway 172.16.3.1
ผ่าน     3 ออกอินเทอร์เน็ต
ไม่ผ่าน  4 แปลงชื่อ nothere.vecskill.ovec</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>สคริปต์บอกไม่ผ่านชั้นที่ 2 หรือ 3 แต่ใช้เน็ตได้</strong>: บางเครือข่ายไม่ตอบ ping ให้ตรวจชั้นถัดไปด้วยตนเอง</li>
                                <li><strong><code class="inline-code">Permission denied</code> เมื่อสั่ง tcpdump</strong>: ต้องใช้ sudo เพราะเห็นข้อมูลของทุกโปรแกรมในเครื่อง</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 9</div>
                    <div class="step-detail">
                        <strong>ภารกิจท้ายหน่วย (20 นาที)</strong>
                        <p>วางชุดเตรียมไฟล์ในขั้นตอนที่ 1 ใหม่ แล้วทำโดยใช้<strong>คำสั่งเดียวต่อข้อ</strong> เขียนของตนเองก่อนเปิดดูแนวคำตอบ คำตอบมีได้หลายแบบ ดูที่ผลลัพธ์:</p>
                        <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:10px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">1. IP ใดได้รับ 404 มากที่สุด 3 อันดับ</summary>
                            <p><code class="inline-code">awk '$9 == 404 {print $1}' logs/access.log | sort | uniq -c | sort -rn | head -3</code></p>
                        </details>
                        <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:10px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">2. เปลี่ยน log_level เป็น warn โดยเก็บของเดิมเป็น .bak</summary>
                            <p><code class="inline-code">sed -i.bak 's/^log_level = .*/log_level = warn/' conf/app.conf</code></p>
                        </details>
                        <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:10px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">3. เลขพอร์ตที่ไม่ซ้ำจาก ports.txt เรียงจากน้อยไปมาก ในบรรทัดเดียวคั่นด้วย ,</summary>
                            <p><code class="inline-code">sort -nu ports.txt | paste -sd,</code> ได้ <code class="inline-code">22,80,443,8080</code></p>
                        </details>
                        <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:10px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">4. รวม Log ที่เก่ากว่า 30 วันเป็น backup/old.tar.gz</summary>
                            <p><code class="inline-code">find logs -name 'app*.log' -mtime +30 -print0 | tar --null -T - -czf backup/old.tar.gz</code> ตัวเลือก <code class="inline-code">-T -</code> อ่านรายชื่อไฟล์จาก Pipe</p>
                        </details>
                        <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:10px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">5. พอร์ต TCP ที่เครื่องเปิดรับทุก IP (0.0.0.0) มีอะไรบ้าง</summary>
                            <p><code class="inline-code">sudo ss -tlnp | grep '0\.0\.0\.0:[0-9]'</code> แล้วตอบให้ได้ว่าแต่ละตัวจำเป็นหรือไม่</p>
                        </details>
                        <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:10px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">6. หยุด Process ทุกตัวของเราที่ชื่อ sleep โดยดูรายชื่อก่อน</summary>
                            <p><code class="inline-code">pgrep -a -u "$USER" -x sleep</code> แล้วจึง <code class="inline-code">pkill -u "$USER" -x sleep</code></p>
                        </details>
                        <p>เสร็จแล้วลบพื้นที่ทดลอง: ตรวจด้วย <code class="inline-code">ls ~/cmd-lab</code> แล้ว <code class="inline-code">rm -r ~/cmd-lab</code></p>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ต่างกันอย่างไรระหว่าง sed 's/a/b/' file กับ sed -i 's/a/b/' file</summary><p style="margin:8px 0 0;">แบบแรกแสดงผลบนจอ ไฟล์ไม่เปลี่ยน แบบที่สองเขียนทับไฟล์ จึงควรใช้ -i.bak เพื่อเก็บของเดิม</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">อยู่ใน vim แล้วพิมพ์ :wq กลายเป็นข้อความในไฟล์ เพราะอะไร</summary><p style="margin:8px 0 0;">ยังอยู่ในโหมด INSERT กด Esc ก่อน ลบข้อความนั้น แล้วพิมพ์ :wq ใหม่</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมไม่ใช้ kill -9 ตั้งแต่แรก</summary><p style="margin:8px 0 0;">โปรแกรมไม่ได้บันทึกข้อมูล ปิดไฟล์ หรือลบไฟล์ล็อก อาจเสียหายและเปิดใหม่ไม่ได้</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">nc ขึ้น refused กับ timed out ต่างกันอย่างไร</summary><p style="margin:8px 0 0;">refused คือถึงเครื่องแล้วแต่ไม่มีโปรแกรมรอที่พอร์ตนั้น ส่วน timed out คือไม่มีคำตอบ มักเป็น Firewall หรือไปไม่ถึงเครื่อง</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">find ... | xargs rm อันตรายตรงไหน</summary><p style="margin:8px 0 0;">ชื่อไฟล์ที่มีช่องว่างถูกแยกเป็นหลายชื่อ อาจลบผิดไฟล์ ใช้ -print0 กับ xargs -0 หรือ find -delete</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ตั้ง IP ด้วย ip addr add แล้วรีบูต ค่าหายไป ต้องทำอย่างไร</summary><p style="margin:8px 0 0;">คำสั่ง ip เปลี่ยนเฉพาะขณะทำงาน ค่าถาวรเขียนใน /etc/netplan แล้วใช้ sudo netplan try</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">rsync -a --delete conf backup/ กับ conf/ backup/ ต่างกันอย่างไร</summary><p style="margin:8px 0 0;">ไม่มี / จะได้ backup/conf ส่วนมี / จะนำของข้างในไปไว้ใน backup โดยตรง และ --delete จะลบของอื่นใน backup ที่ไม่มีใน conf ด้วย</p></details>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="assets/js/practice-kit.js?v=<?php echo filemtime(__DIR__ . "/assets/js/practice-kit.js"); ?>"></script>
    <script src="assets/js/command-practice.js?v=<?php echo filemtime(__DIR__ . "/assets/js/command-practice.js"); ?>"></script>
</body>

</html>
