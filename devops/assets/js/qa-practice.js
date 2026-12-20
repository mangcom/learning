/* หน่วยที่ 6: แบบฝึก 3 ชุด — ชั้นของการทดสอบ, ตำแหน่งของด่าน, การทดสอบที่ผลไม่แน่นอน */
(function () {
  "use strict";
  const el = (tag, style, text) => { const e = document.createElement(tag); if (style) e.style.cssText = style; if (text !== undefined) e.textContent = text; return e; };
  const BTN = "border:1px solid #94a3b8; border-radius:6px; background:#fff; color:#0f172a; padding:6px 12px; font-family:inherit; font-size:0.88rem; cursor:pointer; text-align:left;";
  const frame = (box) => { box.style.cssText = "border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; margin:14px 0; background:#fff;"; };
  const bar = (label) => { const d = el("div", "display:flex; flex-wrap:wrap; gap:8px 12px; align-items:center; padding:10px 12px; background:#f1f5f9; border-bottom:1px solid #cbd5e1; font-size:0.88rem;"); if (label) d.append(el("strong", "", label)); return d; };
  const button = (text, act, on) => { const b = el("button", BTN + (on ? "background:#1e3a8a; color:#fff; border-color:#1e3a8a;" : ""), text); b.type = "button"; if (on !== undefined) b.setAttribute("aria-pressed", String(!!on)); b.onclick = act; return b; };
  const say = (text, kind = "info") => { const c = { ok: ["#f0fdf4", "#166534"], bad: ["#fef2f2", "#991b1b"], info: ["#eff6ff", "#1e3a8a"] }[kind], d = el("div", `padding:10px 14px; font-size:0.92rem; line-height:1.6; border-top:1px solid #cbd5e1; background:${c[0]}; color:${c[1]};`, text); d.setAttribute("role", "status"); return d; };

  // แบบเลือกตอบทีละข้อ ใช้ร่วมกันทั้งสามชุด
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

  const pyr = document.getElementById("pyramid-practice");
  if (pyr) quizBox(pyr, ["ทดสอบหน่วย (Unit)", "ทดสอบ API กับฐานข้อมูลจริง", "ทดสอบทั้งระบบ (End-to-End)"], [
    ["getGrade(79) ต้องได้ B", 0, "ทดสอบฟังก์ชันเดียว ไม่ต้องมีฐานข้อมูลหรือเครือข่าย เร็วมาก จึงควรมีมากที่สุด"],
    ["เปิดเบราว์เซอร์ เข้าสู่ระบบเป็นครู แก้คะแนน แล้วเห็นตัวเลขใหม่บนหน้าจอ", 2, "ผ่านทุกชั้นตั้งแต่หน้าเว็บถึงฐานข้อมูล มั่นใจมากแต่ช้าและพังง่าย ควรมีเฉพาะเส้นทางสำคัญไม่กี่เส้น"],
    ["POST /api/students ด้วย Token ของนักเรียน ต้องได้ 403 และข้อมูลในตารางไม่เปลี่ยน", 1, "ตรวจว่าส่วนต่าง ๆ ของ API ทำงานร่วมกับ PostgreSQL ได้จริง ชุด score-system มีแบบนี้ 4 ไฟล์"],
    ["isValidScore(59.5) ต้องได้ false", 0, "ตรวจกฎข้อเดียวที่ขอบของข้อมูล เขียนได้หลายกรณีโดยแทบไม่เสียเวลา"],
    ["หลังติดตั้ง Staging เรียก /api/health ผ่าน HTTPS แล้วต้องได้เลขรุ่นที่เพิ่งติดตั้ง", 2, "เป็นการทดสอบทั้งระบบแบบสั้นที่สุด (Smoke test) ซึ่ง deploy-app ในหน่วยที่ 7 ทำทุกครั้ง"],
  ]);

  const gate = document.getElementById("gate-practice");
  if (gate) quizBox(gate, ["หยุดตั้งแต่ใน Merge Request", "หยุดบน main ก่อนสร้าง Image", "แสดงผลให้เห็น แต่ไม่หยุด"], [
    ["การทดสอบหน่วยไม่ผ่าน 1 ข้อ", 0, "รู้ผลเร็วและชัดเจน ต้องกันไม่ให้รวมเข้า main ตั้งแต่แรก"],
    ["ESLint พบ console.log ในสคริปต์สร้างบัญชีครู (ระดับ warn)", 2, "อาจมีเหตุผลที่ดี ให้คนตัดสินใจใน Review ถ้าทุก warning หยุด Pipeline คนจะเริ่มปิดกติกาทิ้ง"],
    ["SonarQube Community พบ Bug ใหม่", 1, "รุ่น Community วิเคราะห์ได้เฉพาะ Branch หลัก จึงหยุดหลังรวม แต่ยังทันก่อนสร้าง Image และก่อนถึง Staging"],
    ["Coverage ของ Branch ลดต่ำกว่า 80% ตามที่ทีมตกลง", 0, "Vitest หยุดเองเมื่อต่ำกว่าเกณฑ์ใน vitest.config.mjs จึงรู้ผลตั้งแต่ Merge Request"],
    ["Pipeline ของ Merge Request ใช้เวลานานขึ้นจาก 45 วินาทีเป็น 3 นาที", 2, "ควรติดตามเป็นตัวเลขของทีม ถ้าปล่อยให้ช้าลงเรื่อย ๆ คนจะรวมงานน้อยลง แต่ไม่ใช่เหตุให้ปฏิเสธงาน"],
  ]);

  const flaky = document.getElementById("flaky-practice");
  if (flaky) quizBox(flaky, ["ขึ้นกับเวลาหรือวันที่", "ข้อมูลค้างจากการทดสอบอื่น", "ไม่ได้รอ (await) งานที่ทำแบบ Async", "เรียกบริการภายนอกจริง"], [
    ["บางครั้งผ่าน บางครั้งได้ undefined โดยไม่มีอะไรเปลี่ยน และเครื่องที่ช้ากว่าล้มบ่อยกว่า", 2, "การทดสอบจบก่อนงานเสร็จ ต้อง await ผลทุกครั้ง การเพิ่มเวลารอเป็นเพียงการซ่อนปัญหา"],
    ["ผ่านทุกวัน ยกเว้นวันที่ 31 และวันสิ้นเดือนกุมภาพันธ์", 0, "ส่งวันที่เข้าไปในฟังก์ชัน หรือใช้ vi.setSystemTime() ให้ทุกครั้งเห็นเวลาเดียวกัน"],
    ["ล้มเฉพาะช่วงที่ Docker Hub ช้า ข้อความคือ timeout", 3, "การทดสอบไม่ควรขึ้นกับระบบที่ทีมควบคุมไม่ได้ ให้จำลองบริการนั้น หรือแยกเป็นการทดสอบอีกชุด"],
    ["รันไฟล์เดียวผ่าน แต่รันพร้อมไฟล์อื่นแล้วจำนวนนักเรียนไม่ตรง", 1, "ทุกการทดสอบต้องเริ่มจากข้อมูลชุดเดียวกัน ชุด score-system ใช้ resetDb() และรันทีละไฟล์ด้วยเหตุนี้"],
  ]);
})();
