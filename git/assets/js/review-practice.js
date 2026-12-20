/* ฝึกตรวจ Pull Request: คลิกบรรทัดที่ควรให้ความเห็น (หน่วยที่ 7) */
(function () {
  "use strict";
  const box = document.getElementById("review-practice");
  if (!box) return;
  // [บรรทัด, ปัญหา, ตัวอย่างความเห็น] บรรทัดที่ไม่มีปัญหามีแค่ช่องแรก
  const FILES = [
    ["contact.html", [
      ["<title>Document</title>", "ชื่อบนแท็บยังเป็นค่าเริ่มต้นของโปรแกรม", "ชื่อแท็บยังเป็น Document อยู่ เปลี่ยนเป็น “ติดต่อแผนก” ให้ตรงกับหน้าไหม"],
      ["<nav>"],
      ["  <a href=\"index.html\">หน้าแรก</a>"],
      ["  <a href=\"course.html\">วิชาที่เรียน</a>", "ชื่อไฟล์ผิด กดแล้วไม่พบหน้า", "ลิงก์นี้กดแล้วไม่พบหน้า เพราะไฟล์จริงชื่อ courses.html (มี s)"],
      ["</nav>"],
      ["<h1>ติดต่แผนก</h1>", "สะกดผิด ตก “อ”", "พิมพ์ตก 1 ตัว ควรเป็น “ติดต่อแผนก”"],
      ["<p>อาคาร 3 ชั้น 2</p>"],
      ["<p>เบอร์มือถือของบอส 080-000-0000</p>", "เบอร์ส่วนตัวไม่ควรอยู่ในเว็บสาธารณะ", "Repository เป็นแบบ Public ทุกคนเห็นเบอร์นี้ได้ ใช้เบอร์กลางของแผนกแทนไหม"],
      ["<img src=\"C:\\Users\\boss\\Pictures\\map.png\" alt=\"แผนที่\">", "ที่อยู่รูปอยู่ในเครื่องของบอส คนอื่นเปิดไม่เห็นรูป", "เครื่องเราไม่เห็นรูปนี้ เพราะที่อยู่ชี้ไปเครื่องของบอส ลองย้ายรูปมาไว้ในโฟลเดอร์งาน แล้วใช้ src=\"map.png\""],
    ]],
    ["README.md", [
      ["## ติดต่อผู้ดูแล"],
      ["แจ้งปัญหาได้ที่หน้า Issues"],
      ["รหัสผ่าน Wi-Fi ห้องแล็บ: lab12345", "รหัสผ่านห้ามอยู่ใน Git และจะค้างในประวัติแม้ลบแล้ว", "มีรหัสผ่านหลุดมา ต้องแจ้งครูให้เปลี่ยนรหัส แล้วเอาบรรทัดนี้ออกก่อนรวม"],
    ]],
  ];
  const el = (tag, style, text) => { const e = document.createElement(tag); if (style) e.style.cssText = style; if (text !== undefined) e.textContent = text; return e; };
  const total = FILES.flatMap((f) => f[1]).filter((l) => l[1]).length;
  let found = 0;
  box.style.cssText = "border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; margin:14px 0; background:#fff;";
  const score = el("span", "font-weight:700; color:#15803d;"), top = el("div", "background:#f1f5f9; padding:10px 14px; display:flex; gap:10px; justify-content:space-between; flex-wrap:wrap; align-items:center;");
  score.setAttribute("aria-live", "polite");
  const show = () => { score.textContent = found === total ? `✓ พบครบ ${total} จุด พร้อม Submit review` : `พบแล้ว ${found} จาก ${total} จุด`; };
  top.append(el("strong", "", "เพิ่มหน้าติดต่อแผนก #7 — โดย บอส"), score);
  box.append(top);
  const open = [];
  for (const [name, lines] of FILES) {
    box.append(el("div", "padding:6px 14px; font-family:Consolas,monospace; font-size:0.85rem; background:#e2e8f0; color:#0f172a; font-weight:700;", name));
    lines.forEach(([text, why, say], i) => {
      const row = el("button", "display:flex; width:100%; text-align:left; border:0; border-bottom:1px solid #dcfce7; background:#f0fdf4; color:#0f172a; padding:5px 10px; font-family:Consolas,monospace; font-size:0.85rem; cursor:pointer; gap:10px;");
      row.type = "button";
      row.append(el("span", "color:#64748b; min-width:1.6em; text-align:right; flex:none;", String(i + 1)), el("span", "color:#15803d; flex:none;", "+"), el("span", "white-space:pre-wrap; overflow-wrap:anywhere; min-width:0;", text));
      const note = el("div", "display:none; padding:8px 14px; font-size:0.9rem; line-height:1.6;");
      box.append(row, note);
      const reveal = (mine) => {
        if (note.style.display !== "none") return;
        note.style.display = "block";
        if (why) {
          if (mine) found++;
          row.style.background = "#fef9c3";
          note.style.background = "#fffbeb"; note.style.borderLeft = "4px solid #d97706";
          note.append(el("strong", "", (mine ? "✓ " : "ยังไม่พบ: ") + why), el("div", "color:#334155;", "ตัวอย่างความเห็น: " + say));
        } else { note.style.background = "#f8fafc"; note.style.color = "#475569"; note.textContent = "บรรทัดนี้ใช้ได้แล้ว ลองดูบรรทัดอื่น"; }
        show();
        if (mine && why && found === total && window.Notify) Notify.tell(`พบครบ ${total} จุด`, "พร้อม Submit review แล้ว ลองอ่านตัวอย่างความเห็นของแต่ละจุดอีกครั้ง");
      };
      row.onclick = () => reveal(true);
      if (why) open.push(() => reveal(false));
    });
  }
  const foot = el("div", "padding:10px 14px; text-align:right;"), key = el("button", "background:#fff; border:1px solid #94a3b8; border-radius:6px; padding:6px 14px; cursor:pointer; font-family:inherit;", "ดูจุดที่เหลือ");
  key.type = "button";
  key.onclick = () => open.forEach((f) => f());
  foot.append(key);
  box.append(foot);
  show();
})();
