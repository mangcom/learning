/* หน่วยที่ 11: แบบฝึก 3 ชุด — ใช้ข้อมูลชนิดใดตอบ, ควรแจ้งเตือนแบบใด, งบความผิดพลาดบอกให้ทำอะไร */
(function () {
  "use strict";
  const el = (tag, style, text) => { const e = document.createElement(tag); if (style) e.style.cssText = style; if (text !== undefined) e.textContent = text; return e; };
  const BTN = "border:1px solid #94a3b8; border-radius:6px; background:#fff; color:#0f172a; padding:6px 12px; font-family:inherit; font-size:0.88rem; cursor:pointer; text-align:left;";
  const frame = (box) => { box.style.cssText = "border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; margin:14px 0; background:#fff;"; };
  const bar = (label) => { const d = el("div", "display:flex; flex-wrap:wrap; gap:8px 12px; align-items:center; padding:10px 12px; background:#f1f5f9; border-bottom:1px solid #cbd5e1; font-size:0.88rem;"); if (label) d.append(el("strong", "", label)); return d; };
  const button = (text, act, on) => { const b = el("button", BTN + (on ? "background:#1e3a8a; color:#fff; border-color:#1e3a8a;" : ""), text); b.type = "button"; if (on !== undefined) b.setAttribute("aria-pressed", String(!!on)); b.onclick = act; return b; };
  const say = (text, kind = "info") => { const c = { ok: ["#f0fdf4", "#166534"], bad: ["#fef2f2", "#991b1b"], info: ["#eff6ff", "#1e3a8a"] }[kind], d = el("div", `padding:10px 14px; font-size:0.92rem; line-height:1.6; border-top:1px solid #cbd5e1; background:${c[0]}; color:${c[1]};`, text); d.setAttribute("role", "status"); return d; };

  // แบบเลือกตอบทีละข้อ ใช้ร่วมกันทั้งสามชุด ข้อที่ขึ้นต้นด้วย $ แสดงเป็นโค้ด
  const quizBox = (box, choices, cases) => {
    let n = 0, score = 0, picked = null;
    const draw = () => {
      const [item, ans, why] = cases[n], last = n === cases.length - 1, opts = el("div", "display:flex; flex-wrap:wrap; gap:8px; padding:12px;");
      choices.forEach((w, i) => { const b = button(w, () => { if (picked !== null) return; picked = i; if (i === ans) score++; draw(); }, picked === null ? undefined : i === ans); if (picked !== null && i !== ans) { b.disabled = true; b.style.opacity = "0.5"; } opts.append(b); });
      const q = item.startsWith("$")
        ? el("pre", "margin:12px 12px 4px; padding:10px 12px; background:#0f172a; color:#e2e8f0; border-radius:6px; font-size:0.85rem; white-space:pre-wrap; overflow-x:auto;", item.slice(1))
        : el("div", "padding:14px 12px 4px; font-weight:700; line-height:1.6;", item);
      const parts = [bar(`ข้อ ${n + 1} จาก ${cases.length}`), q, opts];
      if (picked !== null) {
        const next = el("div", "padding:10px 12px; text-align:right;");
        next.append(button(last ? "🏁 ดูผลคะแนน" : "ข้อต่อไป →", () => { const go = () => { if (last) { n = 0; score = 0; } else n++; picked = null; draw(); }; if (last && window.Notify) Notify.score(score, cases.length, go); else go(); }));
        parts.push(say((picked === ans ? "✓ ถูกต้อง " : `✗ คำตอบคือ “${choices[ans]}” `) + why + (last ? ` — ได้ ${score}/${cases.length} ข้อ` : ""), picked === ans ? "ok" : "bad"), next);
      }
      box.replaceChildren(...parts);
    };
    frame(box); draw();
  };

  const signal = document.getElementById("signal-practice");
  if (signal) quizBox(signal, ["Metric ตัวเลขตามเวลา", "Log บันทึกเหตุการณ์", "Trace เส้นทางของคำขอ", "Probe ลองเข้าจากภายนอก"], [
    ["ในชั่วโมงที่ผ่านมา คำขอกี่ % ได้ 5xx", 0, "เป็นการนับรวมตามเวลา Metric เก็บเป็นตัวนับที่ถูกและเร็ว ไม่ต้องเก็บทุกคำขอ"],
    ["คำขอ GET /api/students ที่ช้า 3 วินาทีเมื่อครู่ ใช้เวลาไปที่ส่วนไหน", 2, "Trace แยกเวลาของแต่ละช่วงในคำขอเดียว เช่น middleware และคำสั่ง SQL จึงเห็นว่าช้าที่ใด"],
    ["ทำไมคำขอนี้ได้ 500 ข้อความผิดพลาดว่าอะไร", 1, "ข้อความผิดพลาดเฉพาะครั้งอยู่ใน Log ในหน่วยนี้ Log มี trace_id จึงกดต่อไปที่ Trace ได้"],
    ["ไม่มีใครใช้ระบบตอนตีสอง แต่อยากรู้ว่าเว็บยังเข้าได้", 3, "ไม่มีคำขอก็ไม่มี Metric ของคำขอ blackbox บนเครื่อง mon ลองเข้า /api/health ทุก 15 วินาทีจึงรู้ได้"],
    ["ดิสก์ของ production เพิ่มขึ้นวันละเท่าไร อีกกี่วันจะเต็ม", 0, "ตัวเลขที่เปลี่ยนตามเวลา ดูแนวโน้มจาก Metric ของ host_metrics ได้"],
    ["หลังขึ้นรุ่น 1.5.0 ผู้ใช้คนหนึ่งบอกว่าบันทึกคะแนนไม่ได้ อยากรู้ว่าเกิดกับคำขอของเขาเมื่อใด", 1, "ค้น Log ด้วยเส้นทางและช่วงเวลา แล้วดู service_version ที่ติดมาทุกบรรทัด"],
  ]);

  const alerting = document.getElementById("alert-practice");
  if (alerting) quizBox(alerting, ["ไม่ต้องแจ้ง ดูในแผงพอ", "critical ต้องมีคนลงมือทันที", "warning เปิดงานแก้ในเวลาทำงาน"], [
    ["CPU ของ staging สูง 90% อยู่ 5 นาที แต่ผู้ใช้ยังใช้ได้ปกติ", 0, "ผู้ใช้ไม่ได้รับผล แจ้งไปก็ไม่มีอะไรให้ทำ ถ้าแจ้งบ่อย คนจะเริ่มไม่อ่านการแจ้งเตือนทั้งหมด"],
    ["ใช้งบความผิดพลาดเร็ว 14 เท่า ทั้งใน 1 ชั่วโมงและ 5 นาทีล่าสุด", 1, "อัตรานี้ งบ 28 วันจะหมดในราว 2 วัน และยังเกิดอยู่ตอนนี้ ต้องมีคนดูทันที"],
    ["ใช้งบเร็ว 6 เท่าต่อเนื่องมา 6 ชั่วโมง", 2, "ยังไม่ด่วนถึงขั้นปลุกคน แต่ถ้าปล่อยไว้ งบจะหมดในราว 5 วัน จึงเปิดงานให้ทีมแก้"],
    ["ดิสก์ของ production ใช้ไป 87% เพิ่มวันละ 1%", 2, "ยังมีเวลาหลายวัน แต่ต้องมีคนจัดการก่อนเต็ม เพราะฐานข้อมูลจะหยุดเขียนทันที"],
    ["blackbox เข้า https://app.../api/health ไม่ได้ติดต่อกัน 2 นาที", 1, "ผู้ใช้ทุกคนได้รับผลแน่นอน ไม่ว่าสาเหตุจะเป็นอะไร"],
    ["คำขอหนึ่งครั้งได้ 500 แล้วครั้งต่อไปปกติ", 0, "หนึ่งครั้งยังอยู่ในงบ SLO มีไว้เพื่อยอมให้ล้มได้บ้างโดยไม่ต้องปลุกใคร"],
  ]);

  const budget = document.getElementById("budget-practice");
  if (budget) quizBox(budget, ["Deploy ต่อตามปกติ", "ชะลอ งานความเสถียรมาก่อน", "หยุดขึ้นฟีเจอร์ใหม่ จนกว่างบจะกลับมา"], [
    ["งบเหลือ 85% ทีมอยากขึ้นฟีเจอร์ใหม่สองอย่างในสัปดาห์นี้", 0, "งบเหลือมาก แปลว่าระบบเสถียรกว่าที่สัญญา ทีมกล้าเปลี่ยนได้ งบมีไว้ใช้"],
    ["งบติดลบ 20% เพราะเหตุการณ์ฐานข้อมูลล่มเมื่อวาน", 2, "ระบบผิดสัญญากับผู้ใช้แล้ว ตามนโยบายใน slo.md ทีมหยุดฟีเจอร์ แล้วทำงานจาก Postmortem ก่อน"],
    ["งบเหลือ 30% และลดลงทุกครั้งที่ Deploy", 1, "Deploy เองเป็นสาเหตุ ควรเพิ่มการทดสอบหรือขึ้นทีละน้อย ก่อนเร่งฟีเจอร์ต่อ"],
    ["งบเหลือ 100% ตลอด 3 เดือน ไม่เคยมีข้อผิดพลาดเลย", 0, "อาจตั้งเป้าสูงเกินจำเป็น หรือวัดไม่ครอบคลุม ควรทบทวน SLO แต่ไม่ใช่เหตุให้ชะลองาน"],
    ["งบเหลือ 5% แต่ต้องขึ้นรุ่นที่แก้ช่องโหว่ CRITICAL", 0, "รุ่นที่ทำให้ระบบปลอดภัยหรือเสถียรขึ้นได้รับยกเว้นเสมอ นโยบายต้องเขียนข้อยกเว้นนี้ไว้ชัด"],
  ]);
})();
