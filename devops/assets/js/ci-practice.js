/* หน่วยที่ 5: แบบฝึก 3 ชุด — จำลอง Pipeline, หาเส้นทางที่ช้าที่สุด, เลือก Runner ให้งาน */
(function () {
  "use strict";
  const el = (tag, style, text) => { const e = document.createElement(tag); if (style) e.style.cssText = style; if (text !== undefined) e.textContent = text; return e; };
  const BTN = "border:1px solid #94a3b8; border-radius:6px; background:#fff; color:#0f172a; padding:6px 12px; font-family:inherit; font-size:0.88rem; cursor:pointer; text-align:left;";
  const frame = (box) => { box.style.cssText = "border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; margin:14px 0; background:#fff;"; };
  const bar = (label) => { const d = el("div", "display:flex; flex-wrap:wrap; gap:8px 12px; align-items:center; padding:10px 12px; background:#f1f5f9; border-bottom:1px solid #cbd5e1; font-size:0.88rem;"); if (label) d.append(el("strong", "", label)); return d; };
  const button = (text, act, on) => { const b = el("button", BTN + (on ? "background:#1e3a8a; color:#fff; border-color:#1e3a8a;" : ""), text); b.type = "button"; if (on !== undefined) b.setAttribute("aria-pressed", String(!!on)); b.onclick = act; return b; };
  const say = (text, kind = "info") => { const c = { ok: ["#f0fdf4", "#166534"], bad: ["#fef2f2", "#991b1b"], info: ["#eff6ff", "#1e3a8a"] }[kind], d = el("div", `padding:10px 14px; font-size:0.92rem; line-height:1.6; border-top:1px solid #cbd5e1; background:${c[0]}; color:${c[1]};`, text); d.setAttribute("role", "status"); return d; };

  /* 1) เหตุการณ์ใดทำให้งานใดทำงาน */
  const pipe = document.getElementById("pipeline-practice");
  if (pipe) {
    const EVENTS = { push: "push ขึ้น Branch งาน", mr: "เปิดหรือแก้ Merge Request", main: "รวมเข้า main" };
    const FAULTS = { none: "ไม่มี", test: "การทดสอบ API ไม่ผ่าน", build: "Dockerfile ผิด" };
    let ev = "mr", bad = "none";
    const draw = () => {
      const a = bar("เหตุการณ์:"), b = bar("ข้อผิดพลาดในโค้ด:"), body = el("div", "display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:14px; padding:12px;");
      for (const k in EVENTS) a.append(button(EVENTS[k], () => { ev = k; draw(); }, k === ev));
      for (const k in FAULTS) b.append(button(FAULTS[k], () => { bad = k; draw(); }, k === bad));
      const runs = ev !== "push", red = runs && bad === "test", build = ev !== "main" ? "ไม่อยู่ในรอบนี้" : red ? "ถูกข้าม" : bad === "build" ? "ล้มเหลว" : "ผ่าน";
      const LOOK = { "ผ่าน": ["#f0fdf4", "#166534", "✓"], "ล้มเหลว": ["#fef2f2", "#991b1b", "✗"] };
      const col = (name, jobs) => { const c = el("div"); c.append(el("div", "font-weight:700; margin-bottom:6px;", name)); for (const [j, st] of jobs) { const k = LOOK[st] || ["#f1f5f9", "#475569", "–"], r = el("div", `display:flex; justify-content:space-between; gap:8px; padding:7px 10px; margin-bottom:4px; border-radius:6px; font-size:0.86rem; background:${k[0]}; color:${k[1]};`); r.append(el("span", "font-family:Consolas,monospace;", j), el("strong", "", `${k[2]} ${st}`)); c.append(r); } return c; };
      const ok = runs ? "ผ่าน" : "ไม่อยู่ในรอบนี้";
      body.append(col("Stage: check", [["test-api", red ? "ล้มเหลว" : ok], ["check-web", ok], ["check-deploy", ok]]), col("Stage: build", [["build-images", build]]));
      const msg = ev === "push" ? ["ไม่มี Pipeline เพราะ workflow กำหนดให้เริ่มเมื่อมี Merge Request หรือเมื่อ main เปลี่ยน จึงไม่รันซ้ำสองรอบ"]
        : ev === "mr" ? (red ? ["✓ ระบบทำหน้าที่ถูกต้อง: ปุ่ม Merge ถูกล็อก ข้อผิดพลาดยังไม่ถึงเพื่อนร่วมทีม", "ok"] : bad === "build" ? ["Pipeline เป็นสีเขียว แต่ Dockerfile ยังผิดอยู่! งานสร้าง Image ทำเฉพาะบน main จึงยังไม่รู้ ลองเปลี่ยนเหตุการณ์เป็น “รวมเข้า main”", "bad"] : ["ทุกงานผ่าน รวมได้เมื่อเพื่อนตรวจแล้ว"])
        : red ? ["✗ main เสีย ทั้งทีมต้องหยุดและแก้ก่อน ไม่มี Image ใหม่เกิดขึ้น เครื่องจริงจึงยังปลอดภัย", "bad"] : bad === "build" ? ["✗ พบช้าไปหนึ่งขั้น นี่คือราคาของการไม่ให้ Runner ที่มีสิทธิ์สูงรับงานจาก Merge Request ทีมต้องเลือกว่าจะแลกแบบใด", "bad"] : ["✓ ได้ Image ชุดเดียวพร้อม release.env ที่ระบุ Digest สำหรับติดตั้ง", "ok"];
      pipe.replaceChildren(a, b, body, say(...msg));
    };
    frame(pipe); draw();
  }

  /* 2) เส้นทางที่ช้าที่สุด: เวลางานจากการวัดจริง ส่วนการแบ่งงานเป็นค่าสมมติ */
  const time = document.getElementById("time-practice");
  if (time) {
    let slots = 1, split = false, par = false;
    const plan = (jobs, start) => { // วางงานลงช่องที่ว่างก่อน
      const free = Array(slots).fill(start); let end = start;
      const out = jobs.map(([n, d]) => { const i = free.indexOf(Math.min(...free)), s = free[i]; free[i] = s + d; end = Math.max(end, s + d); return [n, s, d]; });
      return [out, end];
    };
    const draw = () => {
      const a = bar("ทำพร้อมกันได้:"), b = bar("ปรับปรุง:"), body = el("div", "padding:12px;");
      [1, 2, 3].forEach((n) => a.append(button(`${n} งาน`, () => { slots = n; draw(); }, n === slots)));
      b.append(button("แบ่งชุดทดสอบเป็น 2 งาน", () => { split = !split; draw(); }, split), button("แยกสร้าง api กับ web", () => { par = !par; draw(); }, par));
      const [c, t1] = plan([...(split ? [["test-api 1/2", 17], ["test-api 2/2", 17]] : [["test-api", 26]]), ["check-web", 5], ["check-deploy", 5]], 0);
      const [d, t2] = plan(par ? [["build api", 30], ["build web", 22]] : [["build-images", 44]], t1);
      for (const [n, s, w] of [...c, ...d]) {
        const r = el("div", "display:grid; grid-template-columns:110px 1fr; gap:8px; align-items:center; margin-bottom:5px; font-size:0.82rem;"), track = el("div", "position:relative; height:22px; background:#f1f5f9; border-radius:4px;");
        track.append(el("div", `position:absolute; top:0; bottom:0; left:${(s / 100) * 100}%; width:${w}%; min-width:26px; border-radius:4px; background:${n.startsWith("build") ? "#b45309" : "#1d4ed8"}; color:#fff; text-align:center; line-height:22px;`, w));
        r.append(el("span", "font-family:Consolas,monospace;", n), track); body.append(r);
      }
      body.append(el("div", "font-weight:700; margin-top:8px;", `รวมประมาณ ${t2} วินาที (เดิม 80)`));
      const msg = slots === 1 ? "ทำทีละงาน ทุกงานจึงต่อแถวกัน" : slots === 3 && !split && !par ? "เพิ่มช่องที่ 3 แล้วไม่เร็วขึ้น เพราะต้องรองานที่ช้าที่สุดของแต่ละ Stage อยู่ดี" : t2 <= 47 ? "เร็วที่สุดของแบบฝึกนี้ เพราะลดงานที่อยู่บนเส้นทางที่ช้าที่สุดทั้งสอง Stage และมีช่องพอให้ทำพร้อมกัน" : "ดูว่างานใดเป็นตัวกำหนดเวลาของแต่ละ Stage แล้วปรับที่งานนั้น งานอื่นเร็วขึ้นก็ไม่ช่วย";
      time.replaceChildren(a, b, body, say(msg, t2 <= 47 ? "ok" : "info"));
    };
    frame(time); draw();
  }

  /* 3) งานนี้ควรใช้ Runner ใด */
  const run = document.getElementById("runner-practice");
  if (run) {
    const WHERE = ["Runner build", "Runner test", "ไม่ควรให้ Pipeline ทำเอง"];
    const CASES = [
      ["ทดสอบโค้ดจาก Merge Request ของเพื่อนร่วมทีม", 1, "โค้ดนี้ยังไม่มีใครตรวจ จึงต้องรันในที่ที่ไม่มีสิทธิ์พิเศษและไม่มีความลับ"],
      ["สร้าง Image จาก main แล้วส่งเข้า Registry", 0, "ต้องใช้ Docker ที่มีสิทธิ์สูง แต่โค้ดผ่านการตรวจและอยู่ใน Branch ที่ป้องกันแล้ว"],
      ["ตรวจรูปแบบไฟล์ Compose ใน Branch งาน", 1, "อ่านไฟล์อย่างเดียว ไม่ต้องเปิด Docker daemon จึงไม่ต้องใช้สิทธิ์สูง"],
      ["ลบฐานข้อมูล Production เพื่อเริ่มใหม่", 2, "ย้อนกลับไม่ได้ ต้องมีคนตัดสินใจ มีข้อมูลสำรอง และมีบันทึก ไม่ใช่งานที่เริ่มเองเมื่อมีคน push"],
      ["รันสคริปต์ที่ผู้ไม่รู้จักส่งมาใน Project สาธารณะ", 2, "ผู้เขียนสั่งเครื่องของเราได้ทุกอย่างที่งานนั้นทำได้ รวมถึงเข้าเครือข่ายภายใน ต้องให้ผู้ดูแลอ่านและอนุมัติก่อนรัน"],
    ];
    let n = 0, score = 0, picked = null;
    const draw = () => {
      const [item, ans, why] = CASES[n], last = n === CASES.length - 1, top = bar(`ข้อ ${n + 1} จาก ${CASES.length}`), opts = el("div", "display:flex; flex-wrap:wrap; gap:8px; padding:12px;");
      WHERE.forEach((w, i) => { const b = button(w, () => { if (picked !== null) return; picked = i; if (i === ans) score++; draw(); }, picked === null ? undefined : i === ans); if (picked !== null && i !== ans) { b.disabled = true; b.style.opacity = "0.5"; } opts.append(b); });
      const parts = [top, el("div", "padding:14px 12px 4px; font-weight:700;", item), opts];
      if (picked !== null) {
        const next = el("div", "padding:10px 12px; text-align:right;");
        next.append(button(last ? "🏁 ดูผลคะแนน" : "ข้อต่อไป →", () => { const go = () => { if (last) { n = 0; score = 0; } else n++; picked = null; draw(); }; if (last && window.Notify) Notify.score(score, CASES.length, go); else go(); }));
        parts.push(say((picked === ans ? "✓ ถูกต้อง " : `✗ คำตอบคือ ${WHERE[ans]} `) + why + (last ? ` — ได้ ${score}/${CASES.length} ข้อ` : ""), picked === ans ? "ok" : "bad"), next);
      }
      run.replaceChildren(...parts);
    };
    frame(run); draw();
  }
})();
