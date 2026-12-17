/* ประเมินตนเองด้วยตารางเกณฑ์: คลิกช่องที่ตรงกับงาน แล้วรวมคะแนนให้ (หน่วยที่ 12) */
(function () {
  "use strict";
  const table = document.getElementById("rubric");
  if (!table) return;
  const rows = [...table.querySelectorAll("tr")].filter((r) => r.querySelector("[data-score]"));
  const full = rows.reduce((n, r) => n + Math.max(...[...r.querySelectorAll("[data-score]")].map((c) => +c.dataset.score)), 0);
  const out = document.createElement("div");
  out.setAttribute("role", "status");
  out.style.cssText = "border:1px solid #cbd5e1; border-radius:8px; padding:12px 16px; margin:10px 0 16px; background:#f8fafc; line-height:1.7;";
  table.closest("div").after(out);

  function show() {
    const done = rows.map((r) => ({ name: r.dataset.name, best: Math.max(...[...r.querySelectorAll("[data-score]")].map((c) => +c.dataset.score)), at: r.querySelector("[aria-pressed=true]") })).filter((x) => x.at);
    out.replaceChildren();
    if (!done.length) { out.textContent = "👆 คลิกช่องที่ตรงกับงานของทีมตอนนี้ในแต่ละแถว ระบบจะรวมคะแนนและบอกว่าควรทำอะไรต่อ"; return; }
    const sum = done.reduce((n, x) => n + +x.at.dataset.score, 0), head = document.createElement("strong");
    head.textContent = `ประเมินแล้ว ${done.length} จาก ${rows.length} ข้อ: ${sum} คะแนน (เต็ม ${full})`;
    out.append(head);
    const gaps = done.map((x) => ({ name: x.name, lose: x.best - +x.at.dataset.score })).filter((x) => x.lose > 0).sort((a, b) => b.lose - a.lose).slice(0, 3);
    const p = document.createElement("div");
    p.textContent = gaps.length ? "ทำต่อแล้วได้คะแนนเพิ่มมากที่สุด: " + gaps.map((g) => `${g.name} (+${g.lose})`).join(" · ") : done.length === rows.length ? "ครบทุกข้อ ให้เพื่อนอีกทีมช่วยตรวจซ้ำ" : "ข้อที่ประเมินแล้วได้เต็ม ประเมินข้อที่เหลือต่อ";
    out.append(p);
  }
  for (const r of rows) {
    const cells = [...r.querySelectorAll("[data-score]")];
    for (const c of cells) {
      c.tabIndex = 0; c.style.cursor = "pointer"; c.setAttribute("role", "button"); c.setAttribute("aria-pressed", "false");
      const pick = () => {
        const on = c.getAttribute("aria-pressed") !== "true";
        cells.forEach((x) => { x.setAttribute("aria-pressed", "false"); x.style.background = ""; x.style.boxShadow = ""; });
        if (on) { c.setAttribute("aria-pressed", "true"); c.style.background = "#dcfce7"; c.style.boxShadow = "inset 0 0 0 2px #15803d"; }
        show();
      };
      c.onclick = pick;
      c.onkeydown = (e) => { if (e.key === "Enter" || e.key === " ") { e.preventDefault(); pick(); } };
    }
  }
  show();
})();
