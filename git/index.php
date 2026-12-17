<?php
$base_dir = "../"; // ถอยกลับ 1 ชั้นเพื่อไปหาโฟลเดอร์หลัก
$active_nav = "git"; // เปิดสถานะเมนูที่วิชา Git & Collaboration
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน้าหลักวิชา: การพัฒนาระบบร่วมกันด้วยแพลตฟอร์ม (Collaboration Tools)</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        :root {
            --git-primary: #4f46e5;
            --git-secondary: #312e81;
            --git-accent: #8b5cf6;
            --git-dark: #1e1b4b;
            --git-light: #f5f3ff;
            --git-success: #10b981;
        }

        /* กล่องข้อกำหนดหลักสูตรพรีเมียมตามตัวอย่าง */
        .course-spec-card {
            background: #1e293b;
            border: 1px solid #334155;
            border-top: 4px solid var(--git-accent);
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
            color: #f1f5f9;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .course-spec-card h3 {
            color: #fff;
            font-size: 1.25rem;
            margin-top: 0;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid #334155;
            padding-bottom: 12px;
        }

        .spec-meta-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .spec-meta-item {
            background: #0f172a;
            padding: 12px 15px;
            border-radius: 8px;
            border-left: 4px solid var(--git-primary);
        }

        .spec-meta-item strong {
            display: block;
            color: #94a3b8;
            font-size: 0.8rem;
            margin-bottom: 4px;
        }

        .spec-meta-item span {
            color: #e2e8f0;
            font-size: 0.95rem;
            font-weight: 600;
        }

        .spec-details-layout {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
        }

        @media (min-width: 992px) {
            .spec-details-layout {
                grid-template-columns: repeat(2, 1fr);
            }

            .spec-full-width {
                grid-column: span 2;
            }

            .course-layout {
                display: flex !important;
                gap: 30px !important;
                align-items: flex-start !important;
            }

            .units-area {
                flex: 1 !important;
                min-width: 0 !important;
            }

            .sidebar-area {
                width: 340px !important;
                flex-shrink: 0 !important;
            }
        }

        .spec-detail-box {
            background: #0f172a;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #334155;
        }

        .spec-detail-box h4 {
            color: #8b5cf6;
            margin-top: 0;
            margin-bottom: 12px;
            font-size: 1.05rem;
        }

        .spec-detail-box p,
        .spec-detail-box ol {
            font-size: 0.9rem;
            color: #cbd5e1;
            line-height: 1.6;
            margin: 0;
        }

        .spec-detail-box ol {
            padding-left: 20px;
        }

        /* สไตล์ของชุดการแสดงผลการเรียนรู้รายสัปดาห์ (ตัวเดิม) */
        .unit-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            position: relative;
        }

        .unit-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.1);
            border-color: var(--git-primary);
        }

        .unit-badge {
            background: var(--git-light);
            color: var(--git-primary);
            padding: 4px 12px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.85rem;
            display: inline-block;
            margin-bottom: 12px;
        }

        .content-tag {
            display: inline-block;
            font-size: 0.8rem;
            padding: 2px 8px;
            border-radius: 4px;
            margin-right: 5px;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .tag-theory {
            background: #eff6ff;
            color: #2563eb;
            border: 1px solid #bfdbfe;
        }

        .tag-practice {
            background: #f0fdf4;
            color: #16a34a;
            border: 1px solid #bbf7d0;
        }

        .tag-output {
            background: #ffffec;
            color: #b45309;
            border: 1px solid #fef08a;
        }

        .btn-study {
            display: inline-block;
            background: var(--git-primary);
            color: #ffffff !important;
            text-decoration: none;
            padding: 8px 18px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.2s ease;
            border: none;
        }

        .btn-study:hover {
            background: var(--git-secondary);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
        }

        .career-item {
            background: #fafafa;
            border-left: 4px solid var(--git-accent);
            padding: 10px 15px;
            margin-bottom: 8px;
            border-radius: 0 8px 8px 0;
            font-size: 0.9rem;
            color: #334155;
        }
    </style>
</head>

<body style="background-color: #f8fafc; padding-top: 40px;">

    <?php include '../components/navbar.php'; ?>

    <div class="page-header" style="background: linear-gradient(135deg, var(--git-dark) 0%, var(--git-secondary) 100%); color: #fff; padding: 50px 0 50px 0; border-bottom: 5px solid var(--git-accent);">
        <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
            <span class="course-code" style="background: var(--git-primary); color: #fff; padding: 5px 14px; border-radius: 6px; font-weight: 600; font-size: 0.9rem; letter-spacing: 0.5px;">รหัสวิชา: 21901-2012 | หลักสูตร ปวช. สาขาเทคโนโลยีสารสนเทศ</span>
            <h2 style="margin: 15px 0 10px 0; font-size: 2.2rem; font-weight: 700; line-height: 1.3;">การพัฒนาระบบร่วมกันด้วยแพลตฟอร์ม<br><span style="font-size: 1.4rem; color: #c7d2fe; font-weight: 400;">Collaboration Tools for Software Development (1-2-2)</span></h2>
            <p style="color: #e0e7ff; margin: 0; max-width: 900px; font-size: 1rem; line-height: 1.6;">เรียนรู้การทำงานเป็นทีมแบบ DevOps ผ่านโครงงานเดียวตลอดวิชา คือเว็บแนะนำแผนกวิชา ใช้ Git เก็บประวัติและรวมงาน ใช้ GitHub ตรวจงานและวางแผนร่วมกัน ใช้ Docker จัดการสภาพแวดล้อมให้ทุกเครื่องเหมือนกัน แล้วเผยแพร่เว็บขึ้นอินเทอร์เน็ต</p>
            <button id="openSpecsBtn" class="btn-course-specs" style="margin-top: 15px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.3); color: #fff; padding: 8px 16px; border-radius: 6px; cursor: pointer; transition: 0.3s;">📄 ดูข้อมูลโครงสร้างหลักสูตรและแผนฐานสมรรถนะ</button>
        </div>
    </div>

    <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px; margin-top: 40px; margin-bottom: 60px;">

        <div class="course-stats-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px;">
            <div class="stat-card" style="background: #fff; padding: 20px; border-radius: 8px; text-align: center; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                <h3 style="margin: 0; font-size: 2rem; color: #7c3aed;">12</h3>
                <p style="margin: 5px 0 0 0; color: #64748b; font-size: 0.9rem;">หน่วยการเรียนรู้</p>
            </div>
            <div class="stat-card" style="background: #fff; padding: 20px; border-radius: 8px; text-align: center; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                <h3 style="margin: 0; font-size: 2rem; color: #7c3aed;">17+1</h3>
                <p style="margin: 5px 0 0 0; color: #64748b; font-size: 0.9rem;">สัปดาห์เรียน + สอบ</p>
            </div>
            <div class="stat-card" style="background: #fff; padding: 20px; border-radius: 8px; text-align: center; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                <h3 style="margin: 0; font-size: 2rem; color: #7c3aed;">54</h3>
                <p style="margin: 5px 0 0 0; color: #64748b; font-size: 0.9rem;">ชั่วโมงเรียนรวม (ป) 36 (ท) 18</p>
            </div>
            <div class="stat-card" style="background: #fff; padding: 20px; border-radius: 8px; text-align: center; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                <h3 style="margin: 0; font-size: 2rem; color: #7c3aed;">2</h3>
                <p style="margin: 5px 0 0 0; color: #64748b; font-size: 0.9rem;">หน่วยกิต (1-2-2)</p>
            </div>
        </div>

        <div class="course-layout">

            <div class="units-area">
                <h3 style="color: var(--git-dark); font-weight: 700; margin-top: 0; margin-bottom: 25px;">📅 โครงสร้างหน่วยการเรียนรู้ (17 สัปดาห์ และสอบปลายภาค 1 สัปดาห์)</h3>

                <div class="unit-card">
                    <span class="unit-badge">สัปดาห์ที่ 1</span>
                    <h4 style="margin: 0 0 10px 0; color: var(--git-dark); font-weight: 700;">หน่วยที่ 1: DevOps และการทำงานเป็นทีม</h4>
                    <p style="font-size: 0.95rem; color: #475569; margin-bottom: 15px;"><strong>สมรรถนะ:</strong> อธิบายวงจร DevOps และวางแผนงานของทีมได้</p>
                    <div style="margin-bottom: 12px;">
                        <span class="content-tag tag-theory">ทฤษฎี</span> <span style="font-size: 0.9rem; color: #334155;">ปัญหาของการส่งไฟล์ไปมา, ความหมายของ DevOps, วงจร 8 ขั้น, หน้าที่ของ Git, GitHub และ Docker</span><br>
                        <span class="content-tag tag-practice">ปฏิบัติ</span> <span style="font-size: 0.9rem; color: #334155;">ลองรวมไฟล์แบบเดิม, ใช้ Git ใน Terminal จำลอง, แบ่งบทบาทและเขียนข้อตกลง</span>
                    </div>
                    <div style="margin-bottom: 15px;"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong style="font-size: 0.9rem; color: #b45309;">แผนงานของทีม</strong></div>
                    <div style="text-align: right;">
                        <a href="unit01.php" class="btn-study">เข้าสู่เนื้อหาหน่วยที่ 1 ➔</a>
                    </div>
                </div>

                <div class="unit-card">
                    <span class="unit-badge">สัปดาห์ที่ 2–3</span>
                    <h4 style="margin: 0 0 10px 0; color: var(--git-dark); font-weight: 700;">หน่วยที่ 2: เริ่มต้นใช้ Git</h4>
                    <p style="font-size: 0.95rem; color: #475569; margin-bottom: 15px;"><strong>สมรรถนะ:</strong> สร้าง Repository และบันทึกงานด้วย Git ได้</p>
                    <div style="margin-bottom: 12px;">
                        <span class="content-tag tag-theory">ทฤษฎี</span> <span style="font-size: 0.9rem; color: #334155;">Repository, พื้นที่ทำงาน 3 ส่วน, การเขียนข้อความ commit, ไฟล์ที่ไม่ควรเก็บ</span><br>
                        <span class="content-tag tag-practice">ปฏิบัติ</span> <span style="font-size: 0.9rem; color: #334155;">ติดตั้งและตั้งค่า Git, <code>git init</code>, <code>git add</code>, <code>git commit</code>, <code>.gitignore</code></span>
                    </div>
                    <div style="margin-bottom: 15px;"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong style="font-size: 0.9rem; color: #b45309;">Repository เว็บแนะนำแผนกที่มีหน้าแรก</strong></div>
                    <div style="text-align: right;">
                        <a href="unit02.php" class="btn-study" style="background:#64748b;">บทเรียนเดิม (กำลังปรับปรุง) ➔</a>
                    </div>
                </div>

                <div class="unit-card">
                    <span class="unit-badge">สัปดาห์ที่ 4–5</span>
                    <h4 style="margin: 0 0 10px 0; color: var(--git-dark); font-weight: 700;">หน่วยที่ 3: ประวัติและการย้อนกลับ</h4>
                    <p style="font-size: 0.95rem; color: #475569; margin-bottom: 15px;"><strong>สมรรถนะ:</strong> เรียกดูประวัติของแฟ้มข้อมูลและกู้คืนงานได้</p>
                    <div style="margin-bottom: 12px;">
                        <span class="content-tag tag-theory">ทฤษฎี</span> <span style="font-size: 0.9rem; color: #334155;">การอ่านประวัติและส่วนต่าง, วิธีย้อนกลับที่ปลอดภัยในแต่ละกรณี</span><br>
                        <span class="content-tag tag-practice">ปฏิบัติ</span> <span style="font-size: 0.9rem; color: #334155;"><code>git log</code>, <code>git diff</code>, <code>git blame</code>, <code>git restore</code>, <code>git revert</code></span>
                    </div>
                    <div style="margin-bottom: 15px;"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong style="font-size: 0.9rem; color: #b45309;">บันทึกการสืบหาที่มาและกู้คืนไฟล์</strong></div>
                    <div style="text-align: right;">
                        <span style="font-size:0.85rem; color:#64748b;">🕒 กำลังจัดทำ</span>
                    </div>
                </div>

                <div class="unit-card">
                    <span class="unit-badge">สัปดาห์ที่ 6</span>
                    <h4 style="margin: 0 0 10px 0; color: var(--git-dark); font-weight: 700;">หน่วยที่ 4: Branch และ Merge</h4>
                    <p style="font-size: 0.95rem; color: #475569; margin-bottom: 15px;"><strong>สมรรถนะ:</strong> แยกสาขาและรวมสาขาได้</p>
                    <div style="margin-bottom: 12px;">
                        <span class="content-tag tag-theory">ทฤษฎี</span> <span style="font-size: 0.9rem; color: #334155;">Branch คืออะไร, การรวมแบบ Fast-forward และแบบ 3 ทาง</span><br>
                        <span class="content-tag tag-practice">ปฏิบัติ</span> <span style="font-size: 0.9rem; color: #334155;"><code>git switch</code>, <code>git merge</code>, อ่านกราฟประวัติ</span>
                    </div>
                    <div style="margin-bottom: 15px;"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong style="font-size: 0.9rem; color: #b45309;">หน้าเว็บใหม่ที่ทำในกิ่งแยกและรวมแล้ว</strong></div>
                    <div style="text-align: right;">
                        <span style="font-size:0.85rem; color:#64748b;">🕒 กำลังจัดทำ</span>
                    </div>
                </div>

                <div class="unit-card">
                    <span class="unit-badge">สัปดาห์ที่ 7</span>
                    <h4 style="margin: 0 0 10px 0; color: var(--git-dark); font-weight: 700;">หน่วยที่ 5: แก้ Merge Conflict</h4>
                    <p style="font-size: 0.95rem; color: #475569; margin-bottom: 15px;"><strong>สมรรถนะ:</strong> อ่านและแก้จุดที่งานชนกันได้อย่างรอบคอบ</p>
                    <div style="margin-bottom: 12px;">
                        <span class="content-tag tag-theory">ทฤษฎี</span> <span style="font-size: 0.9rem; color: #334155;">สาเหตุของ Conflict, เครื่องหมายในไฟล์, วิธีลดการชนกัน</span><br>
                        <span class="content-tag tag-practice">ปฏิบัติ</span> <span style="font-size: 0.9rem; color: #334155;">จำลองการชนกัน แก้ ตรวจ และบันทึกผล</span>
                    </div>
                    <div style="margin-bottom: 15px;"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong style="font-size: 0.9rem; color: #b45309;">ประวัติการแก้ Conflict ของทีม</strong></div>
                    <div style="text-align: right;">
                        <span style="font-size:0.85rem; color:#64748b;">🕒 กำลังจัดทำ</span>
                    </div>
                </div>

                <div class="unit-card">
                    <span class="unit-badge">สัปดาห์ที่ 8</span>
                    <h4 style="margin: 0 0 10px 0; color: var(--git-dark); font-weight: 700;">หน่วยที่ 6: ทำงานร่วมกันผ่าน GitHub</h4>
                    <p style="font-size: 0.95rem; color: #475569; margin-bottom: 15px;"><strong>สมรรถนะ:</strong> เก็บงานบน GitHub และซิงก์กับเพื่อนได้</p>
                    <div style="margin-bottom: 12px;">
                        <span class="content-tag tag-theory">ทฤษฎี</span> <span style="font-size: 0.9rem; color: #334155;">Remote Repository, การลงชื่อเข้าใช้อย่างปลอดภัย</span><br>
                        <span class="content-tag tag-practice">ปฏิบัติ</span> <span style="font-size: 0.9rem; color: #334155;"><code>git clone</code>, <code>git push</code>, <code>git pull</code>, ออกจากบัญชีเมื่อใช้เครื่องร่วมกัน</span>
                    </div>
                    <div style="margin-bottom: 15px;"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong style="font-size: 0.9rem; color: #b45309;">Repository ของทีมบน GitHub</strong></div>
                    <div style="text-align: right;">
                        <span style="font-size:0.85rem; color:#64748b;">🕒 กำลังจัดทำ</span>
                    </div>
                </div>

                <div class="unit-card">
                    <span class="unit-badge">สัปดาห์ที่ 9–10</span>
                    <h4 style="margin: 0 0 10px 0; color: var(--git-dark); font-weight: 700;">หน่วยที่ 7: Pull Request และ Code Review</h4>
                    <p style="font-size: 0.95rem; color: #475569; margin-bottom: 15px;"><strong>สมรรถนะ:</strong> ส่งงานให้เพื่อนตรวจและให้ความเห็นอย่างสุภาพได้</p>
                    <div style="margin-bottom: 12px;">
                        <span class="content-tag tag-theory">ทฤษฎี</span> <span style="font-size: 0.9rem; color: #334155;">ขั้นตอนของ Pull Request, สิ่งที่ควรตรวจ, มารยาทในการให้ความเห็น</span><br>
                        <span class="content-tag tag-practice">ปฏิบัติ</span> <span style="font-size: 0.9rem; color: #334155;">เปิด Pull Request, ตรวจงานเพื่อน, แก้ตามความเห็น, รวมงาน</span>
                    </div>
                    <div style="margin-bottom: 15px;"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong style="font-size: 0.9rem; color: #b45309;">Pull Request ที่ผ่านการตรวจของทุกคน</strong></div>
                    <div style="text-align: right;">
                        <span style="font-size:0.85rem; color:#64748b;">🕒 กำลังจัดทำ</span>
                    </div>
                </div>

                <div class="unit-card">
                    <span class="unit-badge">สัปดาห์ที่ 11</span>
                    <h4 style="margin: 0 0 10px 0; color: var(--git-dark); font-weight: 700;">หน่วยที่ 8: วางแผนงานทีม</h4>
                    <p style="font-size: 0.95rem; color: #475569; margin-bottom: 15px;"><strong>สมรรถนะ:</strong> ติดตามงานด้วย Issue และบอร์ดงานได้</p>
                    <div style="margin-bottom: 12px;">
                        <span class="content-tag tag-theory">ทฤษฎี</span> <span style="font-size: 0.9rem; color: #334155;">การแบ่งงานเป็นชิ้นเล็ก, Kanban, ข้อตกลงการใช้ Branch ของทีม</span><br>
                        <span class="content-tag tag-practice">ปฏิบัติ</span> <span style="font-size: 0.9rem; color: #334155;">สร้าง Issue, GitHub Projects, เชื่อม Issue กับ Pull Request</span>
                    </div>
                    <div style="margin-bottom: 15px;"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong style="font-size: 0.9rem; color: #b45309;">บอร์ดงานและข้อตกลงของทีม</strong></div>
                    <div style="text-align: right;">
                        <span style="font-size:0.85rem; color:#64748b;">🕒 กำลังจัดทำ</span>
                    </div>
                </div>

                <div class="unit-card">
                    <span class="unit-badge">สัปดาห์ที่ 12–13</span>
                    <h4 style="margin: 0 0 10px 0; color: var(--git-dark); font-weight: 700;">หน่วยที่ 9: Container ด้วย Docker</h4>
                    <p style="font-size: 0.95rem; color: #475569; margin-bottom: 15px;"><strong>สมรรถนะ:</strong> เปิดใช้และสร้าง Container ของเว็บได้</p>
                    <div style="margin-bottom: 12px;">
                        <span class="content-tag tag-theory">ทฤษฎี</span> <span style="font-size: 0.9rem; color: #334155;">Image และ Container, Port, Volume, Dockerfile</span><br>
                        <span class="content-tag tag-practice">ปฏิบัติ</span> <span style="font-size: 0.9rem; color: #334155;">เปิดเว็บด้วย nginx, เขียน Dockerfile, สร้าง Image ของทีม</span>
                    </div>
                    <div style="margin-bottom: 15px;"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong style="font-size: 0.9rem; color: #b45309;">Docker Image ของเว็บ</strong></div>
                    <div style="text-align: right;">
                        <span style="font-size:0.85rem; color:#64748b;">🕒 กำลังจัดทำ</span>
                    </div>
                </div>

                <div class="unit-card">
                    <span class="unit-badge">สัปดาห์ที่ 14</span>
                    <h4 style="margin: 0 0 10px 0; color: var(--git-dark); font-weight: 700;">หน่วยที่ 10: จัดการสภาพแวดล้อมในการทำงาน</h4>
                    <p style="font-size: 0.95rem; color: #475569; margin-bottom: 15px;"><strong>สมรรถนะ:</strong> ทำให้ทุกเครื่องในทีมได้ระบบเหมือนกัน</p>
                    <div style="margin-bottom: 12px;">
                        <span class="content-tag tag-theory">ทฤษฎี</span> <span style="font-size: 0.9rem; color: #334155;">Docker Compose, ค่าที่ต่างกันในแต่ละเครื่อง, ไม่เก็บรหัสผ่านใน Git</span><br>
                        <span class="content-tag tag-practice">ปฏิบัติ</span> <span style="font-size: 0.9rem; color: #334155;">เขียน <code>compose.yaml</code> และ <code>.env.example</code> แล้วให้เพื่อนเปิดตาม</span>
                    </div>
                    <div style="margin-bottom: 15px;"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong style="font-size: 0.9rem; color: #b45309;">ระบบที่เพื่อนเปิดได้ด้วยคำสั่งเดียว</strong></div>
                    <div style="text-align: right;">
                        <span style="font-size:0.85rem; color:#64748b;">🕒 กำลังจัดทำ</span>
                    </div>
                </div>

                <div class="unit-card">
                    <span class="unit-badge">สัปดาห์ที่ 15</span>
                    <h4 style="margin: 0 0 10px 0; color: var(--git-dark); font-weight: 700;">หน่วยที่ 11: ตรวจและเผยแพร่อัตโนมัติ</h4>
                    <p style="font-size: 0.95rem; color: #475569; margin-bottom: 15px;"><strong>สมรรถนะ:</strong> ให้ระบบตรวจงานและนำเว็บขึ้นอินเทอร์เน็ตได้</p>
                    <div style="margin-bottom: 12px;">
                        <span class="content-tag tag-theory">ทฤษฎี</span> <span style="font-size: 0.9rem; color: #334155;">แนวคิด CI/CD, GitHub Actions, GitHub Pages</span><br>
                        <span class="content-tag tag-practice">ปฏิบัติ</span> <span style="font-size: 0.9rem; color: #334155;">ตรวจลิงก์อัตโนมัติ แก้เมื่อไม่ผ่าน และเผยแพร่เว็บ</span>
                    </div>
                    <div style="margin-bottom: 15px;"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong style="font-size: 0.9rem; color: #b45309;">เว็บของทีมที่เปิดได้จากอินเทอร์เน็ต</strong></div>
                    <div style="text-align: right;">
                        <span style="font-size:0.85rem; color:#64748b;">🕒 กำลังจัดทำ</span>
                    </div>
                </div>

                <div class="unit-card">
                    <span class="unit-badge">สัปดาห์ที่ 16–17</span>
                    <h4 style="margin: 0 0 10px 0; color: var(--git-dark); font-weight: 700;">หน่วยที่ 12: โครงงานทีมและนำเสนอ</h4>
                    <p style="font-size: 0.95rem; color: #475569; margin-bottom: 15px;"><strong>สมรรถนะ:</strong> ใช้ทุกทักษะทำงานเป็นทีมจนส่งมอบได้</p>
                    <div style="margin-bottom: 12px;">
                        <span class="content-tag tag-theory">ทฤษฎี</span> <span style="font-size: 0.9rem; color: #334155;">ทบทวนวงจร DevOps, การออกรุ่น, การเขียน README</span><br>
                        <span class="content-tag tag-practice">ปฏิบัติ</span> <span style="font-size: 0.9rem; color: #334155;">ทำส่วนที่เหลือ ออกรุ่น v1.0.0 สาธิตและสะท้อนผลการทำงาน</span>
                    </div>
                    <div style="margin-bottom: 15px;"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong style="font-size: 0.9rem; color: #b45309;">เว็บแนะนำแผนกรุ่น 1.0.0 และการนำเสนอ</strong></div>
                    <div style="text-align: right;">
                        <span style="font-size:0.85rem; color:#64748b;">🕒 กำลังจัดทำ</span>
                    </div>
                </div>

                <div class="unit-card">
                    <span class="unit-badge">สัปดาห์ที่ 18</span>
                    <h4 style="margin: 0; color: var(--git-dark); font-weight: 700;">สอบปลายภาค</h4>
                </div>

            </div>

            <div class="sidebar-area">

                <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; margin-bottom: 25px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
                    <h4 style="margin-top: 0; margin-bottom: 15px; color: var(--git-dark); font-weight: 700; border-bottom: 2px solid #f1f5f9; padding-bottom: 8px;">📊 สัดส่วนคะแนน (100 คะแนน)</h4>
                    <div style="font-size: 0.9rem; color: #334155; line-height: 1.9;">ใบงานหน่วยที่ 1–11 (หน่วยละ 5): <strong>55</strong><br>โครงงานทีม หน่วยที่ 12: <strong>25</strong><br>สอบปลายภาค: <strong>20</strong></div>
                </div>

                <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; margin-bottom: 25px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
                    <h4 style="margin-top: 0; margin-bottom: 15px; color: var(--git-dark); font-weight: 700; border-bottom: 2px solid #f1f5f9; padding-bottom: 8px;">🛠️ สแต็กเครื่องมือและทักษะที่ใช้จริง</h4>
                    <p style="font-size: 0.88rem; color: #64748b; line-height: 1.5; margin-bottom: 15px;">ทักษะในโปรเจกต์รายวิชานี้ ถูกคัดสรรตามความต้องการหลักของตลาดวิศวกรรมซอฟต์แวร์สากล:</p>

                    <div style="margin-bottom: 8px;"><strong style="font-size: 0.88rem; color: #334155;">Version Control:</strong> <span style="font-size: 0.85rem; background:#eaeaea; padding:2px 6px; border-radius:4px;">Git Core</span></div>
                    <div style="margin-bottom: 8px;"><strong style="font-size: 0.88rem; color: #334155;">Team Collaboration:</strong> <span style="font-size: 0.85rem; background:#eaeaea; padding:2px 6px; border-radius:4px;">GitHub</span></div>
                    <div style="margin-bottom: 8px;"><strong style="font-size: 0.88rem; color: #334155;">Project Tracking:</strong> <span style="font-size: 0.85rem; background:#eaeaea; padding:2px 6px; border-radius:4px;">GitHub Projects</span></div>
                    <div style="margin-bottom: 8px;"><strong style="font-size: 0.88rem; color: #334155;">CI/CD Pipeline:</strong> <span style="font-size: 0.85rem; background:#eaeaea; padding:2px 6px; border-radius:4px;">GitHub Actions</span></div>
                    <div style="margin-bottom: 15px;"><strong style="font-size: 0.88rem; color: #334155;">Container Platform:</strong> <span style="font-size: 0.85rem; background:#eaeaea; padding:2px 6px; border-radius:4px;">Docker</span> <span style="font-size: 0.85rem; background:#eaeaea; padding:2px 6px; border-radius:4px;">Compose</span></div>
                </div>

                <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
                    <h4 style="margin-top: 0; margin-bottom: 15px; color: var(--git-dark); font-weight: 700; border-bottom: 2px solid #f1f5f9; padding-bottom: 8px;">🚀 เส้นทางสู่โลกอาชีพจริง</h4>
                    <p style="font-size: 0.88rem; color: #64748b; line-height: 1.5; margin-bottom: 15px;">พื้นฐานจากวิชานี้ใช้ต่อในระดับ ปวส. และต่อยอดสู่สายงานเหล่านี้:</p>

                    <div class="career-item">🧑‍💻 <strong>Software Programmer / Developer</strong></div>
                    <div class="career-item">🔀 <strong>DevOps Engineer (Junior level)</strong></div>
                    <div class="career-item">📦 <strong>Back-end Developer</strong></div>
                    <div class="career-item">🌐 <strong>Full-stack Developer</strong></div>
                </div>

            </div>
        </div>
    </div>

    <div id="specsModal" class="custom-modal" style="display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.5);">
        <div class="modal-content" style="background-color: #fefefe; margin: 5% auto; padding: 30px; border: 1px solid #888; width: 80%; max-width: 900px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.3);">
            <div class="modal-header" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #e2e8f0; padding-bottom: 15px; margin-bottom: 20px;">
                <h4 style="margin: 0; font-size: 1.4rem; color: #ffffff;">📄 เอกสารข้อกำหนดหลักสูตรฐานสมรรถนะรายวิชา</h4>
                <span class="close-modal-btn" style="color: #aaa; font-size: 28px; font-weight: bold; cursor: pointer;">&times;</span>
            </div>
            <div class="modal-body">
                <table class="info-meta-table" style="width: 100%; border-collapse: collapse; margin-bottom: 25px; font-size: 0.95rem;">
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 10px; font-weight: 600; width: 25%;"><strong>รายวิชา:</strong></td>
                        <td style="padding: 10px;">การพัฒนาระบบร่วมกันด้วยแพลตฟอร์ม (Collaboration Tools for Software Development)</td>
                    </tr>
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 10px; font-weight: 600;"><strong>รหัสวิชา:</strong></td>
                        <td style="padding: 10px;">21901-2012 (ทฤษฎี-ปฏิบัติ-หน่วยกิต: 1 - 2 - 2)</td>
                    </tr>
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 10px; font-weight: 600;"><strong>กลุ่มสมรรถนะ:</strong></td>
                        <td style="padding: 10px;">วิชาชีพเฉพาะ | <strong>หมวดวิชา:</strong> วิชาชีพ</td>
                    </tr>
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 10px; font-weight: 600;"><strong>สาขาวิชา:</strong></td>
                        <td style="padding: 10px;">เทคโนโลยีสารสนเทศ | <strong>กลุ่มอาชีพ:</strong> ซอฟต์แวร์และการประยุกต์</td>
                    </tr>
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 10px; font-weight: 600;"><strong>ประเภทวิชา:</strong></td>
                        <td style="padding: 10px;">อุตสาหกรรมดิจิทัลและเทคโนโลยีสารสนเทศ</td>
                    </tr>
                </table>

                <div class="spec-section-box" style="background: #f8fafc; padding: 20px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #e2e8f0;">
                    <h5 style="margin-top: 0; color: #1e293b; font-size: 1.1rem;">🎯 ผลลัพธ์การเรียนรู้ระดับรายวิชา (Course Learning Outcome)</h5>
                    <p style="margin-bottom: 0; color: #475569;">ใช้ระบบควบคุมเวอร์ชันในการสร้างการทำงานร่วมกันเป็นทีม และจัดการสภาพแวดล้อมในการทำงานของระบบสารสนเทศ ด้วยความละเอียดรอบคอบ รับผิดชอบ สื่อสาร คิดเชิงนวัตกรรม และทำงานเป็นทีม</p>
                </div>

                <div class="spec-section-box" style="background: #f8fafc; padding: 20px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #e2e8f0;">
                    <h5 style="margin-top: 0; color: #1e293b; font-size: 1.1rem;">🎯 จุดประสงค์การเรียนรู้ (Objectives)</h5>
                    <ol style="margin-bottom: 0; color: #475569; padding-left: 20px;">
                        <li style="margin-bottom: 5px;">เข้าใจการพัฒนาซอฟต์แวร์ตามแนวคิดแบบเดฟออพส์ (DevOps)</li>
                        <li style="margin-bottom: 5px;">มีทักษะในการใช้ระบบควบคุมเวอร์ชันในการสร้างการทำงานเป็นทีม</li>
                        <li style="margin-bottom: 5px;">มีเจตคติและกิจนิสัยที่ดีในการปฏิบัติงานด้วยความละเอียดรอบคอบ รับผิดชอบ สื่อสาร คิดเชิงนวัตกรรม และทำงานเป็นทีม</li>
                        <li>มีความสามารถประยุกต์ใช้ระบบควบคุมเวอร์ชันในการสร้างการทำงานเป็นทีม</li>
                    </ol>
                </div>

                <div class="spec-section-box" style="background: #f8fafc; padding: 20px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #e2e8f0;">
                    <h5 style="margin-top: 0; color: #1e293b; font-size: 1.1rem;">🎯 สมรรถนะการเรียนรู้ (Performance)</h5>
                    <ol style="margin-bottom: 0; color: #475569; padding-left: 20px;">
                        <li style="margin-bottom: 5px;">แสดงความรู้เกี่ยวกับการพัฒนาซอฟต์แวร์ตามแนวคิดแบบเดฟออพส์ (DevOps) ตามหลักการ</li>
                        <li style="margin-bottom: 5px;">ใช้ระบบควบคุมเวอร์ชันในการสร้างการทำงานเป็นทีม</li>
                        <li>ประยุกต์ใช้ระบบควบคุมเวอร์ชันในการสร้างการทำงานเป็นทีมและจัดการสภาพแวดล้อมในการทำงานของระบบสารสนเทศ</li>
                    </ol>
                </div>

                <div class="spec-section-box" style="background: #f8fafc; padding: 20px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #e2e8f0;">
                    <h5 style="margin-top: 0; color: #1e293b; font-size: 1.1rem;">📖 คำอธิบายรายวิชา (Course Description)</h5>
                    <p style="text-indent: 40px; text-align: justify; line-height: 1.7; margin-bottom: 0; color: #475569;">
                        ศึกษาและปฏิบัติเกี่ยวกับการดำเนินการพัฒนาซอฟต์แวร์แบบเดฟออพส์ (DevOps) การควบคุมเวอร์ชัน สร้างพื้นที่เก็บข้อมูล (Repository) เก็บและการเรียกดูประวัติของแฟ้มข้อมูล หลักการพื้นฐานของกิต (Git) การแยกสาขา (Branch) การรวมสาขา (Merge) การใช้งานคอนเทนเนอร์ การสร้างการทำงานเป็นทีม และจัดการสภาพแวดล้อมในการทำงานของระบบสารสนเทศเบื้องต้น
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script src="../assets/js/script.js"></script>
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
</body>

</html>