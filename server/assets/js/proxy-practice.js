/* หน่วยที่ 11: แบบฝึก 3 ชุด — ลำดับกฎของ Squid, AAA, อ่านอาการ */
(function () {
  "use strict";
  const { el, frame, bar, button, say, quizBox } = window.PracticeKit;

  const rule = document.getElementById("rule-practice");
  if (rule) {
    const RULES = [
      ["http_access deny !lab", (r) => !r.lab, false],
      ["http_access allow it_staff", (r) => r.user === "krit", true],
      ["http_access deny blocked", (r) => r.blocked, false],
      ["http_access allow member", (r) => !!r.user, true]
    ];
    const REQ = [
      ["somchai เปิด example.com", { lab: true, user: "somchai", blocked: false }],
      ["somchai เปิด example.org (เว็บต้องห้าม)", { lab: true, user: "somchai", blocked: true }],
      ["krit เปิด example.org (เว็บต้องห้าม)", { lab: true, user: "krit", blocked: true }],
      ["krit เข้าจากนอกวง LAB", { lab: false, user: "krit", blocked: false }]
    ];
    const order = [0, 1, 2, 3];
    let q = 1;
    const draw = () => {
      const r = REQ[q][1], hit = order.findIndex((i) => RULES[i][1](r));
      const body = el("div", "padding:12px;"), a = el("div", "display:flex; flex-wrap:wrap; gap:8px;"), list = el("div", "margin-top:10px;");
      REQ.forEach(([n], i) => a.append(button(n, () => { q = i; draw(); }, q === i)));
      order.forEach((i, k) => {
        const row = el("div", "display:flex; align-items:center; gap:8px; padding:6px 8px; margin-bottom:4px; border-radius:6px; background:" + (k === hit ? (RULES[i][2] ? "#dcfce7" : "#fee2e2") : "#f8fafc") + ";");
        row.append(el("code", "flex:1; overflow-wrap:anywhere; color:#0f172a; opacity:" + (k > hit ? "0.45" : "1") + ";", (k + 1) + ". " + RULES[i][0]));
        if (k > 0) row.append(button("เลื่อนขึ้น", () => { [order[k - 1], order[k]] = [order[k], order[k - 1]]; draw(); }, false));
        list.append(row);
      });
      body.append(el("div", "font-weight:600; margin-bottom:6px;", "1. เลือกคำขอ"), a, el("div", "font-weight:600; margin-top:12px;", "2. ลองสลับลำดับกฎ"), list);
      const ok = RULES[order[hit]][2];
      rule.replaceChildren(bar("Squid ใช้กฎแรกที่ตรง แล้วหยุดทันที"), body, say((ok ? "✓ อนุญาต" : "✗ ปฏิเสธ") + " ด้วยกฎข้อ " + (hit + 1) + (hit < 3 ? " กฎข้อหลังจากนี้ไม่ถูกอ่าน" : ""), ok ? "ok" : "bad"));
    };
    frame(rule); draw();
  }

  const aaa = document.getElementById("aaa-practice");
  if (aaa) quizBox(aaa, ["Authentication", "Authorization", "Accounting"], [
    ["ตรวจว่ารหัสผ่านของ somchai ถูกต้อง", 0, "พิสูจน์ว่าเป็นใคร"],
    ["กลุ่ม staff ใช้งานต่อเนื่องได้ไม่เกิน 3600 วินาที (Session-Timeout)", 1, "กำหนดว่าผ่านแล้วทำอะไรได้แค่ไหน ส่งกลับมากับ Access-Accept"],
    ["บันทึกว่า anan ใช้เครือข่าย 15 นาที รับข้อมูล 20 MB", 2, "เก็บในตาราง radacct"],
    ["anan เข้าใช้ได้เฉพาะวันทำงาน 08:00-17:00 (Login-Time)", 1, "รหัสถูก แต่ไม่ได้รับอนุญาตในเวลานี้"]
  ]);

  const sym = document.getElementById("sym-practice");
  if (sym) quizBox(sym, ["Firewall", "Squid (กฎ)", "Shared secret", "FreeRADIUS หรือฐานข้อมูล"], [
    ["$curl: (28) Connection timed out", 0, "ไม่มีคำตอบจากพอร์ต 3128 เลย"],
    ["$CONNECT tunnel failed, response 403", 1, "Squid ตอบแล้วและปฏิเสธด้วยกฎ http_access"],
    ["$CONNECT tunnel failed, response 407   (รอ 10 วินาที)\nradtest ด้วยบัญชีเดียวกัน: Access-Accept\nradius.log: Login incorrect ... (from client squid ...)", 2, "รหัสถูกเมื่อถามตรง แต่ผิดเมื่อมาจาก squid แปลว่าค่าลับของสองฝั่งไม่ตรงกัน จึงถอดรหัสผ่านไม่ได้"],
    ["$CONNECT tunnel failed, response 407   (รอ 10 วินาที)\nradtest: No reply from server", 3, "บริการ RADIUS ไม่ทำงาน ดู journalctl -u freeradius และ radius.log"]
  ]);
})();
