/* ตัวเล่นภาพเคลื่อนไหวของข้อความในเครือข่าย ใช้ร่วมกันทุกหน่วย (ต้องโหลด practice-kit.js ก่อน)
   FlowPlayer(id, {
     title, height, name?,                      name = ส่วนของชื่อที่เน้นได้ด้วย lit ของแต่ละฉาก
     nodes: { key: [ชื่อ, สี, คำรอง, x%, y%] }, lines: [[key, key]],
     cards: [[หัวข้อ, สี, [ชื่อช่อง]]],
     scenes: [{ tab, title, text, color, pkt, hops, kind, glow, subs, lit, state, rows }]
   })
   hops  = ช่วงที่วิ่งต่อกัน แต่ละช่วงมีหลายเส้นพร้อมกันได้ [[ [จาก, ถึง, ป้าย?, สี?], ... ], ...]
   glow  = เครื่องที่เรืองแสงเมื่อข้อความไปถึง ค่าว่างเป็นสีเขียว มีข้อความเป็นสีเทาและแทนคำรอง
   state = ค่าในการ์ดหลังจบฉาก ขึ้นต้นด้วย - แสดงเป็นสีเทา
   rows  = [ช่อง, ค่า, ความหมาย, เน้น] หรือ ["#หัวข้อ"] */
window.FlowPlayer = function (id, cfg) {
  "use strict";
  const root = document.getElementById(id);
  if (!root) return;
  const { el, frame, bar, button } = window.PracticeKit, S = cfg.scenes, END = S.length - 1;
  const still = window.matchMedia("(prefers-reduced-motion: reduce)");
  const CENTER = "position:absolute; transform:translate(-50%,-50%); text-align:center; line-height:1.4;", MONO = "Consolas,monospace";
  let now = 0, playing = false, slow = false, run = 0, timer = 0;

  // เวทีวางตำแหน่งเป็นเปอร์เซ็นต์ จึงย่อได้บนโทรศัพท์
  const stage = el("div", `position:relative; height:${cfg.height}px; background:#f8fafc; overflow:hidden;`), N = {};
  stage.setAttribute("aria-hidden", "true");
  const at = (k) => [cfg.nodes[k][3] + "%", cfg.nodes[k][4] + "%"], spot = (k) => [`clamp(48px, ${at(k)[0]}, calc(100% - 48px))`, at(k)[1]], place = (e, k) => { [e.style.left, e.style.top] = spot(k); };
  stage.innerHTML = '<svg width="100%" height="100%" style="position:absolute; inset:0;"><g stroke="#94a3b8" stroke-width="2">' + cfg.lines.map(([a, b]) => `<line x1="${at(a)[0]}" y1="${at(a)[1]}" x2="${at(b)[0]}" y2="${at(b)[1]}"/>`).join("") + "</g></svg>";
  Object.entries(cfg.nodes).forEach(([k, [name, color]]) => {
    const d = el("div", `${CENTER} min-width:72px; padding:8px 4px; border:2px solid ${color}; border-radius:8px; background:#fff; font-size:0.78rem; color:#334155; transition:box-shadow .25s;`), sub = el("div", "white-space:nowrap;");
    d.append(el("strong", `color:${color}; font-size:0.88rem;`, name), sub); place(d, k); stage.append(d); N[k] = { d, sub };
  });
  const kind = el("div", "position:absolute; left:10px; top:8px; font-size:0.8rem; font-weight:700;"); stage.append(kind);

  // วางทุกฉากซ้อนในช่องเดียวกัน ความสูงจึงคงที่และหน้าเว็บไม่กระตุกขณะเล่น
  const stack = (make) => { const g = el("div", "display:grid;"), items = S.map((s) => { const d = make(s); d.style.gridArea = "1 / 1"; d.style.minWidth = "0"; g.append(d); return d; }); return { g, show: (n) => items.forEach((d, i) => { d.style.visibility = i === n ? "visible" : "hidden"; }) }; };
  const caption = el("div", "padding:12px 14px; border-top:1px solid #cbd5e1;"), title = el("div", "font-weight:700; font-size:1.02rem;"), live = el("div", "");
  live.setAttribute("aria-live", "polite"); live.append(title);
  const parts = (cfg.name || []).map((p) => el("span", "padding:2px 3px; border-radius:4px;", p));
  if (parts.length) { const n = el("div", `font-family:${MONO}; font-size:1.05rem; font-weight:700; margin-bottom:6px; overflow-wrap:anywhere;`); n.append(...parts); caption.append(n); }
  const words = stack((s) => el("div", "line-height:1.65; font-size:0.94rem;", s.text)); caption.append(live, words.g);

  const rows = stack((s) => {
    const d = el("div", "");
    s.rows.forEach(([k, v, why, hot]) => {
      if (k[0] === "#") { d.append(el("div", "padding:5px 14px; background:#e2e8f0; font-weight:700; font-size:0.84rem;", k.slice(1))); return; }
      const r = el("div", `display:flex; flex-wrap:wrap; gap:0 12px; padding:5px 14px; border-top:1px solid #e2e8f0; font-size:0.86rem; line-height:1.55; ${hot ? "background:#fef9c3;" : ""}`);
      r.append(el("span", "flex:0 0 165px; color:#334155;", k), el("span", `flex:1 1 170px; font-weight:700; font-family:${MONO}; white-space:pre-line; overflow-wrap:anywhere;`, v), el("span", "flex:1 1 210px; color:#475569;", why)); d.append(r);
    });
    return d;
  });

  const cards = el("div", "display:flex; flex-wrap:wrap; gap:10px; padding:12px 14px; border-top:1px solid #cbd5e1; background:#f8fafc;");
  const cells = cfg.cards.map(([head, color, names]) => {
    const c = el("div", `flex:1 1 260px; min-width:0; padding:8px 12px; border-left:4px solid ${color}; background:#fff; font-size:0.86rem; line-height:1.6;`); c.append(el("strong", `color:${color};`, head)); cards.append(c);
    return names.map((n) => { const r = el("div", "display:flex; gap:8px;"), v = el("span", "flex:1; min-width:0; overflow-wrap:anywhere;"); r.append(el("span", "flex:0 0 84px; color:#475569;", n), v); c.append(r); return v; });
  });
  const put = (span, raw) => { const off = raw[0] === "-", v = off ? raw.slice(1) : raw; span.textContent = v; span.style.fontFamily = /[ก-๙]/.test(v) ? "inherit" : MONO; span.style.color = off ? "#64748b" : "#166534"; span.style.fontWeight = off ? "400" : "700"; };
  const state = (n) => {
    S[n].state.forEach((vals, i) => vals.forEach((v, j) => put(cells[i][j], v)));
    Object.keys(N).forEach((k) => { N[k].sub.textContent = (S[n].subs || {})[k] || cfg.nodes[k][2]; });
  };

  const fly = async (s, [from, to, label, color], ms, mine) => {
    const p = el("div", `${CENTER} white-space:nowrap; padding:4px 9px; border-radius:6px; background:${color || s.color}; color:#fff; font-size:0.8rem; font-weight:700; z-index:2; box-shadow:0 2px 6px rgba(15,23,42,.35);`, "✉ " + (label || s.pkt));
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
    state(s.pkt ? Math.max(0, n - 1) : n);
    if (s.pkt) {
      for (const hop of s.hops) { await Promise.all(hop.map((h) => fly(s, h, slow ? 1800 : 1000, mine))); if (mine !== run) return; }
      state(n);
      Object.entries(s.glow || {}).forEach(([k, t]) => { N[k].d.style.boxShadow = `0 0 0 5px ${t ? "#cbd5e1" : "#86efac"}`; if (t) N[k].sub.textContent = t; });
    }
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
  root.replaceChildren(top, tabs, stage, caption, cards, el("div", "padding:8px 14px; background:#1e293b; color:#fff; font-weight:700; font-size:0.9rem;", "ข้อมูลในข้อความนี้ (แถวสีเหลืองคือจุดสำคัญ)"), rows.g);
  go(0);
};
