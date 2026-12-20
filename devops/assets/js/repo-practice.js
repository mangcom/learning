/* หน่วยที่ 3: แบบฝึก 3 ชุด — อายุของ Branch, กฎของ main, เลือกสิทธิ์ให้เหมาะกับงาน */
(function () {
  "use strict";
  const el = (tag, style, text) => { const e = document.createElement(tag); if (style) e.style.cssText = style; if (text !== undefined) e.textContent = text; return e; };
  const BTN = "border:1px solid #94a3b8; border-radius:6px; background:#fff; color:#0f172a; padding:6px 12px; font-family:inherit; font-size:0.88rem; cursor:pointer; text-align:left;";
  const frame = (box) => { box.style.cssText = "border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; margin:14px 0; background:#fff;"; };
  const bar = () => el("div", "display:flex; flex-wrap:wrap; gap:8px 16px; align-items:center; padding:10px 12px; background:#f1f5f9; border-bottom:1px solid #cbd5e1; font-size:0.88rem;");
  const button = (text, act, on) => { const b = el("button", BTN + (on ? "background:#1e3a8a; color:#fff; border-color:#1e3a8a;" : ""), text); b.type = "button"; if (on !== undefined) b.setAttribute("aria-pressed", String(!!on)); b.onclick = act; return b; };
  const say = (text, ok = true) => { const d = el("div", `padding:10px 14px; font-size:0.92rem; line-height:1.6; border-top:1px solid #cbd5e1; background:${ok ? "#f0fdf4" : "#fef2f2"}; color:${ok ? "#166534" : "#991b1b"};`, text); d.setAttribute("role", "status"); return d; };

  /* 1) อายุของ Branch: แบบจำลองอย่างง่าย สมมติโอกาสชนกัน 5% ต่อการเปลี่ยนแปลงหนึ่งชิ้น */
  const life = document.getElementById("branch-practice");
  if (life) {
    const HIT = 0.05, v = { people: 4, per: 1, days: 10 };
    const top = bar(), body = el("div", "padding:12px;"), note = el("div");
    const slider = (key, label, min, max) => {
      const l = el("label", "display:flex; gap:8px; align-items:center;"), i = el("input", "width:110px;"), o = el("strong", "min-width:22px;", String(v[key]));
      i.type = "range"; i.min = min; i.max = max; i.value = v[key]; i.setAttribute("aria-label", label);
      i.oninput = () => { v[key] = +i.value; o.textContent = i.value; draw(); };
      l.append(el("span", "", label), i, o); top.append(l);
    };
    const calc = (days) => { const n = (v.people - 1) * v.per * days; return [n, Math.round((1 - Math.pow(1 - HIT, n)) * 100)]; };
    const draw = () => {
      const rows = [["Branch ของคุณ", v.days], ["ถ้ารวมทุกวัน", 1], ["ถ้ารวมทุก 3 วัน", 3]].map(([name, d]) => {
        const [n, pc] = calc(d), c = pc < 25 ? "#15803d" : pc < 60 ? "#b45309" : "#b91c1c", r = el("div", "margin-bottom:10px;"), track = el("div", "height:16px; background:#e2e8f0; border-radius:4px; overflow:hidden;");
        r.append(el("div", "font-size:0.9rem; margin-bottom:3px;", `${name} (${d} วัน): main เดินหน้าไป ${n} ชิ้น โอกาสชนกันอย่างน้อย 1 จุด ${pc}%`));
        track.append(el("div", `height:100%; width:${pc}%; background:${c};`)); r.append(track); return r;
      });
      body.replaceChildren(...rows);
      const pc = calc(v.days)[1];
      note.replaceChildren(say(pc < 25 ? "✓ Branch อายุสั้นพอ ถ้าชนกันก็แก้ได้ง่าย เพราะต่างจาก main ไม่มาก" : "Branch ยิ่งอยู่นาน ยิ่งต่างจาก main ลองลดจำนวนวัน โดยแบ่งงานให้เล็กลง ไม่ใช่เร่งให้เขียนเร็วขึ้น", pc < 25));
    };
    slider("people", "คนในทีม", 2, 10); slider("per", "ชิ้นงานต่อคนต่อวัน", 1, 3); slider("days", "อายุ Branch (วัน)", 1, 15);
    frame(life); life.replaceChildren(top, body, note); draw();
  }

  /* 2) กฎของ main (ตรวจผลกับ GitLab CE 19.6 จริง) */
  const rule = document.getElementById("rule-practice");
  if (rule) {
    const r = { push: 2, merge: 1, force: true, threads: false, pipe: false };
    const WHO = ["No one", "Maintainers", "Developers + Maintainers"];
    const draw = (focus) => {
      const body = el("div", "display:grid; grid-template-columns:repeat(auto-fit,minmax(260px,1fr)); gap:16px; padding:12px;"), left = el("div"), right = el("div"), top = bar();
      top.append(el("strong", "", "กฎของ main"), el("span", "color:#475569;", "ตั้งให้เหตุการณ์ทุกข้อได้ผลที่ควรเป็น"));
      const pick = (key, label, opts) => { const l = el("label", "display:block; margin-bottom:10px; font-size:0.9rem;", label), s = el("select", "display:block; width:100%; margin-top:3px; padding:5px; font-family:inherit;"); s.dataset.k = key; opts.forEach((i) => { const o = el("option", "", WHO[i]); o.value = i; s.append(o); }); s.value = r[key]; s.onchange = () => { r[key] = +s.value; draw(key); }; l.append(s); left.append(l); };
      const check = (key, label) => { const l = el("label", "display:flex; gap:8px; padding:4px 0; font-size:0.9rem; cursor:pointer;"), c = el("input"); c.type = "checkbox"; c.dataset.k = key; c.checked = r[key]; c.onchange = () => { r[key] = c.checked; draw(key); }; l.append(c, el("span", "", label)); left.append(l); };
      pick("push", "Allowed to push and merge", [0, 1, 2]); pick("merge", "Allowed to merge", [1, 2]);
      check("force", "Allowed to force push"); check("threads", "All threads must be resolved"); check("pipe", "Pipelines must succeed");
      const dev = r.merge === 2 || r.push === 2;
      const T = [
        ["Developer ส่งงานเข้า main ตรง ๆ", r.push === 2, false], ["Maintainer แก้ด่วนบน main ตรง ๆ", r.push > 0, false], ["Maintainer เขียนทับประวัติด้วย force push", r.push > 0 && r.force, false],
        ["Developer รวม Merge Request ที่ตรวจครบแล้ว", dev, true], ["รวมทั้งที่ยังมีข้อทักท้วงค้าง", !r.threads, false], ["รวมทั้งที่ผลทดสอบไม่ผ่าน", !r.pipe, false],
      ];
      let wrong = 0;
      right.append(el("div", "font-weight:700; margin-bottom:6px;", "ผลที่จะเกิดขึ้น"));
      for (const [t, got, want] of T) { const ok = got === want; if (!ok) wrong++; right.append(el("div", `padding:5px 8px; margin-bottom:4px; border-radius:5px; font-size:0.88rem; line-height:1.45; background:${ok ? "#f0fdf4" : "#fef2f2"}; color:${ok ? "#166534" : "#991b1b"};`, `${ok ? "✓" : "✗"} ${t}: ${got ? "ทำได้" : "ถูกปฏิเสธ"}${ok ? "" : want ? " (ควรทำได้)" : " (ไม่ควรทำได้)"}`)); }
      right.append(el("div", "padding:5px 8px; border-radius:5px; font-size:0.88rem; line-height:1.45; background:#fffbeb; color:#92400e;", "⚠ ผู้เขียนกดรวมงานตนเองโดยไม่มีใครตรวจ: ทำได้เสมอใน GitLab รุ่นฟรี ต้องใช้ข้อตกลงของทีม"));
      body.append(left, right);
      rule.replaceChildren(top, body, wrong ? say(`ยังไม่ตรง ${wrong} ข้อ`, false) : say("🎉 ครบแล้ว ทุกการเปลี่ยนแปลงต้องผ่าน Merge Request แม้แต่ของหัวหน้าทีม ส่วน Pipelines must succeed จะเปิดจริงในหน่วยที่ 5 เมื่อมี Pipeline แล้ว"));
      if (focus) { const c = rule.querySelector(`[data-k="${focus}"]`); if (c) c.focus(); }
    };
    frame(rule); draw();
  }

  /* 3) เลือกสิทธิ์ให้เหมาะกับงาน */
  const cred = document.getElementById("access-practice");
  if (cred) {
    const KIND = ["SSH Key ส่วนตัว", "Deploy key แบบอ่านอย่างเดียว", "Deploy token", "CI/CD job token", "Project access token", "Role ระดับ Guest"];
    const CASES = [
      ["Kubernetes ต้องดึง Image จาก Registry ของ Project", 2, "Deploy token ที่มีเฉพาะ read_registry ใช้ผ่าน HTTPS ได้ ส่วน Deploy key ใช้กับ Git ผ่าน SSH เท่านั้น"],
      ["มายด์ push งานจากเครื่องของตนเอง", 0, "เป็นคน จึงใช้กุญแจของตนเองที่มี Passphrase ประวัติจะบอกได้ว่าใครเป็นผู้ส่ง"],
      ["ผู้ใช้งานจริงขอแจ้งปัญหาใน Issue โดยต้องไม่เห็น Source", 5, "เป็นคน ให้ Role ต่ำที่สุดที่พอใช้ ใน Project แบบ Private นั้น Guest ดู Issue ได้แต่เปิด Source ไม่ได้"],
      ["เครื่อง Staging ต้อง git pull จาก Project เดียวผ่าน SSH", 1, "เป็นเครื่อง ใช้กุญแจที่ผูกกับ Project นั้นและอ่านได้อย่างเดียว ถ้าเครื่องถูกเจาะ ผู้บุกรุกแก้ Source ไม่ได้"],
      ["บอตสร้าง Release ผ่าน API และต้องทำงานต่อได้แม้คนตั้งลาออก", 4, "ผูกกับ Project ไม่ผูกกับคน กำหนด Role, Scope และวันหมดอายุได้"],
      ["Job ใน Pipeline ส่ง Image เข้า Registry ของ Project เดียวกัน", 3, "GitLab ออกให้ทุก Job และหมดอายุเองเมื่อ Job จบ จึงไม่ต้องเก็บรหัสไว้ที่ใด"],
    ];
    let n = 0, score = 0, picked = null;
    const draw = () => {
      const [task, ans, why] = CASES[n], last = n === CASES.length - 1, top = bar(), opts = el("div", "display:flex; flex-wrap:wrap; gap:8px; padding:12px;");
      top.append(el("strong", "", `งานที่ ${n + 1} จาก ${CASES.length}`), el("span", "color:#475569;", "ควรให้สิทธิ์แบบใด"));
      KIND.forEach((k, i) => { const b = button(k, () => { if (picked !== null) return; picked = i; if (i === ans) score++; draw(); }, picked === null ? undefined : i === ans); if (picked !== null && i !== ans) { b.disabled = true; b.style.opacity = "0.5"; } opts.append(b); });
      const parts = [top, el("div", "padding:14px 12px 4px; font-size:1rem; font-weight:700;", task), opts];
      if (picked !== null) {
        const next = el("div", "padding:10px 12px; text-align:right;");
        next.append(button(last ? "🏁 ดูผลคะแนน" : "ข้อต่อไป →", () => { const go = () => { if (last) { n = 0; score = 0; } else n++; picked = null; draw(); }; if (last && window.Notify) Notify.score(score, CASES.length, go); else go(); }));
        parts.push(say((picked === ans ? "✓ ถูกต้อง " : `✗ ควรใช้ “${KIND[ans]}” `) + why + (last ? ` — ได้ ${score}/${CASES.length} ข้อ` : ""), picked === ans), next);
      }
      cred.replaceChildren(...parts);
    };
    frame(cred); draw();
  }
})();
