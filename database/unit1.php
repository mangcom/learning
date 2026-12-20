<?php
$base_dir = "../"; // ถอยกลับ 1 ชั้นเพื่อไปหาโฟลเดอร์หลัก
$active_nav = "database"; // เปิดสถานะเมนูที่วิชา เทคโนโลยีการจัดการฐานข้อมูล
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 1: ความรู้เบื้องต้นและรูปแบบการจัดเก็บข้อมูลในระบบฐานข้อมูล</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <?php include '../components/navbar.php'; ?>

    <div class="page-header" style="background-color: var(--secondary); color: var(--white); padding: 40px 0;">
        <div class="container">
            <a href="index.php" class="back-link">
                <span class="arrow-icon">⬅</span>
                <span>กลับสู่หน้าหลักวิชา</span>
            </a>
            <h2>หน่วยที่ 1: ความรู้เบื้องต้นและรูปแบบการจัดเก็บข้อมูลในระบบฐานข้อมูล</h2>
            <p>สัปดาห์ที่ 1-2 | เวลาเรียน 10 ชั่วโมง (ทฤษฎี 2 ชม. ปฏิบัติ 8 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p>
                        ระบบฐานข้อมูล (Database Management System) คือรากฐานของการจัดเก็บข้อมูลในทุกระบบสารสนเทศยุคใหม่ นักพัฒนาระบบและผู้ดูแลฐานข้อมูลจำเป็นต้องเข้าใจความแตกต่างระหว่างฐานข้อมูลเชิงสัมพันธ์ (Relational) ที่เน้นความถูกต้องและโครงสร้างตายตัว กับฐานข้อมูลไม่สัมพันธ์ (Non-Relational / NoSQL) ที่เน้นความยืดหยุ่นและการขยายตัว รวมถึงโมเดลการจัดเก็บข้อมูลแบบ Key-value และ Document เพื่อเลือกใช้เทคโนโลยีให้สอดคล้องกับลักษณะงานจริงในสายอาชีพ
                    </p>
                </div>
            </section>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <p>เมื่อผู้เรียนจบหน่วยการเรียนรู้นี้แล้ว จะมีความรู้ความสามารถดังนี้:</p>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr>
                        <th width="25%">โดเมนการเรียนรู้</th>
                        <th>รายละเอียดจุดประสงค์การเรียนรู้</th>
                    </tr>
                    <tr>
                        <td><strong>ด้านความรู้ (Knowledge - K)</strong></td>
                        <td>1. อธิบายและจำแนกความแตกต่างระหว่างฐานข้อมูลแบบ Relational และ Non-Relational ได้ถูกต้อง<br>2. อธิบายโครงสร้างของโมเดล Key-value และ Document ได้</td>
                    </tr>
                    <tr>
                        <td><strong>ด้านทักษะ (Practice - P)</strong></td>
                        <td>1. วิเคราะห์คุณลักษณะของข้อมูลและเลือกใช้รูปแบบการจัดเก็บข้อมูลให้เหมาะสมกับระบบงานได้<br>2. ติดตั้งและทดลองใช้งานฐานข้อมูลแบบ Relational (MySQL) และ Non-Relational (MongoDB) เบื้องต้นได้</td>
                    </tr>
                    <tr>
                        <td><strong>ด้านเจตคติ (Attitude - A)</strong></td>
                        <td>1. ปฏิบัติงานด้วยความละเอียดรอบคอบในการออกแบบโครงสร้างข้อมูล<br>2. มีความรับผิดชอบในการตรวจสอบความถูกต้องของข้อมูลก่อนนำไปใช้งานจริง</td>
                    </tr>
                </table>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <h4 class="topic-title">เรื่องที่ 1.1: ฐานข้อมูลแบบ Relational เทียบกับ Non-Relational</h4>
                <p>
                    ฐานข้อมูลเชิงสัมพันธ์ (Relational Database) จัดเก็บข้อมูลในรูปแบบตาราง (Table) ที่มีแถว (Row) และคอลัมน์ (Column) ตายตัว มีการกำหนดความสัมพันธ์ระหว่างตารางด้วยคีย์หลัก (Primary Key) และคีย์นอก (Foreign Key) และยึดหลัก <strong>ACID</strong> (Atomicity, Consistency, Isolation, Durability) เพื่อรับประกันความถูกต้องของธุรกรรม ในขณะที่ฐานข้อมูลไม่สัมพันธ์ (Non-Relational / NoSQL) ไม่บังคับโครงสร้างตายตัว เน้นความยืดหยุ่นในการขยายตัวแบบแนวนอน (Horizontal Scaling) และมักยึดหลัก <strong>BASE</strong> (Basically Available, Soft state, Eventually consistent)
                </p>

                <div class="key-concept-box">
                    <strong>🧭 จุดเริ่มต้นของปัญหา: ทำไมต้องมีทั้ง ACID และ BASE</strong>
                    <p>ในอดีตการพัฒนาระบบสารสนเทศส่วนใหญ่ใช้ฐานข้อมูลเชิงสัมพันธ์ เพราะควบคุมความถูกต้องของข้อมูลด้วย Transaction ได้ดี แต่เมื่ออินเทอร์เน็ตเติบโตขึ้น ระบบต้องรองรับผู้ใช้งานจำนวนมาก เช่น Social Media, E-Commerce, Streaming หรือ IoT ที่มีอุปกรณ์ส่งข้อมูลเข้ามาตลอดเวลา ทำให้ฐานข้อมูลแบบเดิมอย่างเดียวไม่สามารถตอบโจทย์ทุกสถานการณ์ได้ดีที่สุดอีกต่อไป ลองเทียบสองสถานการณ์นี้:</p>
                    <p><strong>สถานการณ์ที่ 1 — ระบบธนาคาร:</strong> ลูกค้าโอนเงิน 5,000 บาท จากบัญชี A ไปบัญชี B หากระบบหักเงินจากบัญชี A สำเร็จ แต่ไม่สามารถเพิ่มเงินเข้าบัญชี B ได้ เงินจะสูญหายทันที ระบบลักษณะนี้<strong>ต้องให้ความสำคัญกับความถูกต้องของข้อมูลเป็นอันดับหนึ่ง</strong> ยอมรับไม่ได้แม้แต่ความผิดพลาดเล็กน้อย</p>
                    <p><strong>สถานการณ์ที่ 2 — ระบบ Social Media:</strong> ผู้ใช้งาน 100,000 คนกด Like โพสต์เดียวกันในเวลาใกล้เคียงกัน หากระบบต้องรอให้ทุก Server ยืนยันยอด Like ให้ตรงกันทั้งหมดก่อนจึงจะแสดงผล ระบบจะตอบสนองช้าลงมาก ในกรณีนี้<strong>การยอมให้ยอด Like คลาดเคลื่อนเล็กน้อยชั่วคราว แต่ใช้งานได้ต่อเนื่องและรวดเร็ว</strong> เป็นทางเลือกที่เหมาะสมกว่า</p>
                    <p>ความต่างของสองสถานการณ์นี้เองที่ทำให้เกิดแนวคิดการจัดการข้อมูลสองขั้ว คือ <strong>ACID</strong> (เน้นความถูกต้อง) และ <strong>BASE</strong> (เน้นความพร้อมให้บริการ)</p>
                </div>

                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;">
                        <th>คุณลักษณะ</th>
                        <th>Relational / ACID (เช่น MySQL, PostgreSQL)</th>
                        <th>Non-Relational / BASE (เช่น MongoDB, Redis)</th>
                    </tr>
                    <tr>
                        <td><strong>โครงสร้างข้อมูล</strong></td>
                        <td>ตาราง แถว คอลัมน์ ตายตัว (Schema-based)</td>
                        <td>ยืดหยุ่น ไม่บังคับโครงสร้าง (Schema-less)</td>
                    </tr>
                    <tr>
                        <td><strong>หลักการความถูกต้อง</strong></td>
                        <td>ACID (เน้นความถูกต้องสูงสุด)</td>
                        <td>BASE (เน้นความพร้อมใช้งานและความเร็ว)</td>
                    </tr>
                    <tr>
                        <td><strong>การขยายตัว</strong></td>
                        <td>Vertical Scaling เป็นหลัก</td>
                        <td>Horizontal Scaling ได้ง่าย</td>
                    </tr>
                    <tr>
                        <td><strong>วิธีเข้าถึงข้อมูล</strong></td>
                        <td>ภาษา SQL ตามมาตรฐาน</td>
                        <td>Query API / Driver เฉพาะของแต่ละผลิตภัณฑ์</td>
                    </tr>
                    <tr>
                        <td><strong>เหมาะกับงาน</strong></td>
                        <td>ระบบธุรกรรมทางการเงิน ระบบทะเบียน</td>
                        <td>ระบบแคช ข้อมูลปริมาณมหาศาล เนื้อหาไม่มีโครงสร้างคงที่</td>
                    </tr>
                </table>

                <p><strong>🔒 เจาะลึก ACID: ความถูกต้องของ Transaction คือสิ่งสำคัญที่สุด</strong></p>
                <p>ACID เป็นคุณสมบัติสำคัญของ Transaction เพื่อรับประกันว่าการเปลี่ยนแปลงข้อมูลจะดำเนินการอย่างถูกต้องและเชื่อถือได้ ประกอบด้วย 4 หลักการ:</p>
                <ul style="margin-left: 20px;">
                    <li><strong>A — Atomicity (ความเป็นหน่วยเดียวกัน):</strong> Transaction หนึ่งต้องสำเร็จทั้งหมดหรือไม่เกิดการเปลี่ยนแปลงใด ๆ เลย ("All or Nothing") เช่น การโอนเงินต้องหักบัญชี A และเพิ่มบัญชี B สำเร็จคู่กันเสมอ ถ้าขั้นตอนใดพลาด ต้องย้อนกลับ (Rollback) ทั้งหมด เปรียบได้กับการซื้อของออนไลน์ที่ตัดเงินแล้วแต่สร้างคำสั่งซื้อไม่สำเร็จ ระบบต้องคืนเงินหรือยกเลิกรายการ ไม่ปล่อยให้ค้างอยู่ในสถานะไม่สมบูรณ์</li>
                    <li><strong>C — Consistency (ความสอดคล้องของข้อมูล):</strong> เมื่อ Transaction เสร็จสิ้น ข้อมูลต้องยังเป็นไปตามกฎของฐานข้อมูลเสมอ เช่น ยอดเงินในบัญชีต้องไม่ติดลบ รหัสบัญชีต้องไม่ซ้ำกัน เปรียบได้กับกฎระเบียบธนาคารที่ไม่เปลี่ยนไม่ว่าลูกค้าจะทำรายการกี่ครั้งก็ตาม</li>
                    <li><strong>I — Isolation (การแยกการทำงาน):</strong> Transaction หลายรายการที่ทำงานพร้อมกันต้องไม่รบกวนผลลัพธ์ของกันและกัน เช่น บัญชีมีเงิน 10,000 บาท ถ้าลูกค้า A ถอน 8,000 บาท และลูกค้า B ถอน 7,000 บาทพร้อมกัน โดยไม่มีการควบคุม อาจถอนเงินรวมกันได้ถึง 15,000 บาท ทั้งที่มีเงินจริงเพียง 10,000 บาท ฐานข้อมูลจึงต้องมี Locking และ Isolation Level (เช่น Read Committed, Serializable) มาควบคุม</li>
                    <li><strong>D — Durability (ความคงทนของข้อมูล):</strong> เมื่อ Transaction ยืนยันสำเร็จแล้ว ข้อมูลต้องไม่สูญหายแม้ระบบไฟดับหรือ Server รีสตาร์ท ด้วยกลไกอย่าง Write-Ahead Logging (WAL) หรือ Transaction Log เปรียบได้กับใบเสร็จยืนยันการฝากเงิน เงินต้องยังอยู่ในบัญชีแม้เครื่องของธนาคารจะปิดแล้วเปิดใหม่</li>
                </ul>
                <p><strong>ตัวอย่างระบบที่เหมาะกับ ACID:</strong> ระบบธนาคารและการโอนเงิน ระบบบัญชีและการเงิน ระบบชำระเงิน ระบบจัดการคำสั่งซื้อ ระบบทะเบียนและการลงทะเบียนเรียน — <strong>ตัวอย่างเทคโนโลยี:</strong> MySQL/MariaDB (InnoDB), PostgreSQL, Microsoft SQL Server, Oracle Database</p>
                <table class="grading-table" style="margin-top: 10px;">
                    <tr style="background:#f1f5f9;">
                        <th>ข้อดีของ ACID</th>
                        <th>ข้อเสียของ ACID</th>
                    </tr>
                    <tr>
                        <td>ความถูกต้องและความน่าเชื่อถือของข้อมูลสูงมาก ป้องกันข้อมูลเสียหายหรือไม่สมบูรณ์</td>
                        <td>ประสิทธิภาพลดลงเมื่อผู้ใช้งาน/ข้อมูลมีจำนวนมาก เพราะต้อง Lock และตรวจสอบกฎทุกครั้ง</td>
                    </tr>
                    <tr>
                        <td>เหมาะกับงานที่ "พลาดไม่ได้" เช่น เงิน บัญชี ธุรกรรมสำคัญ</td>
                        <td>ขยายระบบแนวนอน (Horizontal Scaling) ทำได้ยาก มักต้องพึ่ง Vertical Scaling</td>
                    </tr>
                    <tr>
                        <td>มีมาตรฐาน SQL และเครื่องมือรองรับมานาน เสถียรและเข้าใจง่าย</td>
                        <td>บางกรณีต้องยอมรอหรือปฏิเสธ Request เพื่อรักษาความถูกต้อง ทำให้ Availability ลดลง</td>
                    </tr>
                </table>

                <p style="margin-top: 20px;"><strong>🌊 เจาะลึก BASE: ความพร้อมให้บริการและการกระจายข้อมูลคือสิ่งสำคัญที่สุด</strong></p>
                <p>BASE เป็นแนวคิดที่ให้ความสำคัญกับการให้บริการอย่างต่อเนื่อง และยอมรับว่าข้อมูลในแต่ละ Server อาจยังไม่ตรงกันในช่วงเวลาหนึ่ง พบได้ในระบบ Distributed Database และ NoSQL หลายประเภท ประกอบด้วย 3 หลักการ:</p>
                <ul style="margin-left: 20px;">
                    <li><strong>Basically Available (พร้อมให้บริการเป็นหลัก):</strong> ระบบพยายามให้บริการได้แม้บางส่วนของระบบมีปัญหา เช่น ถ้า Server ที่สิงคโปร์มีปัญหา ระบบยังให้ผู้ใช้เข้าถึงข้อมูลผ่าน Server ที่กรุงเทพฯ หรือญี่ปุ่นได้ เปรียบได้กับร้านสะดวกซื้อหลายสาขา สาขาหนึ่งปิดปรับปรุง ลูกค้ายังไปสาขาอื่นได้</li>
                    <li><strong>Soft State (สถานะข้อมูลเปลี่ยนแปลงได้):</strong> สถานะข้อมูลอาจเปลี่ยนไปเองแม้ไม่มีผู้ใช้สั่งใหม่ เพราะระบบกำลังประสานข้อมูลระหว่าง Server เช่น Server A แสดงยอด Like = 101 ขณะที่ Server B ยังแสดง 100 อยู่ระหว่างรอ Sync เปรียบได้กับร้านค้าหลายสาขาที่กำลังปรับปรุงยอดสินค้าคงเหลือให้ตรงกัน</li>
                    <li><strong>Eventually Consistent (ความสอดคล้องในที่สุด):</strong> หากไม่มีการเปลี่ยนแปลงข้อมูลเพิ่มและระบบมีเวลาเพียงพอ ข้อมูลในทุก Node จะค่อย ๆ ตรงกันในที่สุด เช่น หลัง Like เกิดขึ้นไม่กี่วินาที ทุก Server จะแสดงยอดเท่ากันหมด เปรียบได้กับการส่งข่าวสารไปยังสาขาต่าง ๆ ซึ่งรับข่าวไม่พร้อมกัน แต่สุดท้ายทุกแห่งจะรู้ข้อมูลเดียวกัน</li>
                </ul>
                <p><strong>ตัวอย่างระบบที่เหมาะกับ BASE:</strong> ระบบนับยอด Like/View ระบบแสดงความคิดเห็น ระบบ Feed ของ Social Media ระบบเก็บ Log จำนวนมาก ระบบ IoT ระบบแคชข้อมูลที่กระจายหลาย Server — <strong>ตัวอย่างเทคโนโลยี:</strong> Apache Cassandra, Amazon DynamoDB, Riak, MongoDB (ในการตั้งค่าที่รองรับ Eventual Consistency)</p>
                <table class="grading-table" style="margin-top: 10px;">
                    <tr style="background:#f1f5f9;">
                        <th>ข้อดีของ BASE</th>
                        <th>ข้อเสียของ BASE</th>
                    </tr>
                    <tr>
                        <td>รองรับผู้ใช้งานจำนวนมากและข้อมูลปริมาณมหาศาลได้ดี ตอบสนองเร็ว</td>
                        <td>ข้อมูลอาจคลาดเคลื่อนหรือไม่ตรงกันชั่วคราวระหว่าง Server</td>
                    </tr>
                    <tr>
                        <td>ขยายระบบแนวนอน (Horizontal Scaling) ทำได้ง่าย เพิ่ม Server ได้เรื่อย ๆ</td>
                        <td>ต้องออกแบบรับมือกับ Conflict ที่อาจเกิดขึ้นเมื่อข้อมูลจาก Server ต่างกันไม่ตรงกัน</td>
                    </tr>
                    <tr>
                        <td>ยังให้บริการต่อได้แม้บางส่วนของระบบล้มเหลว (Availability สูง)</td>
                        <td>ไม่เหมาะกับงานที่ต้องการความถูกต้อง 100% ในทันที เช่น ธุรกรรมทางการเงิน</td>
                    </tr>
                </table>

                <div class="key-concept-box" style="margin-top: 15px;">
                    <strong>🧩 เกร็ดเสริม: ทำไมระบบกระจายต้องเลือกระหว่าง Consistency กับ Availability</strong>
                    <p>แนวคิดนี้อธิบายได้ด้วย <strong>CAP Theorem</strong> ซึ่งกล่าวว่า เมื่อระบบฐานข้อมูลแบบกระจาย (Distributed Database) เกิดปัญหาการสื่อสารระหว่าง Server (Network Partition) ระบบไม่สามารถรับประกันทั้ง Consistency (C) และ Availability (A) ได้พร้อมกัน จึงต้องเลือกอย่างใดอย่างหนึ่งไว้คู่กับ Partition Tolerance (P) ที่ต้องมีเสมอในระบบกระจายจริง นี่คือเหตุผลเชิงทฤษฎีที่อยู่เบื้องหลังการเลือกใช้ ACID (เน้น Consistency) หรือ BASE (เน้น Availability):</p>
                    <table class="grading-table" style="margin-top: 10px;">
                        <tr style="background:#f1f5f9;">
                            <th>รูปแบบ</th>
                            <th>จุดเน้น</th>
                            <th>พฤติกรรมเมื่อเกิด Network Partition</th>
                        </tr>
                        <tr>
                            <td><strong>CP</strong></td>
                            <td>Consistency + Partition Tolerance</td>
                            <td>ยอมลด Availability บางส่วน (สอดคล้องกับแนวคิด ACID)</td>
                        </tr>
                        <tr>
                            <td><strong>AP</strong></td>
                            <td>Availability + Partition Tolerance</td>
                            <td>ยอมให้ข้อมูลคลาดเคลื่อนชั่วคราว (สอดคล้องกับแนวคิด BASE)</td>
                        </tr>
                        <tr>
                            <td><strong>CA</strong></td>
                            <td>Consistency + Availability</td>
                            <td>ไม่ทนต่อ Partition ใช้ได้เฉพาะเมื่อไม่มีปัญหาเครือข่ายเกิดขึ้นเลย</td>
                        </tr>
                    </table>
                </div>

                <p style="margin-top: 15px;"><strong>📌 สรุป: เลือกใช้ ACID หรือ BASE อย่างไร</strong> ACID และ BASE ไม่ใช่คู่ตรงข้ามที่ต้องเลือกเพียงอย่างเดียวตลอดทั้งระบบ ระบบขนาดใหญ่จริงมักผสมทั้งสองแนวคิดเข้าด้วยกันตามลักษณะของข้อมูลแต่ละส่วน (แนวคิดนี้เรียกว่า <strong>Polyglot Persistence</strong> ซึ่งจะกล่าวถึงอีกครั้งในหน่วยที่ 8) เช่น ระบบ E-Commerce เดียวกันอาจใช้ฐานข้อมูล ACID อย่าง MySQL บันทึกคำสั่งซื้อและยอดชำระเงิน เพราะพลาดไม่ได้ ในขณะที่ใช้ฐานข้อมูล BASE อย่าง Redis หรือ MongoDB เก็บยอดสินค้าที่ถูกดูบ่อย (View Count) หรือตะกร้าสินค้าชั่วคราว เพราะความคลาดเคลื่อนเล็กน้อยไม่ส่งผลเสียหายร้ายแรง</p>

                <h4 class="topic-title">เรื่องที่ 1.2: โมเดลการเก็บข้อมูลแบบ Key-value และ Document เบื้องต้น</h4>
                <p>
                    <strong>Key-value Store</strong> (เช่น Redis) จัดเก็บข้อมูลเป็นคู่ของกุญแจและค่า (Key และ Value) คล้ายกับโครงสร้างข้อมูล Hash Map ค้นหาข้อมูลได้รวดเร็วมาก เหมาะกับงานแคชข้อมูลและเซสชันผู้ใช้ ส่วน <strong>Document Store</strong> (เช่น MongoDB) จัดเก็บข้อมูลเป็นเอกสารรูปแบบ JSON/BSON ที่มีโครงสร้างกึ่งยืดหยุ่น (Semi-structured) เหมาะกับข้อมูลที่มีรายละเอียดหลากหลายในแต่ละรายการ เช่น แคตตาล็อกสินค้า
                </p>

                <div class="code-window">
                    <div class="code-header">
                        <span class="code-lang">Key-value (Redis)</span>
                        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                            </svg>
                        </button>
                    </div>
                    <pre>SET user:1001:name "สมชาย ใจดี"
GET user:1001:name
EXPIRE user:1001:name 3600</pre>
                </div>

                <div class="code-window">
                    <div class="code-header">
                        <span class="code-lang">Document (MongoDB)</span>
                        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                            </svg>
                        </button>
                    </div>
                    <pre>db.products.insertOne({
    name: "คีย์บอร์ดเกมมิ่ง",
    price: 1290,
    tags: ["electronics", "gaming"],
    spec: { switch: "blue", backlight: true }
});</pre>
                </div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>🛠️ 4. ตัวอย่างการปฏิบัติการทีละขั้นตอน (Step-by-Step Walkthrough)</h3>
                <p>ในบทปฏิบัติการนี้ ผู้เรียนจะสร้างฐานข้อมูลเชิงสัมพันธ์ด้วย MySQL และเปรียบเทียบกับการจัดเก็บข้อมูลแบบ Document ด้วย MongoDB</p>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>สร้างฐานข้อมูลและตารางแบบ Relational ด้วย MySQL</strong>
                        <p>เปิดโปรแกรม MySQL Workbench แล้วรันคำสั่งสร้างฐานข้อมูลและตารางสินค้า:</p>

                        <div class="code-window">
                            <div class="code-header">
                                <span class="code-lang">SQL</span>
                                <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                    </svg>
                                </button>
                            </div>
                            <pre>CREATE DATABASE shop_db;
USE shop_db;

CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0
);

INSERT INTO products (name, price, stock)
VALUES ('คีย์บอร์ดเกมมิ่ง', 1290.00, 25);</pre>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>ทดลองจัดเก็บข้อมูลชุดเดียวกันแบบ Document ด้วย MongoDB</strong>
                        <p>เปิด MongoDB Compass หรือ mongosh แล้วสร้างคอลเลกชันสินค้าในรูปแบบเอกสาร:</p>

                        <div class="code-window">
                            <div class="code-header">
                                <span class="code-lang">mongosh</span>
                                <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                    </svg>
                                </button>
                            </div>
                            <pre>use shop_db

db.products.insertOne({
    name: "คีย์บอร์ดเกมมิ่ง",
    price: 1290,
    stock: 25,
    promotion: { discount: 10, until: "2026-12-31" }
});

db.products.find();</pre>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>วิเคราะห์เปรียบเทียบและสรุปผล</strong>
                        <p>สังเกตว่าตาราง <code class="inline-code">products</code> ใน MySQL ทุกแถวต้องมีคอลัมน์เหมือนกันตามที่ประกาศไว้ (Fixed Schema) แต่เอกสารใน MongoDB แต่ละรายการสามารถมีฟิลด์ <code class="inline-code">promotion</code> เพิ่มเติมได้โดยไม่กระทบรายการอื่น ซึ่งแสดงให้เห็นความยืดหยุ่นของโมเดล Document ที่เหมาะกับสินค้าที่มีรายละเอียดแตกต่างกันในแต่ละชิ้น</p>
                    </div>
                </div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>🧪 5. กรณีศึกษา: การติดตั้งและใช้งาน MongoDB ด้วย Docker บน Windows พร้อมกระบวนการ CRUD</h3>
                <p>
                    กรณีศึกษานี้จำลองรูปแบบการทำงานจริงของนักพัฒนาระบบ โดยรัน MongoDB เป็น Container ด้วย <strong>Docker Compose</strong> แทนการติดตั้งตัวเซิร์ฟเวอร์ลงเครื่องโดยตรง ซึ่งเป็นแนวทางที่นิยมใช้เตรียมฐานข้อมูลไว้สำหรับพัฒนาแอปพลิเคชันด้วย TypeScript ในขั้นตอนถัดไป จากนั้นนักศึกษาจะติดตั้ง <strong>mongosh</strong> บนเครื่อง Windows เพื่อ Remote เข้าไปจัดการข้อมูลใน Container และฝึกปฏิบัติกระบวนการ <strong>CRUD</strong> (Create, Read, Update, Delete) ให้ครบวงจร ก่อนปิดท้ายด้วยการเขียนโปรแกรมภาษา TypeScript อย่างง่ายเพื่อเชื่อมต่อและดึงข้อมูลมาแสดงผล
                </p>

                <div class="key-concept-box">
                    <strong>📖 ตารางเทียบศัพท์ สำหรับผู้ที่เคยเรียน MySQL มาก่อน</strong>
                    <p>เนื่องจากนักศึกษาส่วนใหญ่คุ้นเคยกับคำศัพท์ของฐานข้อมูลเชิงสัมพันธ์ (MySQL) มาก่อนแล้ว ตารางต่อไปนี้เทียบคำศัพท์และวิธีคิดที่ตรงกันระหว่าง MySQL กับ MongoDB เพื่อให้ปรับตัวเข้าใจกรณีศึกษานี้ได้ง่ายขึ้น</p>
                    <table class="grading-table" style="margin-top: 15px;">
                        <tr style="background:#f1f5f9;">
                            <th>คำศัพท์/คำสั่งใน MySQL</th>
                            <th>เทียบเท่าใน MongoDB</th>
                            <th>คำอธิบายเพิ่มเติม</th>
                        </tr>
                        <tr>
                            <td><strong>Database</strong></td>
                            <td><strong>Database</strong></td>
                            <td>ยังคงเป็นที่รวมของ Table/Collection ทั้งหมดเหมือนเดิม</td>
                        </tr>
                        <tr>
                            <td><strong>Table</strong> (ตาราง)</td>
                            <td><strong>Collection</strong> (คอลเลกชัน)</td>
                            <td>กลุ่มของข้อมูลที่เก็บร่วมกัน แต่ไม่บังคับให้ทุกรายการมีโครงสร้างคอลัมน์เหมือนกัน</td>
                        </tr>
                        <tr>
                            <td><strong>Row</strong> (แถว)</td>
                            <td><strong>Document</strong> (เอกสาร)</td>
                            <td>หนึ่งระเบียนข้อมูล จัดเก็บในรูปแบบ JSON/BSON แทนแถวของตาราง</td>
                        </tr>
                        <tr>
                            <td><strong>Column</strong> (คอลัมน์)</td>
                            <td><strong>Field</strong> (ฟิลด์)</td>
                            <td>ชื่อคีย์ภายในเอกสาร แต่ละเอกสารในคอลเลกชันเดียวกันมีฟิลด์ต่างกันได้</td>
                        </tr>
                        <tr>
                            <td><strong>Primary Key</strong></td>
                            <td><code class="inline-code">_id</code></td>
                            <td>MongoDB สร้างฟิลด์ <code class="inline-code">_id</code> ให้อัตโนมัติเป็นค่าไม่ซ้ำกัน (ObjectId) ในทุกเอกสาร</td>
                        </tr>
                        <tr>
                            <td><strong>Foreign Key / JOIN</strong></td>
                            <td>Embedding หรือ <code class="inline-code">$lookup</code></td>
                            <td>นิยมฝังข้อมูลที่เกี่ยวข้องไว้ในเอกสารเดียวกัน (Embed) แทนการ JOIN ข้ามตาราง หรือใช้ <code class="inline-code">$lookup</code> เมื่อจำเป็นต้องอ้างอิงข้ามคอลเลกชัน</td>
                        </tr>
                        <tr>
                            <td>Schema ตายตัว (กำหนดคอลัมน์ล่วงหน้า)</td>
                            <td>Schema-less</td>
                            <td>ไม่บังคับโครงสร้าง เพิ่มฟิลด์ใหม่ในบางเอกสารได้โดยไม่กระทบเอกสารอื่น</td>
                        </tr>
                        <tr>
                            <td><code class="inline-code">CREATE TABLE</code></td>
                            <td><code class="inline-code">db.createCollection()</code></td>
                            <td>สร้างคอลเลกชันใหม่ (หรือเกิดขึ้นอัตโนมัติเมื่อ insert ครั้งแรกก็ได้)</td>
                        </tr>
                        <tr>
                            <td><code class="inline-code">INSERT INTO ... VALUES</code></td>
                            <td><code class="inline-code">insertOne()</code> / <code class="inline-code">insertMany()</code></td>
                            <td>เพิ่มข้อมูล 1 รายการ หรือหลายรายการพร้อมกัน</td>
                        </tr>
                        <tr>
                            <td><code class="inline-code">SELECT * FROM table</code></td>
                            <td><code class="inline-code">db.collection.find()</code></td>
                            <td>ดึงข้อมูลทั้งหมดในคอลเลกชัน</td>
                        </tr>
                        <tr>
                            <td><code class="inline-code">SELECT ... WHERE condition</code></td>
                            <td><code class="inline-code">db.collection.find({ condition })</code></td>
                            <td>ดึงข้อมูลแบบมีเงื่อนไข โดยส่งเงื่อนไขเป็นอ็อบเจกต์แทนประโยค WHERE</td>
                        </tr>
                        <tr>
                            <td><code class="inline-code">UPDATE ... SET ... WHERE</code></td>
                            <td><code class="inline-code">updateOne()</code> / <code class="inline-code">updateMany()</code> กับ <code class="inline-code">$set</code></td>
                            <td>แก้ไขค่าของฟิลด์ในเอกสารที่ตรงเงื่อนไข</td>
                        </tr>
                        <tr>
                            <td><code class="inline-code">DELETE FROM ... WHERE</code></td>
                            <td><code class="inline-code">deleteOne()</code> / <code class="inline-code">deleteMany()</code></td>
                            <td>ลบเอกสารที่ตรงเงื่อนไข 1 รายการ หรือหลายรายการ</td>
                        </tr>
                        <tr>
                            <td><code class="inline-code">ALTER TABLE</code> (เพิ่ม/แก้คอลัมน์)</td>
                            <td>ไม่จำเป็น</td>
                            <td>เพิ่มฟิลด์ใหม่ในเอกสารที่ต้องการได้โดยตรง โดยไม่ต้องแก้โครงสร้างคอลเลกชันหรือกระทบเอกสารอื่น</td>
                        </tr>
                        <tr>
                            <td><code class="inline-code">CREATE INDEX</code></td>
                            <td><code class="inline-code">db.collection.createIndex()</code></td>
                            <td>สร้างดัชนีเพื่อเร่งความเร็วการค้นหา ใช้แนวคิดเดียวกับ Index ของ MySQL</td>
                        </tr>
                        <tr>
                            <td><code class="inline-code">START TRANSACTION / COMMIT</code></td>
                            <td>Multi-document Transaction</td>
                            <td>รองรับเช่นกัน แต่ต้องตั้งค่าเซิร์ฟเวอร์เป็น Replica Set ก่อนจึงจะใช้งานได้</td>
                        </tr>
                    </table>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>ติดตั้ง Docker Desktop และสร้าง MongoDB ด้วย Docker Compose</strong>
                        <ol style="margin-left: 20px;">
                            <li>ดาวน์โหลดและติดตั้ง <strong>Docker Desktop for Windows</strong> จากเว็บไซต์ทางการ <code class="inline-code">docker.com/products/docker-desktop</code> (ตัวติดตั้งจะแนะนำให้เปิดใช้งาน WSL2 ซึ่งจำเป็นสำหรับ Docker บน Windows)</li>
                            <li>เปิดโปรแกรม Docker Desktop ทิ้งไว้จนสถานะเป็น <strong>Running</strong> แล้วตรวจสอบเวอร์ชันด้วย PowerShell</li>
                        </ol>

                        <div class="code-window">
                            <div class="code-header">
                                <span class="code-lang">PowerShell</span>
                                <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                    </svg>
                                </button>
                            </div>
                            <pre>docker --version
docker compose version</pre>
                        </div>

                        <p>สร้างโฟลเดอร์โปรเจกต์ เช่น <code class="inline-code">mongo-ts-demo</code> แล้วสร้างไฟล์ชื่อ <code class="inline-code">docker-compose.yml</code> ไว้ในโฟลเดอร์นั้น เพื่อกำหนดให้ Docker ดึง MongoDB มารันเป็น Container ให้อัตโนมัติ:</p>
                        <div class="code-window">
                            <div class="code-header">
                                <span class="code-lang">docker-compose.yml</span>
                                <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                    </svg>
                                </button>
                            </div>
                            <pre>services:
  mongodb:
    image: mongo:7
    container_name: school-mongo
    restart: unless-stopped
    ports:
      - "27017:27017"
    volumes:
      - mongo-data:/data/db

volumes:
  mongo-data:</pre>
                        </div>

                        <p>อธิบายแต่ละส่วนของไฟล์:</p>
                        <ul style="margin-left: 20px;">
                            <li><code class="inline-code">image: mongo:7</code> — ดึง Image ของ MongoDB เวอร์ชัน 7 จาก Docker Hub มารันเป็น Container โดยไม่ต้องติดตั้งตัวเซิร์ฟเวอร์ลงเครื่อง Windows โดยตรง</li>
                            <li><code class="inline-code">ports: "27017:27017"</code> — เปิด Port 27017 ของเครื่อง Windows (ตัวเลขด้านซ้าย) ให้เชื่อมต่อทะลุเข้าไปยัง Port 27017 ภายใน Container (ตัวเลขด้านขวา) ซึ่งเป็น Port มาตรฐานที่ MongoDB ใช้รับการเชื่อมต่อ</li>
                            <li><code class="inline-code">volumes: mongo-data:/data/db</code> — เก็บไฟล์ข้อมูลจริงไว้ใน Docker Volume ชื่อ <code class="inline-code">mongo-data</code> เพื่อให้ข้อมูลยังอยู่ครบแม้จะลบหรือสร้าง Container ขึ้นมาใหม่</li>
                        </ul>

                        <p>สั่งให้ Container เริ่มทำงานด้วยคำสั่งต่อไปนี้ภายในโฟลเดอร์ที่มีไฟล์ <code class="inline-code">docker-compose.yml</code>:</p>
                        <div class="code-window">
                            <div class="code-header">
                                <span class="code-lang">PowerShell</span>
                                <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                    </svg>
                                </button>
                            </div>
                            <pre>docker compose up -d
docker compose ps</pre>
                        </div>
                        <p>คำสั่ง <code class="inline-code">docker compose ps</code> ใช้ตรวจสอบว่า Container ชื่อ <code class="inline-code">school-mongo</code> มีสถานะ Up และพร้อมรับการเชื่อมต่อแล้ว</p>
                        <p style="font-size:0.9rem; color:#64748b;">💡 หมายเหตุ: ในสถานการณ์ใช้งานจริงควรกำหนดชื่อผู้ใช้และรหัสผ่านให้ MongoDB ผ่านตัวแปรแวดล้อม <code class="inline-code">MONGO_INITDB_ROOT_USERNAME</code> และ <code class="inline-code">MONGO_INITDB_ROOT_PASSWORD</code> ใน docker-compose.yml เพื่อความปลอดภัย แต่กรณีศึกษานี้ละการตั้งรหัสผ่านไว้ก่อน เพื่อให้ขั้นตอนถัดไปไม่ซับซ้อนเกินไป</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>ติดตั้งและใช้งาน mongosh บน Windows เพื่อ Remote เข้าไปยัง MongoDB ใน Docker</strong>
                        <p>เนื่องจาก MongoDB ในขั้นตอนที่แล้วรันอยู่ <em>ภายใน Container</em> ไม่ได้ติดตั้งลงเครื่อง Windows ตรง ๆ นักศึกษาจึงต้องติดตั้งโปรแกรม <strong>mongosh</strong> (MongoDB Shell) แยกไว้บนเครื่อง Windows เพื่อใช้เป็นเครื่องมือ Remote เข้าไปสั่งงานฐานข้อมูลที่อยู่ใน Container</p>
                        <p>ติดตั้งผ่าน winget (มีมาพร้อม Windows 10/11 รุ่นใหม่):</p>
                        <div class="code-window">
                            <div class="code-header">
                                <span class="code-lang">PowerShell</span>
                                <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                    </svg>
                                </button>
                            </div>
                            <pre>winget install MongoDB.Shell</pre>
                        </div>
                        <p>หากไม่สะดวกใช้ winget สามารถดาวน์โหลดตัวติดตั้ง mongosh แบบ .msi ได้จาก <code class="inline-code">mongodb.com/try/download/shell</code> โดยตรง จากนั้นตรวจสอบว่าติดตั้งสำเร็จ:</p>
                        <div class="code-window">
                            <div class="code-header">
                                <span class="code-lang">PowerShell</span>
                                <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                    </svg>
                                </button>
                            </div>
                            <pre>mongosh --version</pre>
                        </div>

                        <p>จากนั้น Remote จากเครื่อง Windows เข้าไปยัง MongoDB ที่รันอยู่ใน Container ผ่าน Port 27017 ที่เปิดไว้ในขั้นตอนที่ 1:</p>
                        <div class="code-window">
                            <div class="code-header">
                                <span class="code-lang">PowerShell</span>
                                <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                    </svg>
                                </button>
                            </div>
                            <pre>mongosh "mongodb://localhost:27017"</pre>
                        </div>

                        <p>ที่เรียกขั้นตอนนี้ว่า <strong>"Remote"</strong> เพราะโปรแกรม mongosh ทำงานอยู่บนเครื่อง Windows โดยตรง ขณะที่ตัวเซิร์ฟเวอร์ MongoDB ทำงานแยกอยู่อีกสภาพแวดล้อมหนึ่งคือภายใน Container โดยทั้งสองฝั่งสื่อสารกันผ่านเครือข่าย TCP/IP ที่ Port 27017 — เป็นรูปแบบเดียวกับการเชื่อมต่อไปยังเซิร์ฟเวอร์ฐานข้อมูลบน Production จริง เพียงเปลี่ยนจาก <code class="inline-code">localhost</code> เป็นหมายเลข IP หรือชื่อโดเมนของเซิร์ฟเวอร์ปลายทาง เช่น <code class="inline-code">mongosh "mongodb://192.168.1.50:27017"</code></p>

                        <p>เพื่อเทียบความแตกต่าง ลองสังเกตว่ายังสามารถเข้าไปใช้งาน mongosh จาก<strong>ภายใน Container เอง</strong>ได้โดยตรงโดยไม่ผ่านเครือข่าย ด้วยคำสั่ง:</p>
                        <div class="code-window">
                            <div class="code-header">
                                <span class="code-lang">PowerShell</span>
                                <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                    </svg>
                                </button>
                            </div>
                            <pre>docker exec -it school-mongo mongosh</pre>
                        </div>
                        <p style="font-size:0.9rem; color:#64748b;">💡 ความต่าง: คำสั่งข้างบนรันคำสั่ง mongosh <em>ที่ติดตั้งอยู่ในตัว Image ของ Container</em> ส่วนคำสั่งก่อนหน้า (<code class="inline-code">mongosh "mongodb://localhost:27017"</code>) รัน mongosh <em>ที่ติดตั้งบนเครื่อง Windows</em> แล้ว Remote ผ่านเครือข่ายเข้าไป ซึ่งเป็นวิธีที่ใกล้เคียงกับการทำงานจริงมากกว่า เพราะเครื่องพัฒนาแอปพลิเคชันมักไม่ใช่เครื่องเดียวกับเซิร์ฟเวอร์ฐานข้อมูล</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>สร้างฐานข้อมูลและคอลเลกชัน (Create Database &amp; Collection)</strong>
                        <p>ใน MongoDB คำว่า <strong>ตาราง</strong> ของฐานข้อมูลเชิงสัมพันธ์เทียบได้กับ <strong>Collection</strong> คำสั่ง <code class="inline-code">use</code> จะสลับไปยังฐานข้อมูลที่ระบุ และ MongoDB จะสร้างฐานข้อมูลนั้นจริงก็ต่อเมื่อมีการบันทึกข้อมูลอย่างน้อย 1 รายการ</p>
                        <div class="code-window">
                            <div class="code-header">
                                <span class="code-lang">mongosh</span>
                                <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                    </svg>
                                </button>
                            </div>
                            <pre>use school_db

db.createCollection("students")
show collections</pre>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>นำข้อมูลเข้า 1 รายการ และหลายรายการ (Create)</strong>
                        <p>ใช้ <code class="inline-code">insertOne()</code> สำหรับข้อมูล 1 รายการ และ <code class="inline-code">insertMany()</code> สำหรับข้อมูลหลายรายการพร้อมกัน:</p>
                        <div class="code-window">
                            <div class="code-header">
                                <span class="code-lang">mongosh</span>
                                <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                    </svg>
                                </button>
                            </div>
                            <pre>// เพิ่มข้อมูล 1 รายการ
db.students.insertOne({
    student_id: "6401",
    name: "สมหญิง ขยันเรียน",
    major: "เทคโนโลยีสารสนเทศ",
    gpa: 3.75
});

// เพิ่มข้อมูลหลายรายการพร้อมกัน
db.students.insertMany([
    { student_id: "6402", name: "วรากร ตั้งใจดี", major: "เทคโนโลยีสารสนเทศ", gpa: 3.20 },
    { student_id: "6403", name: "ปิยะดา เรียนเก่ง", major: "คอมพิวเตอร์ธุรกิจ", gpa: 2.95 },
    { student_id: "6404", name: "ธนกร สู้งาน", major: "เทคโนโลยีสารสนเทศ", gpa: 3.50 }
]);</pre>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>ค้นหาข้อมูลทั้งหมด และค้นหาแบบมีเงื่อนไข (Read)</strong>
                        <div class="code-window">
                            <div class="code-header">
                                <span class="code-lang">mongosh</span>
                                <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                    </svg>
                                </button>
                            </div>
                            <pre>// ค้นหาข้อมูลทั้งหมดในคอลเลกชัน
db.students.find();

// ค้นหาแบบมีเงื่อนไข: เฉพาะสาขาเทคโนโลยีสารสนเทศ
db.students.find({ major: "เทคโนโลยีสารสนเทศ" });

// ค้นหาแบบมีเงื่อนไข: เกรดเฉลี่ยตั้งแต่ 3.0 ขึ้นไป
db.students.find({ gpa: { $gte: 3.0 } });</pre>
                        </div>

                        <p><code class="inline-code">$gte</code> คือ <strong>Query Operator</strong> (ตัวดำเนินการสำหรับตั้งเงื่อนไขค้นหา) ย่อมาจาก "greater than or equal" แปลว่า <strong>"มากกว่าหรือเท่ากับ"</strong> คำสั่งข้างบนจึงหมายถึง ค้นหาเฉพาะนักศึกษาที่มี <code class="inline-code">gpa</code> ตั้งแต่ 3.0 ขึ้นไป MongoDB มี Query Operator กลุ่มเปรียบเทียบอยู่หลายตัว เทียบกับเครื่องหมายที่ใช้ใน SQL ได้ดังนี้:</p>
                        <table class="grading-table" style="margin-top: 10px;">
                            <tr style="background:#f1f5f9;">
                                <th>Operator ใน MongoDB</th>
                                <th>ความหมาย</th>
                                <th>เทียบเท่าใน SQL</th>
                            </tr>
                            <tr>
                                <td><code class="inline-code">$eq</code></td>
                                <td>เท่ากับ</td>
                                <td><code class="inline-code">=</code></td>
                            </tr>
                            <tr>
                                <td><code class="inline-code">$ne</code></td>
                                <td>ไม่เท่ากับ</td>
                                <td><code class="inline-code">!=</code></td>
                            </tr>
                            <tr>
                                <td><code class="inline-code">$gt</code></td>
                                <td>มากกว่า</td>
                                <td><code class="inline-code">&gt;</code></td>
                            </tr>
                            <tr>
                                <td><code class="inline-code">$gte</code></td>
                                <td>มากกว่าหรือเท่ากับ</td>
                                <td><code class="inline-code">&gt;=</code></td>
                            </tr>
                            <tr>
                                <td><code class="inline-code">$lt</code></td>
                                <td>น้อยกว่า</td>
                                <td><code class="inline-code">&lt;</code></td>
                            </tr>
                            <tr>
                                <td><code class="inline-code">$lte</code></td>
                                <td>น้อยกว่าหรือเท่ากับ</td>
                                <td><code class="inline-code">&lt;=</code></td>
                            </tr>
                        </table>
                        <p style="font-size:0.9rem; color:#64748b;">💡 สังเกตว่า Operator ของ MongoDB ทุกตัวต้องเขียนเป็นข้อความในเครื่องหมายคำพูดและขึ้นต้นด้วย <code class="inline-code">$</code> เสมอ เพราะในรูปแบบ JSON/BSON ไม่มีสัญลักษณ์ <code class="inline-code">&gt;</code> <code class="inline-code">&lt;</code> ให้ใช้เหมือน SQL จึงต้องใช้ชื่อ Operator แทน</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>แก้ไขข้อมูล และลบข้อมูล (Update &amp; Delete)</strong>
                        <div class="code-window">
                            <div class="code-header">
                                <span class="code-lang">mongosh</span>
                                <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                    </svg>
                                </button>
                            </div>
                            <pre>// แก้ไขข้อมูลรายการเดียว
db.students.updateOne(
    { student_id: "6402" },
    { $set: { gpa: 3.40 } }
);

// แก้ไขข้อมูลหลายรายการที่ตรงเงื่อนไข
db.students.updateMany(
    { major: "เทคโนโลยีสารสนเทศ" },
    { $set: { status: "active" } }
);

// ลบข้อมูลรายการเดียว
db.students.deleteOne({ student_id: "6404" });

// ลบข้อมูลหลายรายการที่ตรงเงื่อนไข
db.students.deleteMany({ gpa: { $lt: 2.0 } });</pre>
                        </div>

                        <p><code class="inline-code">$set</code> คือ <strong>Update Operator</strong> (ตัวดำเนินการสำหรับแก้ไขข้อมูล) ใช้บอกว่า "กำหนดค่าใหม่" ให้เฉพาะฟิลด์ที่ระบุไว้เท่านั้น ฟิลด์อื่น ๆ ในเอกสารจะไม่ถูกแก้ไข เช่น <code class="inline-code">{ $set: { gpa: 3.40 } }</code> แก้ไขเฉพาะฟิลด์ <code class="inline-code">gpa</code> ส่วนฟิลด์ <code class="inline-code">name</code>, <code class="inline-code">major</code> ยังคงเดิม <strong style="color:#b45309;">ข้อควรระวัง:</strong> ถ้าไม่ใส่ <code class="inline-code">$set</code> แล้วส่ง <code class="inline-code">{ gpa: 3.40 }</code> เข้าไปตรง ๆ MongoDB จะเข้าใจว่าต้องการ<strong>แทนที่เอกสารทั้งอัน</strong>ด้วยข้อมูลใหม่นี้ ทำให้ฟิลด์อื่นที่ไม่ได้ระบุหายไปทั้งหมด</p>

                        <p>ส่วน <code class="inline-code">$lt</code> ในคำสั่งลบคือ Query Operator ตัวเดียวกับที่อธิบายไว้ในขั้นตอนที่ 5 ("น้อยกว่า" ตรงข้ามกับ <code class="inline-code">$gte</code>) คำสั่ง <code class="inline-code">db.students.deleteMany({ gpa: { $lt: 2.0 } })</code> จึงหมายถึง ลบนักศึกษาทุกคนที่มี <code class="inline-code">gpa</code> ต่ำกว่า 2.0 ทิ้งไปทั้งหมด</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>แสดงผลข้อมูลด้วยภาษา TypeScript อย่างง่ายเบื้องต้น</strong>
                        <p>ติดตั้งไลบรารีที่จำเป็นสำหรับเชื่อมต่อ MongoDB จาก Node.js ด้วย TypeScript:</p>
                        <div class="code-window">
                            <div class="code-header">
                                <span class="code-lang">PowerShell</span>
                                <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                    </svg>
                                </button>
                            </div>
                            <pre>mkdir mongo-ts-demo
cd mongo-ts-demo
npm init -y
npm install mongodb

# เลือกติดตั้งตัวใดตัวหนึ่งสำหรับใช้รันไฟล์ TypeScript (ไม่ต้องติดตั้งทั้งสองตัว)
npm install -D typescript tsx @types/node
# หรือ
npm install -D typescript ts-node @types/node</pre>
                        </div>

                        <p><strong>tsx กับ ts-node ต่างกันอย่างไร:</strong> ทั้งสองเป็นโปรแกรมที่ใช้รันไฟล์ TypeScript โดยไม่ต้องสั่ง compile เป็น JavaScript ก่อนด้วยมือ แต่ทำงานภายในต่างกัน และส่งผลต่อความเสถียรต่างกันดังนี้ บทเรียนนี้เลือกใช้ <code class="inline-code">tsx</code> เป็นค่าเริ่มต้น เพราะทดสอบแล้วทำงานได้เสถียรกว่าบน Node.js เวอร์ชันใหม่ แต่ยังแสดงวิธีติดตั้ง <code class="inline-code">ts-node</code> ไว้เป็นตัวเลือกเผื่อนักศึกษาต้องใช้ในโปรเจกต์อื่นที่กำหนดให้ใช้ ts-node โดยเฉพาะ:</p>
                        <table class="grading-table" style="margin-top: 10px;">
                            <tr style="background:#f1f5f9;">
                                <th>หัวข้อ</th>
                                <th>ts-node</th>
                                <th>tsx</th>
                            </tr>
                            <tr>
                                <td>หลักการทำงาน</td>
                                <td>เรียกใช้ TypeScript Compiler (<code class="inline-code">tsc</code>) ของจริง ตรวจสอบ Type อย่างเข้มงวดก่อนรัน</td>
                                <td>ใช้ esbuild แปลง (transpile) โค้ดอย่างรวดเร็ว โดยไม่ตรวจ Type อย่างเข้มงวด</td>
                            </tr>
                            <tr>
                                <td>ความเร็ว</td>
                                <td>ช้ากว่า เพราะต้องผ่านขั้นตอนตรวจสอบ Type เต็มรูปแบบ</td>
                                <td>เร็วกว่ามาก เหมาะกับการรันทดสอบบ่อย ๆ</td>
                            </tr>
                            <tr>
                                <td>การตั้งค่า</td>
                                <td>มักต้องมีไฟล์ <code class="inline-code">tsconfig.json</code> และปรับแต่งเพิ่มเติม</td>
                                <td>รันได้ทันทีแม้ไม่มี <code class="inline-code">tsconfig.json</code></td>
                            </tr>
                            <tr>
                                <td>ความเข้ากันได้</td>
                                <td>พบปัญหากับ Node.js/TypeScript บางเวอร์ชันใหม่ ๆ (ดังที่พบ Error <code class="inline-code">Cannot read properties of undefined (reading 'fileExists')</code> ในกรณีศึกษานี้)</td>
                                <td>รองรับ Node.js เวอร์ชันใหม่ได้ดีกว่าและมีปัญหาลักษณะนี้น้อยกว่า</td>
                            </tr>
                            <tr>
                                <td>เหมาะกับ</td>
                                <td>โปรเจกต์ขนาดใหญ่ที่ต้องการให้ตรวจสอบ Type ความถูกต้องอย่างเข้มงวดระหว่างพัฒนา</td>
                                <td>งานทดสอบ/สาธิตที่ต้องการความรวดเร็วและไม่ยุ่งยาก เช่นกรณีศึกษานี้</td>
                            </tr>
                        </table>

                        <p>สร้างไฟล์ <code class="inline-code">app.ts</code> เพื่อเชื่อมต่อฐานข้อมูลและดึงรายชื่อนักศึกษามาแสดงผล:</p>
                        <div class="code-window">
                            <div class="code-header">
                                <span class="code-lang">TypeScript</span>
                                <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                    </svg>
                                </button>
                            </div>
                            <pre>import { MongoClient } from "mongodb";

// กำหนดโครงสร้างข้อมูล (Type) ให้ตรงกับเอกสารใน MongoDB
interface Student {
    student_id: string;
    name: string;
    major: string;
    gpa: number;
}

async function main() {
    const client = new MongoClient("mongodb://127.0.0.1:27017");
    await client.connect();

    const db = client.db("school_db");
    const students = db.collection&lt;Student&gt;("students");

    const allStudents = await students.find().toArray();

    console.log("รายชื่อนักศึกษาทั้งหมด:");
    console.table(allStudents);

    await client.close();
}

main().catch(console.error);</pre>
                        </div>

                        <p>สังเกตว่า Connection String ใช้ <code class="inline-code">127.0.0.1</code> แทน <code class="inline-code">localhost</code> ที่เคยใช้ตอนทดสอบด้วย mongosh ในขั้นตอนที่ 2 — ทั้งสองคำโดยหลักการแล้วหมายถึงเครื่องเดียวกัน แต่ต่างกันที่ขั้นตอนการแปลงชื่อ:</p>
                        <ul style="margin-left: 20px;">
                            <li><code class="inline-code">localhost</code> เป็น<strong>ชื่อ</strong> (hostname) ที่ต้องผ่านการ "แปลงชื่อเป็นที่อยู่ IP" (DNS resolution) ก่อนเชื่อมต่อจริง บน Windows บางเครื่อง Node.js จะแปลงชื่อนี้เป็นที่อยู่ IPv6 (<code class="inline-code">::1</code>) ก่อนที่อยู่ IPv4 (<code class="inline-code">127.0.0.1</code>) โดยอัตโนมัติ</li>
                            <li><code class="inline-code">127.0.0.1</code> เป็น<strong>ที่อยู่ IPv4 ของเครื่องตัวเอง</strong>อยู่แล้วตรง ๆ ไม่ต้องแปลงชื่อใด ๆ เพิ่ม</li>
                        </ul>
                        <p>ปัญหาคือพอร์ต 27017 ที่ Docker Desktop เปิดให้ (ตามขั้นตอนที่ 1) รับการเชื่อมต่อผ่าน IPv4 เป็นหลัก ถ้าโปรแกรม TypeScript ถูก Node.js สั่งให้เชื่อมผ่าน IPv6 (<code class="inline-code">::1</code>) ก่อน การเชื่อมต่อฝั่งนั้นจะไม่มีใครตอบรับ และ MongoDB Driver จะรอจนครบเวลา (Timeout) แล้วแสดง Error <code class="inline-code">MongoServerSelectionError: Server selection timed out</code> ออกมาแทน การระบุ <code class="inline-code">127.0.0.1</code> ตรง ๆ จึงตัดปัญหานี้ทิ้งไปทั้งหมด เพราะไม่มีขั้นตอนแปลงชื่อให้ผิดพลาดได้อีก</p>
                        <p style="font-size:0.9rem; color:#64748b;">💡 ข้อสังเกต: ปัญหานี้มักไม่เกิดกับ mongosh ในขั้นตอนที่ 2 เพราะ mongosh มีวิธีจัดการการเชื่อมต่อที่ต่างจาก Driver ของ Node.js แต่ถ้าพบปัญหาคล้ายกันตอนใช้ mongosh ก็ใช้วิธีแก้เดียวกันได้ คือเปลี่ยน <code class="inline-code">localhost</code> เป็น <code class="inline-code">127.0.0.1</code> ใน Connection String</p>

                        <p>สั่งรันโปรแกรมด้วยคำสั่ง (เลือกตามที่ติดตั้งไว้ในขั้นตอนก่อนหน้า):</p>
                        <div class="code-window">
                            <div class="code-header">
                                <span class="code-lang">PowerShell</span>
                                <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                    </svg>
                                </button>
                            </div>
                            <pre>npx tsx app.ts
# หรือถ้าเลือกติดตั้ง ts-node ไว้
npx ts-node app.ts</pre>
                        </div>

                        <p><strong>หลังรันคำสั่งนี้ไม่ต้องทำอะไรเพิ่ม</strong> โปรแกรมจะเชื่อมต่อฐานข้อมูล ดึงข้อมูล และแสดงผลลัพธ์กลับมาที่หน้าต่าง Terminal เดิมทันที (ไม่ต้องเปิดเบราว์เซอร์หรือไปเปิดโปรแกรมอื่น) เพียงรอสักครู่จนขึ้นข้อความแล้วอ่านผลที่ปรากฏบนหน้าจอได้เลย สิ่งที่ควรเห็นมีลักษณะประมาณนี้ (จัดรูปแบบจริงอาจต่างกันเล็กน้อยตาม Terminal ของแต่ละเครื่อง):</p>
                        <div class="code-window">
                            <div class="code-header">
                                <span class="code-lang">ผลลัพธ์ที่คาดว่าจะเห็น</span>
                                <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                    </svg>
                                </button>
                            </div>
                            <pre>รายชื่อนักศึกษาทั้งหมด:
┌─────────┬────────────┬──────────────────────┬──────┬──────────┐
│ (index) │ student_id │ name                 │ gpa  │ status   │
├─────────┼────────────┼──────────────────────┼──────┼──────────┤
│    0    │   '6401'   │ 'สมหญิง ขยันเรียน'    │ 3.75 │ 'active' │
│    1    │   '6402'   │ 'วรากร ตั้งใจดี'      │ 3.4  │ 'active' │
│    2    │   '6403'   │ 'ปิยะดา เรียนเก่ง'    │ 2.95 │          │
└─────────┴────────────┴──────────────────────┴──────┴──────────┘</pre>
                        </div>
                        <p>วิธีอ่านผล: จะเหลือนักศึกษาเพียง 3 คน (6401, 6402, 6403) เพราะ 6404 ถูกลบไปด้วย <code class="inline-code">deleteOne()</code> ในขั้นตอนที่ 6 ส่วนคอลัมน์ <code class="inline-code">gpa</code> ของ 6402 เปลี่ยนจาก 3.20 เป็น 3.40 ตามที่แก้ไขด้วย <code class="inline-code">updateOne()</code> และมีคอลัมน์ <code class="inline-code">status</code> เป็น <code class="inline-code">'active'</code> เฉพาะแถวที่สาขาเป็นเทคโนโลยีสารสนเทศ (ตรงกับที่ <code class="inline-code">updateMany()</code> เพิ่มฟิลด์นี้ให้) ส่วน 6403 ไม่มีค่าในคอลัมน์นี้เพราะไม่ตรงเงื่อนไข ซึ่งแสดงให้เห็นว่าโปรแกรมภาษาใดก็ตามสามารถเชื่อมต่อและทำงานร่วมกับฐานข้อมูล MongoDB ได้ผ่านไดรเวอร์ (Driver) ของภาษานั้น ๆ</p>

                        <div class="error-alert-box">
                            <span class="error-title">⚠️ เจอเออเรอร์ "MongoServerSelectionError: Server selection timed out after 30000 ms" หรือไม่?</span>
                            <p>แปลว่าโปรแกรม TypeScript พยายามเชื่อมต่อ <code class="inline-code">mongodb://localhost:27017</code> แล้ว<strong>ไม่มี MongoDB ตอบกลับเลยภายใน 30 วินาที</strong> ไม่ใช่เออเรอร์ที่เกิดจากโค้ดผิด แต่เกิดจากปลายทางเชื่อมต่อไม่ติด ให้ตรวจสอบตามลำดับนี้:</p>
                            <ol style="margin-left: 20px;">
                                <li><strong>ตรวจสอบก่อนว่า Container MongoDB ยังทำงานอยู่หรือไม่</strong> เปิด PowerShell แล้วสั่ง <code class="inline-code">docker ps</code> ถ้าไม่เห็นรายการ <code class="inline-code">school-mongo</code> ในผลลัพธ์ แสดงว่า Container หยุดทำงานไปแล้ว (เช่น ปิดเครื่อง/ปิด Docker Desktop ไปตั้งแต่ขั้นตอนที่ 1) ให้กลับไปที่โฟลเดอร์ที่มีไฟล์ <code class="inline-code">docker-compose.yml</code> แล้วสั่ง <code class="inline-code">docker compose up -d</code> ใหม่อีกครั้ง</li>
                                <li><strong>ทดสอบด้วย mongosh ก่อนเสมอ</strong> ลองสั่ง <code class="inline-code">mongosh "mongodb://localhost:27017"</code> ตามขั้นตอนที่ 2 ถ้า mongosh เชื่อมต่อไม่ติดเหมือนกัน แสดงว่าปัญหาอยู่ที่ Container/Docker ไม่ใช่โค้ด TypeScript ให้แก้ตามข้อ 1 ก่อน</li>
                                <li><strong>ถ้า mongosh เชื่อมต่อได้ปกติ แต่โปรแกรม TypeScript ยัง Error</strong> โค้ดตัวอย่าง <code class="inline-code">app.ts</code> ด้านบนใช้ <code class="inline-code">127.0.0.1</code> แทน <code class="inline-code">localhost</code> ไว้อยู่แล้วเพื่อป้องกันปัญหานี้ (ดูคำอธิบายเหตุผลใต้โค้ดด้านบน) ให้ตรวจสอบว่าไฟล์ของนักศึกษาพิมพ์ตรงกับตัวอย่างหรือไม่ ถ้ายังพิมพ์เป็น <code class="inline-code">"mongodb://localhost:27017"</code> อยู่ ให้แก้เป็น <code class="inline-code">"mongodb://127.0.0.1:27017"</code> แล้วรันใหม่</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 6. งานที่มอบหมายและเกณฑ์การประเมินผล (Assignment)</h3>
                <p><strong>ใบงานที่ 1: วิเคราะห์และเลือกรูปแบบการจัดเก็บข้อมูล</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong></p>
                <ul style="margin-left: 20px;">
                    <li>กำหนดกรณีศึกษาระบบงาน 2 ระบบ (เช่น ระบบทะเบียนประวัตินักเรียน และระบบแคชข้อมูลหน้าเว็บไซต์) ให้ผู้เรียนวิเคราะห์ว่าควรใช้ฐานข้อมูลแบบ Relational, Key-value หรือ Document</li>
                    <li>สร้างตารางหรือคอลเลกชันตัวอย่างอย่างน้อย 1 ชุด พร้อมข้อมูลจำลองไม่น้อยกว่า 3 แถว/เอกสาร ตามรูปแบบที่เลือกไว้</li>
                    <li>เขียนสรุปเหตุผลประกอบการเลือกใช้เทคโนโลยีแต่ละกรณี พร้อมแคปเจอร์หน้าจอผลการรันคำสั่งส่งในระบบควบคุมห้องเรียน</li>
                </ul>

                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 5 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• ความถูกต้องในการจำแนกและเลือกใช้รูปแบบการจัดเก็บข้อมูล (2 คะแนน)</li>
                    <li>• ความสำเร็จในการสร้างตาราง/คอลเลกชันโดยไม่มี Error ค้าง (1 คะแนน)</li>
                    <li>• ความสมเหตุสมผลของคำอธิบายเหตุผลประกอบการเลือกใช้ (1 คะแนน)</li>
                    <li>• ความตรงต่อเวลาและความเป็นระเบียบของไฟล์งาน (1 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js"></script>
</body>

</html>
