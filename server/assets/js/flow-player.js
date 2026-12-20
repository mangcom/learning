/* ตัวเล่นภาพเคลื่อนไหวของข้อความในเครือข่าย ใช้ร่วมกันทุกหน่วย (ต้องโหลด practice-kit.js ก่อน)
   FlowPlayer(id, {
     title, height, short, name?,  short = ความสูงเวทีบนจอคอม
                                                name = ส่วนของชื่อที่เน้นได้ด้วย lit ของแต่ละฉาก
     nodes: { key: [ชื่อ, สี, คำรอง, x%, y%, IP?] }, lines: [[key, key]],
     cards: [[หัวข้อ, สี, [ชื่อช่อง]]],
     scenes: [{ tab, title, text, color, pkt, hops, kind, glow, subs, lit, state, rows }]
   })
   hops  = ช่วงที่วิ่งต่อกัน แต่ละช่วงมีหลายเส้นพร้อมกันได้ [[ [จาก, ถึง, ป้าย?, สี?], ... ], ...]
   glow  = เครื่องที่เรืองแสงเมื่อข้อความไปถึง ค่าว่างเป็นสีเขียว มีข้อความเป็นสีเทาและแทนคำรอง
   state = ค่าในการ์ดหลังจบฉาก ขึ้นต้นด้วย - แสดงเป็นสีเทา  before = ค่าก่อนข้อความไปถึง (ปกติใช้ของฉากก่อนหน้า)
   IP    = บรรทัดที่แสดงตลอด ไม่ถูก glow หรือ subs แทน เปลี่ยนเฉพาะฉากได้ด้วย ips: { key: IP }
   rows  = [ช่อง, ค่า, ความหมาย, เน้น] หรือ ["#หัวข้อ"] */
(function () {
  // จอคอม (1100px ขึ้นไป): ค่าของสองเครื่องและข้อมูลในข้อความเรียงเป็น 4 คอลัมน์ให้เห็นในจอเดียว
  // แท็บเล็ตและโทรศัพท์: การ์ดแถวละสองหรือหนึ่งใบ ข้อมูลในข้อความอยู่ด้านล่าง
  const css = document.createElement("style");
  css.textContent = `
.flow-stage { position:relative; background:#f8fafc; overflow:hidden; }
.flow-say { padding:12px 14px; border-top:1px solid #cbd5e1; }
.flow-cards { display:flex; flex-wrap:wrap; gap:10px; padding:12px 14px; border-top:1px solid #cbd5e1; background:#f8fafc; }
.flow-card { flex:1 1 260px; min-width:0; padding:8px 12px; background:#fff; font-size:0.86rem; line-height:1.6; }
.flow-cell { display:flex; gap:8px; }
.flow-cell > :first-child { flex:0 0 84px; color:#475569; }
.flow-head { padding:8px 14px; background:#1e293b; color:#fff; font-weight:700; font-size:0.9rem; }
.flow-sec { padding:5px 14px; background:#e2e8f0; font-weight:700; font-size:0.84rem; }
.flow-row { display:flex; flex-wrap:wrap; gap:0 12px; padding:5px 14px; border-top:1px solid #e2e8f0; font-size:0.86rem; line-height:1.55; }
.flow-row > :nth-child(1) { flex:0 0 165px; color:#334155; }
.flow-row > :nth-child(2) { flex:1 1 170px; min-width:0; }
.flow-row > :nth-child(3) { flex:1 1 210px; color:#475569; }
/* โทรศัพท์: ย่อกล่องเครื่องให้สามกล่องเรียงกันได้โดยไม่ทับกัน */
@media (max-width:600px) {
  .flow-node { min-width:56px !important; padding:5px 3px !important; font-size:0.66rem !important; }
  .flow-node strong { font-size:0.76rem !important; }
}
@media (min-width:1100px) {
  .flow-bars { display:flex; flex-wrap:wrap; background:#f1f5f9; border-bottom:1px solid #cbd5e1; }
  .flow-bars > div { border-bottom:0 !important; padding:7px 12px !important; gap:6px !important; }
  .flow-bars button { padding:4px 9px !important; font-size:0.82rem !important; }
  .flow-node { padding:5px 6px !important; }
  .flow-say { padding:8px 14px; }
  .flow-info { display:grid; grid-template-columns:minmax(0,1fr) minmax(0,1.15fr); border-top:1px solid #cbd5e1; }
  .flow-cards { flex-wrap:nowrap; padding:8px; gap:8px; border-top:0; }
  .flow-card { flex:1 1 0; padding:6px 10px; font-size:0.8rem; }
  .flow-cell { flex-wrap:wrap; gap:0 8px; }
  .flow-cell > :first-child { flex:0 0 auto; min-width:58px; }
  .flow-data { border-left:1px solid #cbd5e1; }
  .flow-head { padding:5px 10px; font-size:0.82rem; }
  .flow-scene { display:grid; grid-template-columns:minmax(0,1fr) minmax(0,1.15fr); align-items:start; }
  .flow-scene > :only-child { grid-column:1 / -1; }
  .flow-scene > :nth-child(2) { border-left:1px solid #cbd5e1; }
  .flow-sec { padding:3px 10px; font-size:0.8rem; }
  .flow-row { gap:0 8px; padding:2px 10px; font-size:0.79rem; line-height:1.42; }
  .flow-row > :nth-child(1) { flex:0 0 auto; }
  .flow-row > :nth-child(2) { flex:1 1 auto; text-align:right; font-size:0.79rem !important; }
  .flow-row > :nth-child(3) { flex:1 0 100%; font-size:0.75rem; }
}
/* จอใหญ่: ขยายตัวอักษรให้อ่านจากหลังห้องได้ */
@media (min-width:1600px) and (min-height:850px) {
  .flow-card, .flow-sec { font-size:0.9rem; }
  .flow-row, .flow-row > :nth-child(2) { font-size:0.88rem !important; }
  .flow-row > :nth-child(3) { font-size:0.82rem; }
}
/* จอเตี้ย เช่น 1366x768: บีบระยะให้เห็นครบมากที่สุด */
@media (min-width:1100px) and (max-height:800px) {
  .flow-say { padding:4px 14px; }
  .flow-bars > div { padding:4px 10px !important; }
  .flow-head { padding:3px 10px; }
  .flow-sec { padding:1px 10px; }
  .flow-row { padding:1px 10px; line-height:1.3; }
}`;
  document.head.append(css);
})();

window.FlowPlayer = function (id, cfg) {
  "use strict";
  const root = document.getElementById(id);
  if (!root) return;
  const { el, frame, bar, button } = window.PracticeKit, S = cfg.scenes, END = S.length - 1;
  const still = window.matchMedia("(prefers-reduced-motion: reduce)");
  const CENTER = "position:absolute; transform:translate(-50%,-50%); text-align:center; line-height:1.4;", MONO = "Consolas,monospace";
  let now = 0, playing = false, slow = false, run = 0, timer = 0;

  // เวทีวางตำแหน่งเป็นเปอร์เซ็นต์ จึงย่อได้บนโทรศัพท์
  const stage = el("div", ""), N = {}, box = (cls, ...kids) => { const d = el("div", ""); d.className = cls; d.append(...kids); return d; };
  const wide = window.matchMedia("(min-width:1100px)"), low = window.matchMedia("(max-height:800px)"), size = () => { stage.style.height = (!wide.matches ? cfg.height : low.matches ? cfg.short - 30 : cfg.short) + "px"; };
  stage.className = "flow-stage"; size(); [wide, low].forEach((m) => m.addEventListener("change", size));
  stage.setAttribute("aria-hidden", "true");
  const at = (k) => [cfg.nodes[k][3] + "%", cfg.nodes[k][4] + "%"], spot = (k) => [`clamp(48px, ${at(k)[0]}, calc(100% - 48px))`, at(k)[1]], place = (e, k) => { [e.style.left, e.style.top] = spot(k); };
  stage.innerHTML = '<svg width="100%" height="100%" style="position:absolute; inset:0;"><g stroke="#94a3b8" stroke-width="2">' + cfg.lines.map(([a, b]) => `<line x1="${at(a)[0]}" y1="${at(a)[1]}" x2="${at(b)[0]}" y2="${at(b)[1]}"/>`).join("") + "</g></svg>";
  Object.entries(cfg.nodes).forEach(([k, [name, color, , , , ip]]) => {
    const d = el("div", `${CENTER} min-width:72px; padding:8px 4px; border:2px solid ${color}; border-radius:8px; background:#fff; font-size:0.78rem; color:#334155; transition:box-shadow .25s;`), sub = el("div", "white-space:nowrap;"), addr = el("div", "white-space:pre; color:#0f172a; font-weight:700; font-size:0.97em;");
    d.className = "flow-node"; if (ip) d.style.lineHeight = "1.25";
    d.append(el("strong", `color:${color}; font-size:0.88rem;`, name), sub, ...(ip ? [addr] : [])); place(d, k); stage.append(d); N[k] = { d, sub, addr };
  });
  const kind = el("div", "position:absolute; left:10px; top:2px; font-size:0.8rem; font-weight:700;"); stage.append(kind);

  // วางทุกฉากซ้อนในช่องเดียวกัน ความสูงจึงคงที่และหน้าเว็บไม่กระตุกขณะเล่น
  const stack = (make) => { const g = el("div", "display:grid;"), items = S.map((s) => { const d = make(s); d.style.gridArea = "1 / 1"; d.style.minWidth = "0"; g.append(d); return d; }); return { g, show: (n) => items.forEach((d, i) => { d.style.visibility = i === n ? "visible" : "hidden"; }) }; };
  const caption = box("flow-say"), title = el("div", "font-weight:700; font-size:1.02rem;"), live = el("div", ""), line = el("div", "display:flex; flex-wrap:wrap; align-items:baseline; gap:2px 14px; margin-bottom:2px;");
  live.setAttribute("aria-live", "polite"); live.append(title);
  const parts = (cfg.name || []).map((p) => el("span", "padding:2px 3px; border-radius:4px;", p));
  if (parts.length) { const n = el("div", `font-family:${MONO}; font-size:1.05rem; font-weight:700; overflow-wrap:anywhere;`); n.append(...parts); line.append(n); }
  const words = stack((s) => el("div", "line-height:1.65; font-size:0.94rem;", s.text)); line.append(live); caption.append(line, words.g);

  // หัวข้อสุดท้าย (DHCP หรือ DNS) แยกเป็นคอลัมน์ขวา หัวข้อก่อนหน้ารวมอยู่คอลัมน์ซ้าย
  const rows = stack((s) => {
    const cols = [el("div", ""), el("div", "")], last = s.rows.map((r) => r[0][0]).lastIndexOf("#");
    s.rows.forEach(([k, v, why, hot], i) => {
      const col = cols[last > 0 && i >= last ? 1 : 0];
      if (k[0] === "#") { col.append(box("flow-sec", k.slice(1))); return; }
      const r = box("flow-row", el("span", "", k), el("span", `font-weight:700; font-family:${MONO}; white-space:pre-line; overflow-wrap:anywhere;`, v), el("span", "", why));
      if (hot) r.style.background = "#fef9c3";
      col.append(r);
    });
    return box("flow-scene", ...cols.filter((c) => c.childNodes.length));
  });

  const cards = box("flow-cards");
  const cells = cfg.cards.map(([head, color, names]) => {
    const c = box("flow-card", el("strong", `color:${color};`, head)); c.style.borderLeft = `4px solid ${color}`; cards.append(c);
    return names.map((n) => { const v = el("span", "flex:1; min-width:0; overflow-wrap:anywhere;"); c.append(box("flow-cell", el("span", "", n), v)); return v; });
  });
  const put = (span, raw) => { const off = raw[0] === "-", v = off ? raw.slice(1) : raw; span.textContent = v; span.style.fontFamily = /[ก-๙]/.test(v) ? "inherit" : MONO; span.style.color = off ? "#64748b" : "#166534"; span.style.fontWeight = off ? "400" : "700"; };
  const state = (n, vals0) => {
    (vals0 || S[n].state).forEach((vals, i) => vals.forEach((v, j) => put(cells[i][j], v)));
    Object.keys(N).forEach((k) => { N[k].sub.textContent = (S[n].subs || {})[k] || cfg.nodes[k][2]; N[k].sub.style.cssText = "white-space:nowrap;" + (/^\d+\.\d+\./.test(N[k].sub.textContent) ? " color:#0f172a; font-weight:700; font-size:0.97em;" : ""); N[k].addr.textContent = (S[n].ips || {})[k] || cfg.nodes[k][5] || ""; });
  };

  const fly = async (s, [from, to, label, color], ms, mine) => {
    const p = el("div", `${CENTER} white-space:nowrap; padding:4px 9px; border-radius:6px; background:${color || s.color}; color:#fff; font-size:0.8rem; font-weight:700; z-index:2; box-shadow:0 2px 6px rgba(15,23,42,.35);`, (/^🔒/.test(label || s.pkt) ? "" : "✉ ") + (label || s.pkt));
    p.className = "flow-pkt"; place(p, to); stage.append(p);
    const [a, b] = [spot(from), spot(to)];
    if (!still.matches) await p.animate([{ left: a[0], top: a[1] }, { left: b[0], top: b[1] }], { duration: ms, easing: "ease-in-out" }).finished.catch(() => {});
    if (mine === run) p.remove();
  };
  const clear = () => { stage.querySelectorAll(".flow-pkt").forEach((p) => p.remove()); Object.values(N).forEach((n) => { n.d.style.boxShadow = ""; }); };

  const go = async (n) => {
    const mine = ++run, s = S[n]; clearTimeout(timer); now = n; clear(); controls();
    title.textContent = s.title; title.style.color = s.color; words.show(n); rows.show(n); kind.textContent = s.kind || ""; kind.style.color = s.color;
    parts.forEach((p, i) => { const on = (s.lit || []).includes(i); p.style.background = on ? "#fde68a" : ""; p.style.color = on ? "#0f172a" : "#64748b"; });
    if (s.before) state(n, s.before); else state(s.pkt ? Math.max(0, n - 1) : n);
    if (s.pkt) {
      for (const hop of s.hops) { await Promise.all(hop.map((h) => fly(s, h, slow ? 1800 : 1000, mine))); if (mine !== run) return; }
      state(n);
    }
    Object.entries(s.glow || {}).forEach(([k, t]) => { N[k].d.style.boxShadow = `0 0 0 5px ${t ? "#cbd5e1" : "#86efac"}`; if (t) N[k].sub.textContent = t; });
    if (!playing) return;
    if (n === END) { playing = false; controls(); return; }
    timer = setTimeout(() => go(n + 1), n === 0 ? 600 : slow ? 12000 : 6000);
  };
  const manual = (n) => { playing = false; go(n); };

  // ปุ่มสร้างครั้งเดียวแล้วปรับสถานะ เพื่อไม่ให้โฟกัสแป้นพิมพ์หลุด
  const paint = (b, on) => { b.setAttribute("aria-pressed", String(on)); b.style.background = on ? "#1e3a8a" : "#fff"; b.style.color = on ? "#fff" : "#0f172a"; };
  const bPlay = button("▶ เล่น", () => { if (playing) { playing = false; clearTimeout(timer); controls(); } else { playing = true; go(now === END ? 0 : now || 1); } });
  const bPrev = button("ก่อนหน้า", () => manual(Math.max(0, now - 1))), bNext = button("ถัดไป", () => manual(Math.min(END, now + 1))), bSlow = button("ช้าลง", () => { slow = !slow; controls(); }, false);
  const tabBtn = S.map((s, i) => button(s.tab, () => manual(i), false)), top = bar(cfg.title), tabs = bar();
  top.append(bPlay, bPrev, bNext, bSlow); tabs.append(...tabBtn);
  function controls() {
    bPlay.textContent = playing ? "⏸ หยุด" : "▶ เล่น"; paint(bSlow, slow); tabBtn.forEach((b, i) => paint(b, i === now));
    [[bPrev, now === 0], [bNext, now === END]].forEach(([b, off]) => { b.setAttribute("aria-disabled", String(off)); b.style.opacity = off ? "0.45" : "1"; });
  }

  frame(root);
  root.replaceChildren(box("flow-bars", top, tabs), stage, caption, box("flow-info", cards, box("flow-data", box("flow-head", "ข้อมูลในข้อความนี้ (แถวสีเหลืองคือจุดสำคัญ)"), rows.g)));
  go(0);
};
