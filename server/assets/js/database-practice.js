/* หน่วยที่ 9: แบบฝึก 3 ชุด — สิทธิ์ของบัญชี, ด่านการเชื่อมต่อ, เลือกวิธีสำรองและกู้คืน */
(function () {
  "use strict";
  const { el, frame, bar, button, say, quizBox } = window.PracticeKit;

  const priv = document.getElementById("priv-practice");
  if (priv) {
    const USERS = [
      ["root (sudo)", () => [true, "root ทำได้ทุกอย่าง จึงไม่ควรให้แอปใช้"]],
      ["shop_app@localhost", (q) => q === 0 || q === 1 ? [true, "ได้รับ SELECT, INSERT, UPDATE, DELETE บน shop"] : q === 2 ? [false, "ERROR 1142: DROP command denied แม้แอปถูกเจาะ ผู้โจมตีก็ลบตารางไม่ได้ (แต่ยังลบแถวข้อมูลได้ จึงต้องมีข้อมูลสำรอง)"] : [false, "ERROR 1044: Access denied ... to database 'mysql'"]],
      ["shop_report@192.168.10.%", (q) => q === 0 ? [true, "ได้รับ SELECT เท่านั้น เพียงพอสำหรับทำรายงาน"] : q === 3 ? [false, "ไม่มีสิทธิ์ในฐานข้อมูล mysql"] : [false, "อ่านได้อย่างเดียว"]]
    ];
    const SQL = ["SELECT * FROM shop.orders", "INSERT INTO shop.orders ...", "DROP TABLE shop.orders", "SELECT * FROM mysql.user"];
    let u = 1, q = null;
    const draw = () => {
      const body = el("div", "padding:12px;"), a = el("div", "display:flex; flex-wrap:wrap; gap:8px;"), b = el("div", "display:flex; flex-wrap:wrap; gap:8px; margin-top:10px;");
      USERS.forEach(([n], i) => a.append(button(n, () => { u = i; draw(); }, u === i)));
      SQL.forEach((s, i) => b.append(button(s, () => { q = i; draw(); }, q === i)));
      body.append(el("div", "font-weight:600; margin-bottom:6px;", "1. เลือกบัญชี"), a, el("div", "font-weight:600; margin-top:12px;", "2. เลือกคำสั่ง"), b);
      const res = q === null ? null : USERS[u][1](q);
      priv.replaceChildren(bar("บัญชีนี้ทำอะไรได้บ้าง"), body, res ? say((res[0] ? "✓ ทำได้: " : "✗ ทำไม่ได้: ") + res[1], res[0] ? "ok" : "bad") : say("ทายก่อนว่าทำได้หรือไม่ แล้วเลือกคำสั่ง", "info"));
    };
    frame(priv); draw();
  }

  const gate = document.getElementById("gate-practice");
  if (gate) quizBox(gate, ["Firewall", "bind / listen", "กฎยืนยันตัวตน", "สิทธิ์ในฐานข้อมูล"], [
    ["$psql: connection to server at \"server01.vecskill.ovec\", port 5432 failed: timeout expired", 0, "ไม่มีคำตอบเลย แพ็กเก็ตถูกทิ้งก่อนถึงบริการ ตรวจ sudo ufw status numbered"],
    ["$ERROR 2002 (HY000): Can't connect to server on 'server01.vecskill.ovec' (115)\n\nss บน server01: 127.0.0.1:3306", 1, "ถึงเครื่องแล้วแต่ไม่มีใครรอรับที่ 192.168.10.10 ตรวจ bind-address"],
    ["$FATAL: no pg_hba.conf entry for host \"192.168.10.50\", user \"stock_app\", database \"stock\"", 2, "PostgreSQL รับสายแล้วแต่ไม่มีกฎให้บัญชีนี้จากเครื่องนี้ ตรวจ pg_hba.conf"],
    ["$ERROR: permission denied for table products", 3, "เข้าฐานข้อมูลได้แล้ว ขาดเพียง GRANT SELECT บนตาราง"]
  ]);

  const back = document.getElementById("backup-practice");
  if (back) quizBox(back, ["ใช้ได้", "เสี่ยง"], [
    ["สำรองทุกคืนลงโฟลเดอร์ในเครื่องเดียวกัน ไม่เคยทดลองกู้คืน", 1, "ดิสก์เสียก็หายทั้งคู่ และไม่รู้ว่าไฟล์ใช้ได้จริง ต้องมีสำเนานอกเครื่องและซ้อมกู้คืน"],
    ["คัดลอก /var/lib/mysql ด้วย cp ขณะบริการกำลังทำงาน", 1, "ไฟล์เปลี่ยนระหว่างคัดลอก ได้ข้อมูลไม่สอดคล้องกัน ใช้ mariadb-dump --single-transaction"],
    ["พนักงานลบข้อมูลผิด จึงกู้คืนลงฐานทดสอบก่อน ตรวจจำนวนแถว แล้วค่อยนำข้อมูลกลับ", 0, "ไม่ทับข้อมูลใหม่ที่เกิดหลังการสำรองโดยไม่รู้ตัว"],
    ["วางไฟล์ shop.sql ไว้ใน /var/www/www เพื่อดาวน์โหลดสะดวก", 1, "ใครก็ดาวน์โหลดข้อมูลลูกค้าได้ทั้งหมด ใช้ scp และจำกัดสิทธิ์ไฟล์"]
  ]);
})();
