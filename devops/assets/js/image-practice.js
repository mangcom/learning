/* หน่วยที่ 4: แบบฝึก 3 ชุด — ลำดับใน Dockerfile, Tag กับ Digest, ของแต่ละอย่างควรอยู่ที่ไหน */
(function () {
  "use strict";
  const el = (tag, style, text) => { const e = document.createElement(tag); if (style) e.style.cssText = style; if (text !== undefined) e.textContent = text; return e; };
  const BTN = "border:1px solid #94a3b8; border-radius:6px; background:#fff; color:#0f172a; padding:6px 12px; font-family:inherit; font-size:0.88rem; cursor:pointer; text-align:left;";
  const MONO = "font-family:Consolas,monospace;";
  const frame = (box) => { box.style.cssText = "border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; margin:14px 0; background:#fff;"; };
  const bar = () => el("div", "display:flex; flex-wrap:wrap; gap:8px 12px; align-items:center; padding:10px 12px; background:#f1f5f9; border-bottom:1px solid #cbd5e1; font-size:0.88rem;");
  const button = (text, act, on) => { const b = el("button", BTN + (on ? "background:#1e3a8a; color:#fff; border-color:#1e3a8a;" : ""), text); b.type = "button"; if (on !== undefined) b.setAttribute("aria-pressed", String(!!on)); b.onclick = act; return b; };
  const say = (text, kind = "ok") => { const c = { ok: ["#f0fdf4", "#166534"], bad: ["#fef2f2", "#991b1b"], info: ["#eff6ff", "#1e3a8a"] }[kind], d = el("div", `padding:10px 14px; font-size:0.92rem; line-height:1.6; border-top:1px solid #cbd5e1; background:${c[0]}; color:${c[1]};`, text); d.setAttribute("role", "status"); return d; };

  /* 1) ลำดับใน Dockerfile (เวลาจากการวัดจริงกับ Score API) */
  const cache = document.getElementById("cache-practice");
  if (cache) {
    const CHANGE = { code: "แก้ไฟล์ใน src", pkg: "เพิ่มแพ็กเกจ", base: "Image ฐานออกรุ่นใหม่" };
    // [บรรทัด, ทำใหม่เมื่อสิ่งใดเปลี่ยน]
    const FILES = [
      ["แบบที่ 1: คัดลอกทั้งหมดก่อน", [["FROM node:24-alpine", ["base"]], ["COPY . .", ["code", "pkg"]], ["RUN npm ci", []], ['CMD ["node", "src/server.js"]', []]], { code: 23, pkg: 21, base: 21 }],
      ["แบบที่ 2: สิ่งที่เปลี่ยนน้อยอยู่ก่อน", [["FROM node:24-alpine", ["base"]], ["COPY package.json package-lock.json ./", ["pkg"]], ["RUN npm ci --omit=dev", []], ["COPY src ./src", ["code"]], ['CMD ["node", "src/server.js"]', []]], { code: 2.5, pkg: 9, base: 9 }],
    ];
    let what = "code";
    const draw = () => {
      const top = bar(), body = el("div", "display:grid; grid-template-columns:repeat(auto-fit,minmax(270px,1fr)); gap:14px; padding:12px;");
      top.append(el("strong", "", "สิ่งที่เปลี่ยน:")); for (const k in CHANGE) top.append(button(CHANGE[k], () => { what = k; draw(); }, k === what));
      for (const [name, steps, time] of FILES) {
        const col = el("div"); let redo = false; col.append(el("div", "font-weight:700; margin-bottom:6px;", name));
        for (const [line, when] of steps) {
          if (when.includes(what)) redo = true;
          const r = el("div", `display:flex; justify-content:space-between; gap:8px; padding:6px 8px; margin-bottom:3px; border-radius:5px; font-size:0.8rem; background:${redo ? "#fef2f2" : "#f0fdf4"}; color:${redo ? "#991b1b" : "#166534"};`);
          r.append(el("span", MONO + "overflow-wrap:anywhere;", line), el("strong", "white-space:nowrap;", redo ? "ทำใหม่" : "ใช้ของเดิม")); col.append(r);
        }
        col.append(el("div", "margin-top:6px; font-weight:700;", `ใช้เวลาประมาณ ${time[what]} วินาที`)); body.append(col);
      }
      cache.replaceChildren(top, body, say(what === "code" ? "งานที่ทำบ่อยที่สุดคือแก้โค้ด แบบที่ 1 ต้องติดตั้งแพ็กเกจใหม่ทุกครั้ง ทั้งที่รายการแพ็กเกจไม่ได้เปลี่ยน" : what === "pkg" ? "ต้องติดตั้งแพ็กเกจใหม่ทั้งสองแบบ ซึ่งถูกต้องแล้ว" : "เมื่อฐานเปลี่ยน ทุกชั้นด้านบนต้องสร้างใหม่ จึงได้รับการแก้ช่องโหว่ของฐานไปด้วย", "info"));
    };
    frame(cache); draw();
  }

  /* 2) Tag กับ Digest */
  const tag = document.getElementById("tag-practice");
  if (tag) {
    const D1 = "sha256:31dd…f594", D2 = "sha256:13d9…9902";
    let pin = false, step = 0;
    const reset = () => { step = 0; draw(); };
    const box = (name, digest, note) => { const c = digest === D1 ? "#1d4ed8" : digest === D2 ? "#b91c1c" : "#64748b", d = el("div", `border:2px solid ${c}; border-radius:8px; padding:10px; text-align:center;`); d.append(el("div", "font-weight:700;", name), el("div", `${MONO} font-size:0.84rem; color:${c}; margin:4px 0;`, digest || "ยังไม่ได้ติดตั้ง"), el("div", "font-size:0.82rem; color:#475569;", note)); return d; };
    const draw = () => {
      const top = bar(), boxes = el("div", "display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:12px; padding:12px;"), acts = el("div", "display:flex; flex-wrap:wrap; gap:8px; padding:0 12px 12px;");
      top.append(el("strong", "", "ไฟล์ release.env อ้างด้วย:"), button("Tag  api:1.0.0", () => { pin = false; reset(); }, !pin), button("Tag + Digest  api:1.0.0@sha256:31dd…", () => { pin = true; reset(); }, pin));
      boxes.append(box("Registry: api:1.0.0 ชี้ไปที่", step >= 2 ? D2 : D1, step >= 2 ? "ถูกเขียนทับแล้ว" : "รุ่นที่ทีมตรวจ"), box("Staging", step >= 1 ? D1 : "", step >= 1 ? "ทดสอบผ่าน" : ""), box("Production", step >= 3 ? (pin ? D1 : D2) : "", step >= 3 ? (pin ? "ชุดเดียวกับที่ทดสอบ" : "ของที่ไม่มีใครทดสอบ") : ""));
      ["1. ติดตั้งบน Staging และทดสอบ", "2. มีคน push ทับ Tag 1.0.0", "3. ติดตั้งบน Production"].forEach((t, i) => { const b = button(t, () => { step = i + 1; draw(); }); if (step !== i) { b.disabled = true; b.style.opacity = "0.5"; } acts.append(b); });
      acts.append(button("↺ เริ่มใหม่", reset));
      const msg = [["กดทีละขั้น แล้วลองเปลี่ยนวิธีอ้างอิงเทียบกัน", "info"], ["Staging ได้ Image ที่ทีมตรวจแล้ว", "info"], ["ชื่อยังเป็น 1.0.0 เหมือนเดิม แต่ของข้างในเป็นคนละชุด", "info"], pin ? ["✓ Digest คำนวณจากเนื้อหา เปลี่ยนแม้ตัวอักษรเดียวก็ได้ค่าใหม่ Production จึงได้ชุดที่ทดสอบแล้วแน่นอน", "ok"] : ["✗ Production ได้ของที่ไม่เคยผ่านการทดสอบ โดยไม่มีข้อความเตือน เพราะ Tag เป็นเพียงป้ายที่ย้ายได้", "bad"]][step];
      tag.replaceChildren(top, boxes, acts, say(...msg));
    };
    frame(tag); draw();
  }

  /* 3) ของแต่ละอย่างควรอยู่ที่ไหน */
  const place = document.getElementById("place-practice");
  if (place) {
    const WHERE = ["ใน Image", "ใน .env บนเครื่อง", "ใน Volume", "ใน Git", "ไม่ส่งขึ้นเครื่องแม่ข่าย"];
    const CASES = [
      ["รหัสผ่านฐานข้อมูลของ Production", 1, "ต่างกันทุกสภาพแวดล้อมและเป็นความลับ ถ้าอยู่ใน Image ทุกคนที่ดึงได้ก็อ่านได้ ถ้าอยู่ใน Git ก็ติดอยู่ในประวัติ"],
      ["โค้ดของ API และแพ็กเกจที่ใช้ตอนรัน", 0, "เป็นตัวระบบเอง ต้องเหมือนกันทุกเครื่องและไม่เปลี่ยนหลังสร้าง"],
      ["ไฟล์ข้อมูลของ PostgreSQL", 2, "ต้องอยู่รอดเมื่อ Container ถูกแทนที่ด้วยรุ่นใหม่ และต้องสำรองแยก"],
      ["ชุดทดสอบและ devDependencies", 4, "ใช้ตอนตรวจงานเท่านั้น ยิ่งมีของในเครื่องจริงมาก ยิ่งมีช่องโหว่ให้ดูแลมาก"],
      ["Tag และ Digest ของรุ่นที่ติดตั้งอยู่", 3, "ไม่ใช่ความลับ และต้องตอบได้ว่าใครเปลี่ยนรุ่นเมื่อใด จึงควรผ่าน Merge Request"],
      ["ใบรับรอง HTTPS ที่ Caddy ขอมาเอง", 2, "ระบบสร้างระหว่างทำงานและต้องเก็บไว้ใช้ต่อ ถ้าหายจะต้องขอใหม่ทุกครั้งที่เปลี่ยน Container"],
    ];
    let n = 0, score = 0, picked = null;
    const draw = () => {
      const [item, ans, why] = CASES[n], last = n === CASES.length - 1, top = bar(), opts = el("div", "display:flex; flex-wrap:wrap; gap:8px; padding:12px;");
      top.append(el("strong", "", `ข้อ ${n + 1} จาก ${CASES.length}`), el("span", "color:#475569;", "ควรอยู่ที่ใด"));
      WHERE.forEach((w, i) => { const b = button(w, () => { if (picked !== null) return; picked = i; if (i === ans) score++; draw(); }, picked === null ? undefined : i === ans); if (picked !== null && i !== ans) { b.disabled = true; b.style.opacity = "0.5"; } opts.append(b); });
      const parts = [top, el("div", "padding:14px 12px 4px; font-weight:700;", item), opts];
      if (picked !== null) {
        const next = el("div", "padding:10px 12px; text-align:right;");
        next.append(button(last ? "🏁 ดูผลคะแนน" : "ข้อต่อไป →", () => { const go = () => { if (last) { n = 0; score = 0; } else n++; picked = null; draw(); }; if (last && window.Notify) Notify.score(score, CASES.length, go); else go(); }));
        parts.push(say((picked === ans ? "✓ ถูกต้อง " : `✗ ควรอยู่${WHERE[ans]} `) + why + (last ? ` — ได้ ${score}/${CASES.length} ข้อ` : ""), picked === ans ? "ok" : "bad"), next);
      }
      place.replaceChildren(...parts);
    };
    frame(place); draw();
  }
})();
