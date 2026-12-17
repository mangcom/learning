/* จำลอง GitHub Actions: แก้ไฟล์ → push → ระบบตรวจ → Merge → เผยแพร่ (หน่วยที่ 11)
   ใช้ตัวตรวจเดียวกับที่นักเรียนใช้จริง: assets/lab/check-site.mjs */
(function () {
  "use strict";
  const box = document.getElementById("actions-practice");
  if (!box) return;
  const START = {
    "index.html": '<title>แผนกไอที</title>\n<h1>แผนกไอที</h1>\n<a href="about.html">เกี่ยวกับแผนก</a>\n<a href="contact.html">ติดต่อ</a>\n',
    "about.html": '<title>Document</title>\n<h1>เกี่ยวกับแผนก</h1>\n<img src="images/Lab.jpg" alt="ห้องปฏิบัติการ">\n<a href="index.html">หน้าแรก</a>\n',
    "contact.html": '<title>ติดต่อแผนก</title>\n<h1>ติดต่อแผนก</h1>\n<p>อาคาร 3 ชั้น 2</p>\n<a href="/index.html">หน้าแรก</a>\n<a href="abuot.html">เกี่ยวกับแผนก</a>\n',
  };
  const el = (tag, style, text) => { const e = document.createElement(tag); if (style) e.style.cssText = style; if (text !== undefined) e.textContent = text; return e; };
  const MONO = "font-family:Consolas,monospace; font-size:0.85rem;";
  const button = (text, act, off, main) => {
    const b = el("button", `border:1px solid ${main ? "#15803d" : "#94a3b8"}; border-radius:6px; background:${main ? "#15803d" : "#fff"}; color:${main ? "#fff" : "#0f172a"}; padding:6px 14px; font-family:inherit; font-size:0.88rem; cursor:${off ? "default" : "pointer"}; opacity:${off ? 0.4 : 1};`, text);
    b.type = "button"; b.disabled = !!off; b.onclick = act;
    return b;
  };
  let files, open, runs, result, live, changed, check, failed = false;
  // อ่านเป็นข้อความก่อน เพราะบางเซิร์ฟเวอร์ไม่รู้จักไฟล์ .mjs
  const ready = fetch("assets/lab/check-site.mjs").then((r) => { if (!r.ok) throw new Error(r.status); return r.text(); })
    .then((t) => import(URL.createObjectURL(new Blob([t], { type: "text/javascript" })))).then((m) => { check = m.checkSite; }).catch(() => { failed = true; });

  function push() {
    const all = new Map(Object.entries(files));
    all.set("images/lab.jpg", "");
    runs++; changed = false;
    result = check(all);
    draw();
  }
  function merge() { live = { ...files }; open = "index.html"; draw(); }

  function draw() {
    const head = el("div", "display:flex; justify-content:space-between; gap:8px; flex-wrap:wrap; padding:10px 14px; background:#f1f5f9; border-bottom:1px solid #cbd5e1;");
    head.append(el("strong", "", "ปรับปรุงเว็บแผนก #31 — โดย มายด์"), el("span", `font-weight:700; color:${live ? "#7e22ce" : "#15803d"};`, live ? "Merged" : "Open"));
    const tabs = el("div", "display:flex; gap:6px; flex-wrap:wrap; padding:10px 14px 0;");
    for (const f of Object.keys(files)) {
      const b = button(f, () => { open = f; draw(); });
      if (f === open) { b.style.background = "#e0e7ff"; b.style.borderColor = "#4f46e5"; }
      b.style.fontFamily = "Consolas,monospace"; b.setAttribute("aria-pressed", String(f === open));
      tabs.append(b);
    }
    const edit = el("div", "padding:8px 14px;"), area = el("textarea", MONO + "width:100%; box-sizing:border-box; height:130px; border:1px solid #94a3b8; border-radius:6px; padding:8px; line-height:1.5; color:#0f172a; background:#fff;");
    area.value = files[open]; area.spellcheck = false; area.readOnly = !!live; area.setAttribute("aria-label", "เนื้อหาไฟล์ " + open);
    const ok = result && !result.length && !changed;
    const bar = el("div", "display:flex; gap:8px; flex-wrap:wrap; padding:0 14px 12px;");
    const mergeBtn = button("Merge pull request", merge, !ok || live, true);
    area.oninput = () => { files[open] = area.value; changed = true; mergeBtn.disabled = true; mergeBtn.style.opacity = 0.4; };
    edit.append(el("div", "font-size:0.8rem; color:#475569; margin-bottom:4px;", "นอกจากนี้ยังมีรูป images/lab.jpg"), area);
    bar.append(button("▶ Try it Yourself: git push", push, !check || live, true), mergeBtn, button("↺ เริ่มใหม่", () => { reset(); draw(); }));
    const log = el("div", MONO + "background:#0b1120; color:#e2e8f0; padding:12px 14px; line-height:1.6; overflow-wrap:anywhere;");
    log.setAttribute("role", "status");
    const line = (t, c) => log.append(el("div", "min-height:1.4em; color:" + (c || "#e2e8f0"), t));
    if (!result) line(failed ? "โหลดตัวตรวจไม่สำเร็จ ลองรีเฟรชหน้า" : "ยังไม่มีการตรวจ กด git push เพื่อส่งงานขึ้น PR", "#94a3b8");
    else {
      line(`ครั้งที่ ${runs} · check`, "#fcd34d");
      line("✓ Set up job", "#86efac"); line("✓ Run actions/checkout@v7", "#86efac");
      line(`${result.length ? "✗" : "✓"} ตรวจลิงก์และรูป`, result.length ? "#fca5a5" : "#86efac");
      line("  Run node tools/check-site.mjs", "#94a3b8");
      result.forEach((p) => line(`  ✗ ${p.file}:${p.line} ${p.text}`));
      if (result.length) { line(`  ไม่ผ่าน: พบ ${result.length} จุด จาก 3 หน้า`); line("  Error: Process completed with exit code 1.", "#fca5a5"); line("Merge ไม่ได้ จนกว่าการตรวจจะผ่าน", "#fcd34d"); }
      else line("  ✓ ผ่าน: ตรวจ 3 หน้า");
    }
    box.replaceChildren(head, tabs, edit, bar, log);
    if (live) {
      line("main · deploy", "#fcd34d"); line("✓ Upload artifact", "#86efac"); line("✓ Deploy to GitHub Pages", "#86efac");
      const web = el("div", "border-top:2px solid #16a34a;"), f = el("iframe", "display:block; width:100%; height:170px; border:0; background:#fff;");
      f.title = "เว็บที่เผยแพร่แล้ว"; f.setAttribute("sandbox", "");
      f.srcdoc = "<style>body{font-family:Sarabun,Tahoma,sans-serif;margin:12px}h1{font-size:1.4rem}a{pointer-events:none;margin-right:12px}</style>" + live[open];
      web.append(el("div", MONO + "padding:6px 14px; background:#e2e8f0; color:#0f172a; overflow-wrap:anywhere;", "🌐 https://ton-it.github.io/team-web/" + (open === "index.html" ? "" : open)), f);
      box.append(web);
    }
  }
  function reset() { files = { ...START }; open = "index.html"; runs = 0; result = null; live = null; changed = false; }
  box.style.cssText = "border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; margin:14px 0; background:#fff;";
  reset(); draw();
  ready.then(draw);
})();
