<?php
$base_dir = "../"; // ถอยกลับ 1 ชั้นเพื่อไปหาโฟลเดอร์หลัก
$active_nav = "frontend"; // เปิดสถานะเมนูที่วิชา Front-End
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน้าหลักวิชา: การพัฒนาซอฟต์แวร์ด้วยเทคโนโลยี Front-End</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <?php include '../components/navbar.php'; ?>

    <div class="page-header" style="background-color: var(--secondary); color: var(--white); padding: 40px 0;">
        <div class="container">
            <span class="course-code">🎨 รหัสวิชา: 31901-2004 | หลักสูตร ปวส. 2567</span>
            <h2>การพัฒนาซอฟต์แวร์ด้วยเทคโนโลยี Front-End</h2>
            <p>(Software Development with Front-End Technology) | โครงสร้าง 1–4–3 (3 หน่วยกิต) | ปฏิบัติจริงด้วย <strong>Next.js</strong> ตั้งแต่หน่วยแรก</p>

            <button id="openSpecsBtn" class="btn-course-specs" style="margin-top: 15px;">📄 ดูข้อมูลโครงสร้างหลักสูตรและแผนฐานสมรรถนะ</button>
        </div>
    </div>

    <div class="container">
        <div class="course-stats-grid">
            <div class="stat-card">
                <h3>9</h3>
                <p>หน่วยการเรียนรู้</p>
            </div>
            <div class="stat-card">
                <h3>15+1</h3>
                <p>สัปดาห์เรียน + สอบ</p>
            </div>
            <div class="stat-card">
                <h3>75</h3>
                <p>ชั่วโมงเรียนรวม (ป) 60 (ท) 15</p>
            </div>
            <div class="stat-card">
                <h3>3</h3>
                <p>หน่วยกิต (1-4-3)</p>
            </div>
        </div>

        <div class="main-content-layout" style="margin-bottom: 40px;">

            <div class="units-column">
                <h3 class="section-title">📂 รายชื่อหน่วยการเรียนรู้ (สัปดาห์ที่ 1 - 15)</h3>
                <div class="units-area">

                    <div class="unit-card">
                        <span class="unit-badge">สัปดาห์ที่ 1</span>
                        <h4>หน่วยที่ 1: สถาปัตยกรรม Front-End ยุคใหม่ด้วย Next.js และ Git</h4>
                        <p><strong>สมรรถนะ:</strong> สร้างโปรเจกต์ Next.js บน Docker และใช้ Git ได้</p>
                        <div class="unit-topics">
                            <span class="content-tag tag-theory">ทฤษฎี</span> <span>ประวัติและจุดเด่นของ React, Next.js และ Git, เทคโนโลยี Front-End ที่เกี่ยวข้อง</span><br>
                            <span class="content-tag tag-practice">ปฏิบัติ</span> <span>รัน Next.js ใน Docker, Commit, Branch, Merge และแก้ Conflict</span>
                        </div>
                        <div class="unit-output"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong>เว็บ Next.js ส่วนตัวพร้อมประวัติ Git</strong></div>
                        <div class="unit-enter">
                            <a href="unit1.php" class="btn-study">เข้าสู่เนื้อหาหน่วยที่ 1 ➔</a>
                        </div>
                    </div>

                    <div class="unit-card">
                        <span class="unit-badge">สัปดาห์ที่ 2</span>
                        <h4>หน่วยที่ 2: ออกแบบและตกแต่งเว็บด้วย HTML5, CSS3 และ UI Framework</h4>
                        <p><strong>สมรรถนะ:</strong> สร้างหน้าเว็บที่เหมาะกับทั้งมือถือและคอมพิวเตอร์ได้</p>
                        <div class="unit-topics">
                            <span class="content-tag tag-theory">ทฤษฎี</span> <span>Semantic HTML5, Global CSS, CSS Modules, Tailwind CSS, Mobile-First</span><br>
                            <span class="content-tag tag-practice">ปฏิบัติ</span> <span>สร้าง Navbar (Dropdown และ Sidebar) และ Hero Section</span>
                        </div>
                        <div class="unit-output"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong>เว็บ Portfolio ส่วนตัวแบบ Responsive</strong></div>
                        <div class="unit-enter">
                            <a href="unit2.php" class="btn-study">เข้าสู่เนื้อหาหน่วยที่ 2 ➔</a>
                        </div>
                    </div>

                    <div class="unit-card">
                        <span class="unit-badge">สัปดาห์ที่ 3</span>
                        <h4>หน่วยที่ 3: เว็บเชิงโต้ตอบด้วย Modern JavaScript (ES6+)</h4>
                        <p><strong>สมรรถนะ:</strong> แปลงและแสดงข้อมูลแบบโต้ตอบด้วย JavaScript ได้</p>
                        <div class="unit-topics">
                            <span class="content-tag tag-theory">ทฤษฎี</span> <span>Arrow Function, Destructuring, Array Methods, Modules, DOM/Event, async/await</span><br>
                            <span class="content-tag tag-practice">ปฏิบัติ</span> <span>รันโค้ดในหน้าเรียน และสร้างระบบคะแนนนักศึกษาเชิงโต้ตอบ</span>
                        </div>
                        <div class="unit-output"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong>ระบบคะแนนที่กรองและสรุปผลได้</strong></div>
                        <div class="unit-enter">
                            <a href="unit3.php" class="btn-study">เข้าสู่เนื้อหาหน่วยที่ 3 ➔</a>
                        </div>
                    </div>

                    <div class="unit-card">
                        <span class="unit-badge">สัปดาห์ที่ 4</span>
                        <h4>หน่วยที่ 4: การพัฒนาโปรแกรมแบบพิมพ์ปลอดภัยด้วย TypeScript</h4>
                        <p><strong>สมรรถนะ:</strong> กำหนดชนิดข้อมูลและแก้ Type Error ได้</p>
                        <div class="unit-topics">
                            <span class="content-tag tag-theory">ทฤษฎี</span> <span>Types, Interface, Union, Generics, Utility Types, เทียบ tsc/tsx/ts-node/node</span><br>
                            <span class="content-tag tag-practice">ปฏิบัติ</span> <span>แปลงโปรเจกต์เป็น TypeScript และสร้างหน้าความก้าวหน้าการเรียน</span>
                        </div>
                        <div class="unit-output"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong>หน้าความก้าวหน้าการเรียนของตนเอง</strong></div>
                        <div class="unit-enter">
                            <a href="unit4.php" class="btn-study">เข้าสู่เนื้อหาหน่วยที่ 4 ➔</a>
                        </div>
                    </div>

                    <div class="unit-card">
                        <span class="unit-badge">สัปดาห์ที่ 5–6</span>
                        <h4>หน่วยที่ 5: สถาปัตยกรรมคอมโพเนนต์และการจัดการสถานะด้วย React</h4>
                        <p><strong>สมรรถนะ:</strong> แยกคอมโพเนนต์และจัดการ State ได้</p>
                        <div class="unit-topics">
                            <span class="content-tag tag-theory">ทฤษฎี</span> <span>Props, useState, useReducer, useEffect, Context, Custom Hook</span><br>
                            <span class="content-tag tag-practice">ปฏิบัติ</span> <span>แยกระบบคะแนนเป็นคอมโพเนนต์ และแยก Server/Client Component</span>
                        </div>
                        <div class="unit-output"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong>คอมโพเนนต์และความสามารถใหม่ของระบบคะแนน</strong></div>
                        <div class="unit-enter">
                            <a href="unit5.php" class="btn-study">เข้าสู่เนื้อหาหน่วยที่ 5 ➔</a>
                        </div>
                    </div>

                    <div class="unit-card">
                        <span class="unit-badge">สัปดาห์ที่ 7–8</span>
                        <h4>หน่วยที่ 6: เชื่อมต่อ RESTful API, การยืนยันตัวตน และฐานข้อมูล</h4>
                        <p><strong>สมรรถนะ:</strong> เชื่อมหน้าเว็บกับ API พร้อมระบบเข้าสู่ระบบได้</p>
                        <div class="unit-topics">
                            <span class="content-tag tag-theory">ทฤษฎี</span> <span>HTTP/REST, fetch, CORS, Environment Variable, JWT (401 กับ 403), AuthContext, Suspense</span><br>
                            <span class="content-tag tag-practice">ปฏิบัติ</span> <span>สร้าง Score API (Express และ PostgreSQL) แล้วเชื่อมหน้า /students พร้อม Login</span>
                        </div>
                        <div class="unit-output"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong>หน้าสมัครสมาชิก แก้ไขคะแนน และโปรไฟล์</strong></div>
                        <div class="unit-enter">
                            <a href="unit6.php" class="btn-study">เข้าสู่เนื้อหาหน่วยที่ 6 ➔</a>
                        </div>
                    </div>

                    <div class="unit-card">
                        <span class="unit-badge">สัปดาห์ที่ 9</span>
                        <h4>การวัดและประเมินผลกลางภาคเรียน</h4>
                        <p>ทดสอบความรู้และปฏิบัติ หน่วยที่ 1–6 (ทฤษฎี 1 ชม. ปฏิบัติ 4 ชม.)</p>
                    </div>

                    <div class="unit-card">
                        <span class="unit-badge">สัปดาห์ที่ 10–11</span>
                        <h4>หน่วยที่ 7: เว็บแอปพลิเคชันแบบฟูลสแตกด้วย Next.js</h4>
                        <p><strong>สมรรถนะ:</strong> พัฒนาหน้าเว็บและส่วนเซิร์ฟเวอร์ใน Next.js ได้</p>
                        <div class="unit-topics">
                            <span class="content-tag tag-theory">ทฤษฎี</span> <span>CSR/SSR/SSG/ISR, Partial Prerendering, Dynamic Routing, Route Handlers, Cache</span><br>
                            <span class="content-tag tag-practice">ปฏิบัติ</span> <span>Server Actions, Cookie Session แบบ httpOnly, หน้ารายละเอียดและแก้ไขคะแนน</span>
                        </div>
                        <div class="unit-output"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong>หน้าเพิ่มและลบนักศึกษา และ API สถิติ</strong></div>
                        <div class="unit-enter">
                            <a href="unit7.php" class="btn-study">เข้าสู่เนื้อหาหน่วยที่ 7 ➔</a>
                        </div>
                    </div>

                    <div class="unit-card">
                        <span class="unit-badge">สัปดาห์ที่ 12–13</span>
                        <h4>หน่วยที่ 8: ทดสอบระบบ แก้จุดบกพร่อง วัดประสิทธิภาพ และตรวจความปลอดภัย</h4>
                        <p><strong>สมรรถนะ:</strong> ทดสอบ วัดผล และแก้ช่องโหว่ของเว็บได้</p>
                        <div class="unit-topics">
                            <span class="content-tag tag-theory">ทฤษฎี</span> <span>Unit/Component Test, Core Web Vitals, Security Headers, CSP</span><br>
                            <span class="content-tag tag-practice">ปฏิบัติ</span> <span>Vitest, Testing Library, Lighthouse, OWASP ZAP, Trivy, SonarQube</span>
                        </div>
                        <div class="unit-output"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong>ชุดทดสอบและรายงานคุณภาพกับความปลอดภัย</strong></div>
                        <div class="unit-enter">
                            <a href="unit8.php" class="btn-study">เข้าสู่เนื้อหาหน่วยที่ 8 ➔</a>
                        </div>
                    </div>

                    <div class="unit-card">
                        <span class="unit-badge">สัปดาห์ที่ 14–15</span>
                        <h4>หน่วยที่ 9: จัดทำเอกสารคู่มือ ส่งมอบงาน และประยุกต์ใช้ในงานอาชีพ</h4>
                        <p><strong>สมรรถนะ:</strong> จัดทำเอกสารและส่งมอบระบบที่ติดตั้งได้จริง</p>
                        <div class="unit-topics">
                            <span class="content-tag tag-theory">ทฤษฎี</span> <span>README, คู่มือผู้ใช้, CHANGELOG, ค่าตั้งค่าและความลับ, Semantic Versioning</span><br>
                            <span class="content-tag tag-practice">ปฏิบัติ</span> <span>Docker Multi-stage, Compose พร้อม Health Check, GitHub Actions, นำเสนอโครงงาน</span>
                        </div>
                        <div class="unit-output"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong>โครงงานฟูลสแตกเวอร์ชัน 1.1.0</strong></div>
                        <div class="unit-enter">
                            <a href="unit9.php" class="btn-study">เข้าสู่เนื้อหาหน่วยที่ 9 ➔</a>
                        </div>
                    </div>

                </div>
            </div>

            <div class="sidebar-column">
                <div class="course-sidebar">

                    <div class="right-sidebar-box pre-requisite">
                        <h3>💡 ความรู้เบื้องต้นก่อนเริ่มเรียน</h3>
                        <ul>
                            <li>📌 มีความเข้าใจพื้นฐานเกี่ยวกับ HTML และการจัดหน้าเว็บไซต์เบื้องต้น</li>
                            <li>📌 เข้าใจไวยากรณ์พื้นฐานของภาษา JavaScript (Variables, Function, Array)</li>
                            <li>📌 สามารถติดตั้งและใช้งานโปรแกรม VS Code และ Terminal ขั้นต้นได้</li>
                            <li>📌 แนะนำให้เรียนควบคู่กับวิชา <a href="<?php echo $base_dir; ?>backend/index.php">Back-End (31901-2005)</a> เพื่อนำ Express Server มาต่อกับหน่วยที่ 6-7</li>
                        </ul>
                    </div>
                    <div class="right-sidebar-box">
                        <h3 class="section-title">📊 เกณฑ์การประเมินผลรายวิชา</h3>
                        <p style="font-size:0.9rem; color:#475569; margin-bottom:15px;">การวัดผลสัมฤทธิ์ทางการเรียนวิชาการพัฒนาซอฟต์แวร์ด้วยเทคโนโลยี Front-End แบ่งสัดส่วนคะแนนออกเป็น 4 ส่วนหลักดังนี้:</p>

                        <table class="grading-table" style="width:100%; border-collapse:collapse; font-size:0.9rem;">
                            <tr style="background:#f8fafc; border-bottom:2px solid #e2e8f0;">
                                <th style="padding:10px; text-align:left; color:#0f172a;">ส่วนการประเมิน</th>
                                <th style="padding:10px; text-align:right; color:#0f172a;">สัดส่วน</th>
                            </tr>
                            <tr style="border-bottom:1px solid #f1f5f9;">
                                <td style="padding:10px; color:#475569;">📝 1. คุณธรรม จริยธรรม (จิตพิสัย)</td>
                                <td style="padding:10px; text-align:right; font-weight:bold; color:#2563eb;">20%</td>
                            </tr>
                            <tr style="border-bottom:1px solid #f1f5f9;">
                                <td style="padding:10px; color:#475569;">✍️ 2. ใบงานปฏิบัติการรายหน่วย</td>
                                <td style="padding:10px; text-align:right; font-weight:bold; color:#2563eb;">40%</td>
                            </tr>
                            <tr style="border-bottom:1px solid #f1f5f9;">
                                <td style="padding:10px; color:#475569;">🔥 3. โครงงานฟูลสแตก/ชิ้นงาน</td>
                                <td style="padding:10px; text-align:right; font-weight:bold; color:#2563eb;">20%</td>
                            </tr>
                            <tr style="border-bottom:1px solid #f1f5f9;">
                                <td style="padding:10px; color:#475569;">🚀 4. สอบวัดผลสัมฤทธิ์ปลายภาค</td>
                                <td style="padding:10px; text-align:right; font-weight:bold; color:#2563eb;">20%</td>
                            </tr>
                            <tr style="background:#f1f5f9;">
                                <td style="padding:10px; font-weight:bold; color:#0f172a;">คะแนนรวมทั้งสิ้น</td>
                                <td style="padding:10px; text-align:right; font-weight:bold; color:#0f172a;">100%</td>
                            </tr>
                        </table>

                        <div style="margin-top:20px; background:#fef3c7; border-left:4px solid #d97706; padding:12px; border-radius:4px; font-size:0.85rem; color:#78350f;">
                            📝 <strong>สัปดาห์ที่ 16 (สอบปลายภาค):</strong> ประเมินสรุปผลรวม (Summative Assessment) ทดสอบทักษะการสร้างและเชื่อมต่อฟีเจอร์ฟูลสแตกด้วย Next.js ภาคปฏิบัติจริง
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <!--  Modal shwo Course -->
        <div id="specsModal" class="custom-modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h4>📄 เอกสารข้อกำหนดหลักสูตรฐานสมรรถนะรายวิชา</h4>
                    <span class="close-modal-btn">&times;</span>
                </div>
                <div class="modal-body">
                    <table class="info-meta-table">
                        <tr>
                            <td><strong>รายวิชา:</strong></td>
                            <td>การพัฒนาซอฟต์แวร์ด้วยเทคโนโลยี Front-End <br> (Software Development with Front-End Technology)</td>
                        </tr>
                        <tr>
                            <td><strong>รหัสวิชา:</strong></td>
                            <td>31901-2004 (โครงสร้างเวลาเรียน 1 - 4 - 3)</td>
                        </tr>
                        <tr>
                            <td><strong>กลุ่มสมรรถนะ:</strong></td>
                            <td>วิชาชีพเฉพาะ (กลุ่มสมรรถนะวิชาชีพพื้นฐาน) | <strong>หมวดวิชา:</strong> วิชาชีพ</td>
                        </tr>
                        <tr>
                            <td><strong>สาขาวิชา:</strong></td>
                            <td>เทคโนโลยีสารสนเทศ | <strong>กลุ่มอาชีพ:</strong> ซอฟต์แวร์และการประยุกต์</td>
                        </tr>
                        <tr>
                            <td><strong>ประเภทวิชา:</strong></td>
                            <td>อุตสาหกรรมดิจิทัลและเทคโนโลยีสารสนเทศ</td>
                        </tr>
                        <tr>
                            <td><strong>หลักสูตร:</strong></td>
                            <td>ประกาศนียบัตรวิชาชีพชั้นสูง (ปวส.) พุทธศักราช 2567</td>
                        </tr>
                        <tr>
                            <td><strong>ผู้สอนวิเคราะห์:</strong></td>
                            <td>นายพรชัย ตุ่นแก้ว วิทยฐานะ ชำนาญการ ประจำแผนกวิชา เทคโนโลยีสารสนเทศ</td>
                        </tr>
                        <tr>
                            <td><strong>กลุ่มเป้าหมาย:</strong></td>
                            <td>ผู้เรียนชั้น ปวส. 1 แผนกวิชา เทคโนโลยีสารสนเทศ (ภาคเรียนที่ 2 ปีการศึกษา 2569)</td>
                        </tr>
                        <tr>
                            <td><strong>สถานศึกษา:</strong></td>
                            <td>วิทยาลัยพณิชยการบางนา สถาบันการอาชีวศึกษากรุงเทพมหานคร สำนักงานคณะกรรมการการอาชีวศึกษา กระทรวงศึกษาธิการ</td>
                        </tr>
                        <tr>
                            <td><strong>อ้างอิงมาตรฐานวิชาชีพ:</strong></td>
                            <td>มาตรฐานอาชีพ สถาบันคุณวุฒิวิชาชีพ (องค์การมหาชน) สาขาวิชาชีพเทคโนโลยีสารสนเทศและการสื่อสาร สาขาซอฟต์แวร์และการประยุกต์ อาชีพนักพัฒนาส่วนต่อประสานกับผู้ใช้ (Front-End Developer) ชั้น 4</td>
                        </tr>
                    </table>

                    <div class="spec-section-box">
                        <h5>🎯 ฐานสมรรถนะประจำรายวิชา (Competency Base)</h5>
                        <p>พัฒนาซอฟต์แวร์ด้วยเทคโนโลยี Front-End เพื่อออกแบบส่วนติดต่อผู้ใช้ตามหลักการ ด้วยความละเอียด รอบคอบ รับผิดชอบ การสื่อสารและการทำงานเป็นทีม โดยใช้การวิจัยเป็นฐานแบบมีส่วนร่วม</p>
                    </div>

                    <div class="spec-section-box">
                        <h5>🎯 ผลลัพธ์การเรียนรู้ระดับรายวิชา (Course Learning Outcomes)</h5>
                        <p>พัฒนาซอฟต์แวร์ด้วยเทคโนโลยี Front-End เพื่อออกแบบส่วนติดต่อผู้ใช้ตามหลักการ ด้วยความละเอียด รอบคอบ รับผิดชอบ การสื่อสารและการทำงานเป็นทีม</p>
                    </div>

                    <div class="spec-section-box">
                        <h5>🎯 จุดประสงค์รายวิชา (Course Objectives)</h5>
                        <div><strong>เพื่อให้:</strong> </div>
                        <ol>
                            <li>เข้าใจการพัฒนาซอฟต์แวร์ด้วยเทคโนโลยี Front-End</li>
                            <li>มีทักษะในการพัฒนาซอฟต์แวร์ด้วยเทคโนโลยี Front-End</li>
                            <li>มีเจตคติและกิจนิสัยที่ดีในการปฏิบัติงานด้วยความละเอียดรอบคอบ รับผิดชอบ การสื่อสาร
                                การคิดเชิงนวัตกรรมและการทำงานเป็นทีม
                            </li>
                            <li>มีความสามารถประยุกต์ใช้หลักการพัฒนาซอฟต์แวร์ด้วยเทคโนโลยี Front-End ในงานอาชีพ</li>
                        </ol>
                    </div>

                    <div class="spec-section-box">
                        <h5>🎯 สมรรถนะรายวิชา (Course Competencies)</h5>
                        <ol>
                            <li>ประมวลความรู้เกี่ยวกับหลักการพัฒนาซอฟต์แวร์ด้วยเทคโนโลยี Front-End ตามหลักการ</li>
                            <li>พัฒนาซอฟต์แวร์ด้วยเทคโนโลยี Front-End ตามหลักการและกระบวนการ</li>
                            <li>ทดสอบและแก้ไขข้อผิดพลาดของซอฟต์แวร์ ตามหลักการและกระบวนการ</li>
                            <li>จัดทำคู่มือการใช้งานตามหลักการพัฒนาซอฟต์แวร์ด้วยเทคโนโลยี Front-End</li>
                            <li>ประยุกต์ใช้หลักการพัฒนาซอฟต์แวร์ด้วยเทคโนโลยี Front-End ในงานอาชีพ</li>
                        </ol>
                    </div>

                    <div class="spec-section-box">
                        <h5>📖 คำอธิบายรายวิชา (Course Description)</h5>
                        <p style="text-indent: 40px; text-align: justify; line-height: 1.7;">
                            ศึกษาและปฏิบัติเกี่ยวกับหลักการพัฒนาซอฟต์แวร์ด้วยเทคโนโลยี Front-End ความหมาย ความสำคัญ ประโยชน์ของการพัฒนาซอฟต์แวร์ด้วยเทคโนโลยี Front-End เลือกใช้ภาษาและเทคโนโลยีสมัยใหม่ในการพัฒนา (Vue/React/Angular/ฯลฯ) การทำงานร่วมกันเป็นทีม(Version Control System) ดำเนินการพัฒนาโปรแกรมแบบ Integration ตกแต่งเอกสารด้วย UI Component Library/CSS Framework เขียนโปรแกรมเชื่อมต่อ RESTful API/Web Services เขียนโปรแกรมติดต่อฐานข้อมูลแบบ SQL/NoSQL การทำ Authentication ในรูปแบบ JSON Web Token/Session หาจุดผิดพลาด ตามบันทึกข้อผิดพลาด แก้ไขข้อผิดพลาดของโปรแกรม ทดสอบการแก้ไขข้อผิดพลาดของโปรแกรม อ่าน Functional/Program Specification/UML เขียนโปรแกรมตาม Functional/Program Specification/UML ออกแบบการทดสอบ Integration Test ดำเนินการทดสอบโปรแกรมแบบ Integration Test จัดทำรายงาน ศึกษาการใช้งานโปรแกรมที่พัฒนาขึ้น จัดทำคู่มือการใช้งานโปรแกรม ตรวจสอบความถูกต้องของคู่มือการใช้งานโปรแกรม การส่งมอบซอฟต์แวร์เพื่อให้สามารถใช้งานได้
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const modal = document.getElementById("specsModal");
                const btn = document.getElementById("openSpecsBtn");
                const span = document.getElementsByClassName("close-modal-btn")[0];

                btn.onclick = function() {
                    modal.style.display = "block";
                    document.body.style.overflow = "hidden";
                }
                span.onclick = function() {
                    modal.style.display = "none";
                    document.body.style.overflow = "auto";
                }
                window.onclick = function(event) {
                    if (event.target == modal) {
                        modal.style.display = "none";
                        document.body.style.overflow = "auto";
                    }
                }
            });
        </script>
        <script src="../assets/js/script.js"></script>
</body>

</html>
