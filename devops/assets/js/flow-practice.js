/* หน่วยที่ 1: แบบฝึก 3 ชุด — ขนาดของชุดงาน, สายธารคุณค่า (Value Stream), ตัวชี้วัด DORA 5 ตัว */
(function () {
  "use strict";
  const el = (tag, style, text) => { const e = document.createElement(tag); if (style) e.style.cssText = style; if (text !== undefined) e.textContent = text; return e; };
  const fmt = (n, d = 1) => Number(n.toFixed(d)).toLocaleString("th-TH");
  const BTN = "border:1px solid #94a3b8; border-radius:6px; background:#fff; color:#0f172a; padding:6px 12px; font-family:inherit; font-size:0.85rem; cursor:pointer;";
  const frame = (box) => { box.style.cssText = "border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; margin:14px 0; background:#fff;"; };
  const bar = () => el("div", "display:flex; flex-wrap:wrap; gap:8px; align-items:center; padding:10px 12px; background:#f1f5f9; border-bottom:1px solid #cbd5e1; font-size:0.88rem;");
  const button = (text, act, on) => { const b = el("button", BTN + (on ? "background:#1e3a8a; color:#fff; border-color:#1e3a8a;" : ""), text); b.type = "button"; if (on !== undefined) b.setAttribute("aria-pressed", String(!!on)); b.onclick = act; return b; };
  const tiles = (rows) => {
    const g = el("div", "display:grid; grid-template-columns:repeat(auto-fit,minmax(150px,1fr)); gap:10px; padding:12px;");
    for (const [label, value, note] of rows) {
      const t = el("div", "border:1px solid #cbd5e1; border-radius:8px; padding:10px 12px; background:#f8fafc;");
      t.append(el("div", "font-size:0.8rem; color:#475569;", label), el("div", "font-size:1.35rem; font-weight:700; color:#0f172a;", value));
      if (note) t.append(el("div", "font-size:0.78rem; color:#475569; line-height:1.45;", note));
      g.append(t);
    }
    return g;
  };
  const say = (text, ok = true) => { const d = el("div", `padding:10px 14px; font-size:0.92rem; line-height:1.6; border-top:1px solid #cbd5e1; background:${ok ? "#f0fdf4" : "#fef2f2"}; color:${ok ? "#166534" : "#991b1b"};`, text); d.setAttribute("role", "status"); return d; };

  /* 1) งาน 20 ชิ้น 4 สถานี ชิ้นละ 1 นาที ส่งต่อทีละ b ชิ้น */
  const batch = document.getElementById("batch-practice");
  if (batch) {
    const ITEMS = 20, ST = ["เขียน", "ทดสอบ", "ติดตั้ง", "ผู้ใช้ตรวจ"], COLOR = ["#4338ca", "#b45309", "#0f766e", "#15803d"];
    let b = 20;
    const calc = (n) => ({ first: n * 3 + 1, all: ITEMS + n * 3, bad: Math.min(ITEMS, n * 3 + 1) });
    const draw = () => {
      const top = bar(), r = calc(b), chart = el("div", "padding:12px; overflow-x:auto;");
      top.append(el("span", "font-weight:600;", "ส่งต่อครั้งละ:"));
      for (const n of [20, 10, 5, 1]) top.append(button(n + " ชิ้น", () => { b = n; draw(); }, n === b));
      chart.setAttribute("role", "img");
      chart.setAttribute("aria-label", `แผนภาพเวลา ส่งต่อครั้งละ ${b} ชิ้น งานทั้งหมดเสร็จในนาทีที่ ${r.all}`);
      ST.forEach((name, s) => {
        const row = el("div", "display:grid; grid-template-columns:80px minmax(240px,1fr); gap:8px; align-items:center; margin-bottom:6px;"), line = el("div", "position:relative; height:24px; background:#f1f5f9; border-radius:4px;");
        row.append(el("span", "font-size:0.82rem; color:#334155;", name));
        for (let i = 0; i < ITEMS / b; i++) line.append(el("span", `position:absolute; top:0; bottom:0; left:${(s + i) * b / 80 * 100}%; width:calc(${b / 80 * 100}% - 2px); background:${COLOR[s]}; border-radius:3px;`));
        row.append(line); chart.append(row);
      });
      const axis = el("div", "display:grid; grid-template-columns:80px minmax(240px,1fr); gap:8px; font-size:0.76rem; color:#475569;"), ticks = el("div", "display:flex; justify-content:space-between;");
      for (const n of [0, 20, 40, 60, 80]) ticks.append(el("span", "", n + (n === 80 ? " นาที" : "")));
      axis.append(el("span"), ticks); chart.append(axis);
      batch.replaceChildren(top, chart, tiles([
        ["ผู้ใช้ได้ตรวจชิ้นแรกเสร็จ", "นาทีที่ " + r.first, "ยิ่งเร็วยิ่งได้ความเห็นเร็ว"],
        ["เสร็จครบ 20 ชิ้น", "นาทีที่ " + r.all, "ทุกคนทำงานเร็วเท่าเดิม"],
        ["ถ้าทำผิดแบบเดียวกันทุกชิ้น", "ผิดไปแล้ว " + r.bad + " ชิ้น", "ก่อนผู้ใช้จะตรวจพบในชิ้นแรก"],
      ]), say(b === 20 ? "รวมงานไว้ส่งครั้งเดียว: ทุกสถานีต้องรอชุดใหญ่ และรู้ว่าผิดเมื่อผลิตครบแล้ว" : b === 1 ? "ส่งทีละชิ้น: เสร็จเร็วกว่าชุดใหญ่กว่า 3 เท่า ทั้งที่ไม่มีใครทำงานเร็วขึ้นเลย" : `ชุดเล็กลงแล้ว: จบในนาทีที่ ${r.all} แทน 80 ลองลดลงอีก`));
    };
    frame(batch); draw();
  }

  /* 2) สายธารคุณค่า */
  const vsm = document.getElementById("vsm-practice");
  if (vsm) {
    const BASE = [["อนุมัติคำขอ", 1, 16], ["เขียนโค้ด", 8, 4], ["ทดสอบด้วยมือ", 4, 24], ["ขออนุมัติขึ้นระบบ", 0.5, 40], ["ติดตั้งด้วยมือ", 2.5, 8]];
    const PLAN = {
      base: ["เดิม", (r) => r],
      ai: ["🤖 AI ช่วยเขียนโค้ดเร็วขึ้น 2 เท่า", (r) => r.map((x, i) => i === 1 ? [x[0], x[1] / 2, x[2]] : x)],
      ci: ["⚙️ ทดสอบและติดตั้งอัตโนมัติ", (r) => r.map((x, i) => i === 2 ? ["ทดสอบอัตโนมัติ", 0.5, 0] : i === 4 ? ["ติดตั้งอัตโนมัติ", 0.5, 0] : x)],
      ok: ["🤝 เพื่อนตรวจแทนการรออนุมัติ", (r) => r.map((x, i) => i === 3 ? ["เพื่อนตรวจ (Review)", 0.5, 2] : x)],
    };
    let rows, plan;
    const sum = (r) => { const w = r.reduce((a, x) => a + x[1], 0), q = r.reduce((a, x) => a + x[2], 0); return { w, q, all: w + q, eff: w + q ? w / (w + q) * 100 : 0 }; };
    const base = sum(BASE), out = el("div");
    const result = () => {
      const s = sum(rows), worst = rows.reduce((a, x) => x[2] > a[2] ? x : a, rows[0]), line = el("div", "display:flex; height:30px; margin:12px 12px 4px; border-radius:6px; overflow:hidden; background:#e2e8f0;");
      line.setAttribute("role", "img"); line.setAttribute("aria-label", `เวลาลงมือ ${fmt(s.w)} ชั่วโมง เวลารอ ${fmt(s.q)} ชั่วโมง`);
      for (const [n, w, q] of rows) {
        if (q) { const e = el("span", `flex:${q} 0 0; background:#fecaca; border-right:1px solid #fff;`); e.title = `รอก่อน${n} ${q} ชม.`; line.append(e); }
        if (w) { const e = el("span", `flex:${w} 0 0; background:#15803d; border-right:1px solid #fff;`); e.title = `${n} ${w} ชม.`; line.append(e); }
      }
      const diff = base.all - s.all;
      out.replaceChildren(line, el("div", "padding:0 12px; font-size:0.8rem; color:#475569;", "■ เขียวเข้ม = ลงมือทำ   ■ แดงอ่อน = รอ"), tiles([
        ["Lead time รวม", fmt(s.all) + " ชม.", "ตั้งแต่ขอจนผู้ใช้ได้ใช้"],
        ["ลงมือทำจริง", fmt(s.w) + " ชม.", "รอ " + fmt(s.q) + " ชม."],
        ["Flow efficiency", fmt(s.eff) + "%", "ลงมือทำ ÷ เวลาทั้งหมด"],
        ["เทียบกับค่าเริ่มต้น", diff === 0 ? "เท่าเดิม" : (diff >= 0 ? "เร็วขึ้น " : "ช้าลง ") + fmt(Math.abs(diff) / base.all * 100) + "%", ""],
      ]), say(worst[2] ? `คอขวดอยู่ที่การรอก่อน “${worst[0]}” ${fmt(worst[2])} ชั่วโมง แก้จุดนี้ก่อนจะได้ผลมากที่สุด` : "ไม่มีเวลารอเหลือแล้ว ตัวเลขนี้จริงหรือไม่ ลองถามคนหน้างาน"));
    };
    const draw = () => {
      const top = bar(), wrap = el("div", "overflow-x:auto; padding:12px 12px 0;"), table = el("table", "width:100%; border-collapse:collapse; font-size:0.88rem;"), head = el("tr");
      for (const k in PLAN) top.append(button(PLAN[k][0], () => { plan = k; rows = PLAN[k][1](BASE.map((x) => [...x])); draw(); }, k === plan));
      for (const h of ["ขั้นตอน", "ลงมือทำ (ชม.)", "รอก่อนเริ่ม (ชม.)"]) head.append(el("th", "text-align:left; padding:6px; border-bottom:2px solid #cbd5e1; color:#334155;", h));
      table.append(head);
      rows.forEach((r) => {
        const tr = el("tr"); tr.append(el("td", "padding:6px; border-bottom:1px solid #e2e8f0;", r[0]));
        for (const i of [1, 2]) {
          const td = el("td", "padding:6px; border-bottom:1px solid #e2e8f0;"), n = el("input", "width:80px; padding:4px 6px; border:1px solid #94a3b8; border-radius:4px; font-family:inherit;");
          n.type = "number"; n.min = 0; n.step = 0.5; n.value = r[i]; n.setAttribute("aria-label", `${r[0]} ${i === 1 ? "ลงมือทำ" : "รอก่อนเริ่ม"} ชั่วโมง`);
          n.oninput = () => { r[i] = Math.max(0, Number(n.value) || 0); result(); };
          td.append(n); tr.append(td);
        }
        table.append(tr);
      });
      wrap.append(table); vsm.replaceChildren(top, wrap, out); result();
    };
    plan = "base"; rows = BASE.map((x) => [...x]); frame(vsm); draw();
  }

  /* 3) DORA 5 ตัว จากบันทึกการ deploy */
  const dora = document.getElementById("dora-practice");
  if (dora) {
    const SAMPLE = dora.dataset.sample || "";
    const time = (s) => { const m = /^(\d{4})-(\d\d)-(\d\d) (\d{1,2}):(\d\d)$/.exec(s); if (!m) return null; const [by, mo, d, h, mi] = m.slice(1).map(Number), y = by > 2400 ? by - 543 : by, t = new Date(Date.UTC(y, mo - 1, d, h, mi)); return t.getUTCMonth() === mo - 1 && t.getUTCDate() === d && h < 24 && mi < 60 ? t / 60000 : null; };
    const median = (a) => { const s = [...a].sort((x, y) => x - y), m = s.length >> 1; return s.length % 2 ? s[m] : (s[m - 1] + s[m]) / 2; };
    const span = (min) => min < 60 ? fmt(min, 0) + " นาที" : min < 2880 ? fmt(min / 60) + " ชม." : fmt(min / 1440) + " วัน";
    const top = bar(), days = el("input", "width:70px; padding:4px 6px; border:1px solid #94a3b8; border-radius:4px; font-family:inherit;"), area = el("textarea", "display:block; width:calc(100% - 24px); box-sizing:border-box; margin:12px; min-height:230px; padding:10px; border:1px solid #94a3b8; border-radius:6px; font-family:Consolas,monospace; font-size:0.85rem; line-height:1.6; white-space:pre; overflow-x:auto;"), out = el("div"), label = el("label", "", "ช่วงที่วัด (วัน) ");
    days.type = "number"; days.min = 1; days.value = dora.dataset.days || 14; label.append(days); area.spellcheck = false; area.setAttribute("aria-label", "บันทึกการ deploy"); area.value = SAMPLE;
    const run = () => {
      const bad = (n, why) => out.replaceChildren(say(`บรรทัดที่ ${n}: ${why}`, false)), list = [], lines = area.value.split("\n");
      for (let i = 0; i < lines.length; i++) {
        const t = lines[i].trim(); if (!t || t[0] === "#") continue;
        const c = t.split(",").map((x) => x.trim()), [name, a, d, res, back = "", kind = "plan"] = c;
        if (c.length < 4) return bad(i + 1, "ต้องมีอย่างน้อย 4 ช่อง: รุ่น, เวลา commit, เวลา deploy, ok หรือ fail");
        const ta = time(a), td = time(d), tb = back ? time(back) : null;
        if (ta === null || td === null || (back && tb === null)) return bad(i + 1, "เวลาต้องเป็นแบบ 2027-01-12 09:30");
        if (td < ta) return bad(i + 1, `${name} deploy ก่อน commit ตรวจเวลาอีกครั้ง`);
        if (!["ok", "fail"].includes(res)) return bad(i + 1, "ผลต้องเป็น ok หรือ fail");
        if (res === "fail" && tb === null) return bad(i + 1, `${name} ล้มเหลว ต้องใส่เวลาที่กู้คืนได้`);
        if (res === "fail" && tb < td) return bad(i + 1, `${name} กู้คืนก่อน deploy ตรวจเวลาอีกครั้ง`);
        if (!["plan", "fix"].includes(kind || "plan")) return bad(i + 1, "ชนิดต้องเป็น plan หรือ fix");
        list.push({ lead: td - ta, fail: res === "fail", rec: tb - td, fix: kind === "fix" });
      }
      const D = Number(days.value);
      if (!list.length) return bad(1, "ยังไม่มีข้อมูล");
      if (!(D > 0)) return out.replaceChildren(say("ช่วงที่วัดต้องมากกว่า 0 วัน", false));
      const fails = list.filter((x) => x.fail), fix = list.filter((x) => x.fix).length, n = list.length;
      out.replaceChildren(tiles([
        ["Change lead time", span(median(list.map((x) => x.lead))), "ค่ากลาง จาก commit ถึงใช้งานจริง"],
        ["Deployment frequency", fmt(n / D * 7) + " ครั้ง/สัปดาห์", `${n} ครั้งใน ${fmt(D)} วัน`],
        ["Failed deployment recovery time", fails.length ? span(median(fails.map((x) => x.rec))) : "ไม่มีครั้งที่ล้มเหลว", "ค่ากลางของครั้งที่ล้มเหลว"],
        ["Change fail rate", fmt(fails.length / n * 100) + "%", `${fails.length} จาก ${n} ครั้ง`],
        ["Deployment rework rate", fmt(fix / n * 100) + "%", `ทำนอกแผนเพื่อแก้ปัญหา ${fix} จาก ${n} ครั้ง`],
      ]), say("3 ตัวแรกบอกความคล่องตัว (Throughput) 2 ตัวหลังบอกความไม่นิ่ง (Instability) ต้องอ่านคู่กันเสมอ"));
    };
    top.append(button("▶ คำนวณ", run), button("↺ ตัวอย่างเดิม", () => { area.value = SAMPLE; days.value = dora.dataset.days || 14; run(); }), label);
    frame(dora); dora.replaceChildren(top, area, out); run();
  }
})();
