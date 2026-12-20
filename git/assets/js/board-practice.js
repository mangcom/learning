/* ฝึกใช้บอร์ด Kanban: เลือกผู้รับผิดชอบ แล้วเลื่อนการ์ดจนเสร็จครบ (หน่วยที่ 8) */
(function () {
  "use strict";
  const box = document.getElementById("board-practice");
  if (!box) return;
  const COLS = ["Todo", "In Progress", "In Review", "Done"], TEAM = ["ต้น", "มายด์", "บอส"], LIMIT = 3;
  const COLOR = ["#475569", "#4338ca", "#b45309", "#15803d"];
  const START = [
    { id: 12, title: "เพิ่มหน้าคำถามที่พบบ่อย" },
    { id: 13, title: "เพิ่มผลงานอีก 2 ชิ้น" },
    { id: 14, title: "แก้ลิงก์ที่เสียในหน้าติดต่อ" },
    { id: 15, title: "เพิ่มลิงก์หน้า FAQ ในทุกเมนู", after: 12 },
    { id: 16, title: "ทำเว็บให้สวย", vague: true },
  ];
  let cards, moves, message;
  const el = (tag, style, text) => { const e = document.createElement(tag); if (style) e.style.cssText = style; if (text !== undefined) e.textContent = text; return e; };
  const button = (text, label, act, off) => {
    const b = el("button", `border:1px solid #94a3b8; border-radius:6px; background:#fff; color:#0f172a; padding:4px 10px; font-family:inherit; font-size:0.8rem; cursor:${off ? "default" : "pointer"}; opacity:${off ? 0.4 : 1};`, text);
    b.type = "button"; b.disabled = off; b.setAttribute("aria-label", label); b.onclick = act;
    return b;
  };
  const say = (ok, text) => { message = { ok, text }; };

  function forward(c) {
    if (c.vague) return say(false, `#${c.id} กว้างเกินไป ไม่รู้ว่าเสร็จเมื่อใด กด “เขียนให้ชัด” ก่อน`);
    if (c.col === 0) {
      if (!c.who) return say(false, `#${c.id} ยังไม่มีผู้รับผิดชอบ ถ้าไม่มีชื่อ ทุกคนจะคิดว่าคนอื่นทำอยู่`);
      const dep = cards.find((x) => x.id === c.after);
      if (dep && dep.col < 3) return say(false, `#${c.id} ต้องรอ #${dep.id} เสร็จก่อน เพราะยังไม่มีหน้าให้ลิงก์ไป`);
      const mine = cards.find((x) => x.col === 1 && x.who === c.who);
      if (mine) return say(false, `${c.who}กำลังทำ #${mine.id} อยู่ ทำให้เสร็จทีละใบก่อน`);
      if (cards.filter((x) => x.col === 1).length >= LIMIT) return say(false, `In Progress เต็ม ${LIMIT} ใบแล้ว ช่วยงานที่ค้างก่อนเริ่มงานใหม่`);
      say(true, `${c.who}เริ่ม #${c.id} สร้างกิ่ง feature/${c.id}-... ได้เลย`);
    } else if (c.col === 1) {
      say(true, `เปิด Pull Request ของ #${c.id} แล้ว เลือกผู้ตรวจที่ไม่ใช่${c.who}`);
    } else {
      if (!c.by) return say(false, `#${c.id} ยังไม่มีผู้ตรวจ`);
      if (c.by === c.who) return say(false, `${c.who}ตรวจงานของตัวเองไม่ได้ เลือกคนอื่น`);
      say(true, `${c.by} Approve แล้ว รวมงานและ #${c.id} ปิดเอง`);
    }
    c.col++; moves++;
    if (cards.every((x) => x.col === 3)) { if (window.Notify) Notify.tell("เสร็จครบทุกใบ", `เลื่อนการ์ดทั้งหมด ${moves} ครั้ง โดยไม่มีใครทำงานซ้อนกัน`); say(true, `🎉 เสร็จครบทุกใบ! เลื่อนการ์ดทั้งหมด ${moves} ครั้ง โดยไม่มีใครทำงานซ้อนกัน`); }
  }
  function pick(c, key, label) {
    const wrap = el("label", "display:block; font-size:0.78rem; color:#334155; margin-top:6px;", label + " "), s = el("select", "font-family:inherit; font-size:0.8rem; padding:2px 4px; max-width:100%;");
    for (const n of ["", ...TEAM]) { const o = el("option", "", n || "— เลือก —"); o.value = n; s.append(o); }
    s.value = c[key] || "";
    s.onchange = () => { c[key] = s.value; say(true, s.value ? `#${c.id}: ${label} ${s.value}` : "ยังไม่ได้เลือก"); draw(); };
    wrap.append(s);
    return wrap;
  }
  function draw() {
    const note = el("div", `padding:10px 14px; font-size:0.92rem; background:${message.ok ? "#f0fdf4" : "#fef2f2"}; color:${message.ok ? "#166534" : "#991b1b"}; border-bottom:1px solid #cbd5e1;`, message.text);
    note.setAttribute("role", "status");
    const grid = el("div", "display:grid; grid-template-columns:repeat(auto-fit,minmax(150px,1fr)); gap:10px; padding:12px; background:#f1f5f9;");
    COLS.forEach((name, i) => {
      const mine = cards.filter((c) => c.col === i), col = el("div", `background:#fff; border:1px solid #cbd5e1; border-top:4px solid ${COLOR[i]}; border-radius:6px; padding:8px; min-width:0;`);
      col.append(el("strong", `display:block; font-size:0.88rem; color:${COLOR[i]}; margin-bottom:6px;`, `${name} (${mine.length}${i === 1 ? "/" + LIMIT : ""})`));
      for (const c of mine) {
        const card = el("div", "border:1px solid #cbd5e1; border-radius:6px; padding:8px; margin-bottom:8px; background:#fff; font-size:0.86rem; line-height:1.45;");
        card.append(el("div", "color:#64748b; font-size:0.76rem;", "#" + c.id + (c.who && i ? " · " + c.who : "")), el("div", "color:#0f172a; font-weight:600;", c.title));
        if (i === 0 && !c.vague) card.append(pick(c, "who", "ผู้ทำ"));
        if (i === 2) card.append(pick(c, "by", "ผู้ตรวจ"));
        const row = el("div", "display:flex; gap:6px; flex-wrap:wrap; margin-top:8px;");
        if (c.vague) row.append(button("✏️ เขียนให้ชัด", `เขียน Issue ${c.id} ให้ชัด`, () => { c.vague = false; c.title = "ใช้สีหัวข้อเดียวกันทุกหน้า"; say(true, `#${c.id} ชัดแล้ว: ตรวจได้โดยเปิดดูทุกหน้า`); draw(); }));
        if (i < 3) row.append(button("ย้าย →", `ย้าย ${c.id} ไป ${COLS[i + 1]}`, () => { forward(c); draw(); }));
        if (i < 3) card.append(row);
        col.append(card);
      }
      grid.append(col);
    });
    const foot = el("div", "padding:8px 12px; text-align:right;");
    foot.append(button("↺ เริ่มใหม่", "เริ่มบอร์ดใหม่", () => { reset(); draw(); }));
    box.replaceChildren(note, grid, foot);
  }
  function reset() { cards = START.map((c) => ({ ...c, col: 0 })); moves = 0; say(true, "ทีมมี 3 คน: ต้น มายด์ บอส — เริ่มจากเลือกผู้ทำให้การ์ดใน Todo"); }
  box.style.cssText = "border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; margin:14px 0; background:#fff;";
  reset(); draw();
})();
