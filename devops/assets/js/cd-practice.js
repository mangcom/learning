/* หน่วยที่ 7: แบบฝึก 3 ชุด — Delivery หรือ Deployment, เปรียบเทียบวิธีปล่อยรุ่น, ลำดับการเปลี่ยนฐานข้อมูล */
(function () {
  "use strict";
  const el = (tag, style, text) => { const e = document.createElement(tag); if (style) e.style.cssText = style; if (text !== undefined) e.textContent = text; return e; };
  const BTN = "border:1px solid #94a3b8; border-radius:6px; background:#fff; color:#0f172a; padding:6px 12px; font-family:inherit; font-size:0.88rem; cursor:pointer; text-align:left;";
  const frame = (box) => { box.style.cssText = "border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; margin:14px 0; background:#fff;"; };
  const bar = (label) => { const d = el("div", "display:flex; flex-wrap:wrap; gap:8px 12px; align-items:center; padding:10px 12px; background:#f1f5f9; border-bottom:1px solid #cbd5e1; font-size:0.88rem;"); if (label) d.append(el("strong", "", label)); return d; };
  const button = (text, act, on) => { const b = el("button", BTN + (on ? "background:#1e3a8a; color:#fff; border-color:#1e3a8a;" : ""), text); b.type = "button"; if (on !== undefined) b.setAttribute("aria-pressed", String(!!on)); b.onclick = act; return b; };
  const say = (text, kind = "info") => { const c = { ok: ["#f0fdf4", "#166534"], bad: ["#fef2f2", "#991b1b"], info: ["#eff6ff", "#1e3a8a"] }[kind], d = el("div", `padding:10px 14px; font-size:0.92rem; line-height:1.6; border-top:1px solid #cbd5e1; background:${c[0]}; color:${c[1]};`, text); d.setAttribute("role", "status"); return d; };

  // แบบเลือกตอบทีละข้อ ใช้ร่วมกันสองชุด
  const quizBox = (box, choices, cases) => {
    let n = 0, score = 0, picked = null;
    const draw = () => {
      const [item, ans, why] = cases[n], last = n === cases.length - 1, opts = el("div", "display:flex; flex-wrap:wrap; gap:8px; padding:12px;");
      choices.forEach((w, i) => { const b = button(w, () => { if (picked !== null) return; picked = i; if (i === ans) score++; draw(); }, picked === null ? undefined : i === ans); if (picked !== null && i !== ans) { b.disabled = true; b.style.opacity = "0.5"; } opts.append(b); });
      const parts = [bar(`ข้อ ${n + 1} จาก ${cases.length}`), el("div", "padding:14px 12px 4px; font-weight:700; line-height:1.6;", item), opts];
      if (picked !== null) {
        const next = el("div", "padding:10px 12px; text-align:right;");
        next.append(button(last ? "🏁 ดูผลคะแนน" : "ข้อต่อไป →", () => { const go = () => { if (last) { n = 0; score = 0; } else n++; picked = null; draw(); }; if (last && window.Notify) Notify.score(score, cases.length, go); else go(); }));
        parts.push(say((picked === ans ? "✓ ถูกต้อง " : `✗ คำตอบคือ “${choices[ans]}” `) + why + (last ? ` — ได้ ${score}/${cases.length} ข้อ` : ""), picked === ans ? "ok" : "bad"), next);
      }
      box.replaceChildren(...parts);
    };
    frame(box); draw();
  };

  const kind = document.getElementById("kind-practice");
  if (kind) quizBox(kind, ["ยังไม่ใช่ทั้งสองแบบ", "Continuous Delivery", "Continuous Deployment"], [
    ["ทุก Commit บน main ถูกทดสอบและได้ Image พร้อมใช้ แต่จะขึ้น Production ได้ต้องรอคนกดปุ่ม", 1, "พร้อมปล่อยได้ทุกเมื่อ การตัดสินใจว่าเมื่อใดเป็นของคน นี่คือสิ่งที่หน่วยนี้สร้าง"],
    ["ผ่านการทดสอบแล้วขึ้น Production เองทันทีโดยไม่มีใครกด", 2, "ทุกการเปลี่ยนที่ผ่านด่านไปถึงผู้ใช้เอง ต้องมีการทดสอบและการเฝ้าระวังที่เชื่อถือได้มาก"],
    ["Pipeline สร้าง Image ได้ แต่การติดตั้งต้องให้ช่างคนเดียวที่รู้ขั้นตอน SSH เข้าไปทำเองทุกครั้ง", 0, "ขั้นติดตั้งยังขึ้นกับคนคนเดียว ถ้าเขาไม่อยู่ก็ปล่อยไม่ได้ จึงยังไม่พร้อมปล่อยทุกเมื่อ"],
    ["ทีมกดปล่อย Production เดือนละครั้งตามรอบประชุม แต่ทุกครั้งใช้ปุ่มเดียวกันและเคยทดสอบบน Staging แล้ว", 1, "ความถี่เป็นการตัดสินใจทางธุรกิจ สิ่งสำคัญคือพร้อมปล่อยได้ทันทีถ้าต้องการ"],
  ]);

  /* เปรียบเทียบวิธีปล่อยรุ่น บนเครื่อง 4 ตัว */
  const strat = document.getElementById("strategy-practice");
  if (strat) {
    const S = {
      recreate: ["Recreate", [["o", "o", "o", "o"], ["-", "-", "-", "-"], ["n", "n", "n", "n"]], "ปิดของเก่าทั้งหมดก่อนเปิดของใหม่ ง่ายที่สุด แต่มีช่วงที่ใช้ไม่ได้ ระบบของเราบน Compose ตอนนี้เป็นแบบนี้", "มีช่วงหยุด", "ไม่ต้องเพิ่ม", "ทุกคนพร้อมกัน", "ติดตั้งรุ่นเดิมใหม่"],
      rolling: ["Rolling", [["o", "o", "o", "o"], ["n", "o", "o", "o"], ["n", "n", "o", "o"], ["n", "n", "n", "o"], ["n", "n", "n", "n"]], "เปลี่ยนทีละเครื่อง เครื่องที่เหลือรับงานแทน ค่าเริ่มต้นของ Kubernetes (หน่วยที่ 10) ระหว่างทางมีสองรุ่นทำงานพร้อมกัน", "ไม่มี", "เพิ่มเล็กน้อย", "ค่อย ๆ เพิ่ม", "ค่อย ๆ ย้อน"],
      bluegreen: ["Blue-Green", [["o", "o", "o", "o", "·", "·", "·", "·"], ["o", "o", "o", "o", "n", "n", "n", "n"], ["o", "o", "o", "o", "N", "N", "N", "N"]], "เตรียมชุดใหม่ครบแล้วสลับทางเข้าทีเดียว ชุดเก่ายังอยู่จึงสลับกลับได้ในไม่กี่วินาที แลกกับทรัพยากรสองเท่า", "ไม่มี", "สองเท่าช่วงสลับ", "ทุกคนพร้อมกัน", "สลับกลับทันที"],
      canary: ["Canary", [["o", "o", "o", "o"], ["N", "o", "o", "o"], ["N", "N", "o", "o"], ["N", "N", "N", "N"]], "ให้ผู้ใช้ส่วนน้อยลองก่อน ดูตัวเลขข้อผิดพลาด แล้วจึงขยาย ต้องมีระบบวัดผลที่ดี (หน่วยที่ 11)", "ไม่มี", "เพิ่มเล็กน้อย", "ส่วนน้อยก่อน", "หยุดขยายแล้วถอย"],
    };
    let k = "recreate", t = 0;
    const draw = () => {
      const [name, frames, note, down, cost, risk, back] = S[k], top = bar("วิธี:"), body = el("div", "padding:12px;");
      for (const key in S) top.append(button(S[key][0], () => { k = key; t = 0; draw(); }, key === k));
      const row = el("div", "display:flex; flex-wrap:wrap; gap:6px; margin-bottom:10px;");
      for (const c of frames[t]) { const look = { o: ["#dbeafe", "#1e3a8a", "รุ่นเดิม"], n: ["#fef3c7", "#92400e", "รุ่นใหม่ (ยังไม่รับงาน)"], N: ["#dcfce7", "#166534", "รุ่นใหม่ รับงาน"], "-": ["#fee2e2", "#991b1b", "ไม่มีเครื่องรับงาน"], "·": ["#f1f5f9", "#94a3b8", "ว่าง"] }[c]; const b = el("div", `width:66px; height:46px; border-radius:6px; background:${look[0]}; color:${look[1]}; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:0.8rem; text-align:center;`, c === "o" ? "เดิม" : c === "-" ? "หยุด" : c === "·" ? "" : "ใหม่"); b.title = look[2]; row.append(b); }
      if (k === "recreate") frames[t].forEach((c, i) => { if (c === "n") row.children[i].textContent = "ใหม่"; });
      const ctl = el("div", "display:flex; gap:8px; align-items:center; margin-bottom:10px;");
      ctl.append(button("← ก่อนหน้า", () => { t = Math.max(0, t - 1); draw(); }), button("ถัดไป →", () => { t = Math.min(frames.length - 1, t + 1); draw(); }), el("span", "font-size:0.86rem; color:#475569;", `ขั้น ${t + 1} จาก ${frames.length}`));
      const tb = el("div", "display:grid; grid-template-columns:repeat(auto-fit,minmax(150px,1fr)); gap:8px; font-size:0.84rem;");
      [["ช่วงหยุดให้บริการ", down], ["เครื่องที่ต้องเพิ่ม", cost], ["ผู้ใช้ที่เจอรุ่นเสีย", risk], ["การย้อนกลับ", back]].forEach(([a, b]) => { const c = el("div", "border:1px solid #e2e8f0; border-radius:6px; padding:8px;"); c.append(el("div", "color:#64748b;", a), el("strong", "", b)); tb.append(c); });
      body.append(row, ctl, tb);
      strat.replaceChildren(top, body, say(note));
    };
    frame(strat); draw();
  }

  /* ลำดับขั้นของ Expand and Contract: เปลี่ยนชื่อคอลัมน์ name เป็น full_name โดยไม่หยุดระบบ */
  const db = document.getElementById("db-practice");
  if (db) {
    const RIGHT = ["เพิ่มคอลัมน์ full_name (ยังว่างได้)", "ปล่อยแอปที่เขียนทั้งสองคอลัมน์ อ่านจาก name", "คัดลอกข้อมูลเก่าจาก name ไป full_name", "ปล่อยแอปที่อ่านจาก full_name", "ลบคอลัมน์ name หลังมั่นใจว่าไม่มีใครใช้"];
    const WRONG = ["เปลี่ยนชื่อคอลัมน์ทันทีด้วย RENAME COLUMN", "ลบคอลัมน์ name ทันที"];
    let done = [], msg = ["เลือกขั้นถัดไปทีละขั้น ระหว่างทางแอปรุ่นเก่าและใหม่ต้องทำงานได้ทั้งคู่ เพราะการปล่อยและการย้อนรุ่นไม่ได้เกิดพร้อมกันทุกเครื่อง"];
    const draw = () => {
      const top = bar(`ทำแล้ว ${done.length} จาก ${RIGHT.length} ขั้น`), list = el("ol", "margin:10px 12px 0 32px; padding:0; line-height:1.8;"), opts = el("div", "display:flex; flex-wrap:wrap; gap:8px; padding:12px;");
      done.forEach((d) => list.append(el("li", "color:#166534;", d)));
      if (done.length < RIGHT.length) {
        const pool = [...RIGHT.slice(done.length), ...WRONG].sort((a, b) => (a.length * 7 + a.charCodeAt(3)) % 11 - (b.length * 7 + b.charCodeAt(3)) % 11);
        pool.forEach((o) => opts.append(button(o, () => {
          if (o === RIGHT[done.length]) { done.push(o); msg = done.length === RIGHT.length ? ["✓ ครบ ทุกขั้นย้อนกลับได้ และไม่มีช่วงที่แอปรุ่นใดรุ่นหนึ่งพัง ใช้เวลาหลายรอบการปล่อย ซึ่งคือราคาของการไม่หยุดระบบ", "ok"] : ["✓ ถูกต้อง เลือกขั้นถัดไป", "ok"]; }
          else msg = [WRONG.includes(o) ? "✗ แอปรุ่นที่ยังทำงานอยู่จะหาคอลัมน์ไม่พบทันที และย้อนรุ่นไม่ได้เพราะข้อมูลเปลี่ยนไปแล้ว" : "✗ ยังเร็วไป มีขั้นที่ต้องทำก่อน", "bad"];
          draw();
        })));
      } else opts.append(button("↺ ทำใหม่", () => { done = []; msg = ["เลือกขั้นถัดไปทีละขั้น"]; draw(); }));
      db.replaceChildren(top, list, opts, say(...msg));
    };
    frame(db); draw();
  }
})();
