/* หน่วยที่ 12: แบบฝึก 3 ชุด — ควรให้ AI ทำไหม, ทีมแบบใด, อ่านผลก่อนและหลัง */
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

  const ai = document.getElementById("ai-practice");
  if (ai) quizBox(ai, ["ทำได้ ผ่านด่านเดิม", "ต้องตัดข้อมูลก่อน", "ไม่ควรทำ"], [
    ["ให้ AI อธิบาย Log ของงาน test-api ที่ล้ม ซึ่งมีเพียงชื่อไฟล์ทดสอบและข้อความ assert", 0, "Log นี้ไม่มีความลับหรือข้อมูลผู้ใช้ และ AI แค่อธิบาย คนยังเป็นผู้แก้ผ่าน Merge Request ตามปกติ"],
    ["วางไฟล์ .env.prod ทั้งไฟล์ ให้ AI หาว่าทำไม API ต่อฐานข้อมูลไม่ได้", 1, "ไฟล์นี้มี DB_PASSWORD และ JWT_SECRET ข้อมูลที่ส่งออกไปแล้วดึงคืนไม่ได้ ส่งเฉพาะชื่อตัวแปรกับข้อความผิดพลาด ถ้าเผลอส่งไปแล้ว ต้องเปลี่ยนความลับทั้งหมดทันที"],
    ["ให้ Agent ถือกุญแจ SSH ของ production เพื่อแก้เหตุเองตอนกลางคืนโดยไม่ต้องปลุกใคร", 2, "สิทธิ์มากเกินไป (Excessive agency) ถ้า Agent ตีความผิดหรือถูกข้อความใน Log หลอก ความเสียหายเกิดกับผู้ใช้ทันที ให้ช่วยอ่านและเสนอได้ แต่คนเป็นผู้ลงมือ"],
    ["ให้ AI ร่างงานใหม่ใน .gitlab-ci.yml ที่สร้างรายงานความครอบคลุมของการทดสอบ", 0, "เป็นการร่างงานที่ต้องผ่าน Merge Request, ด่านของ Pipeline และคนตรวจอยู่แล้ว คนที่ส่งงานต้องเข้าใจทุกบรรทัด"],
    ["ส่ง Log ของ API ที่มีชื่อและคะแนนของนักศึกษา ให้ AI สรุปเส้นเวลาของเหตุ", 1, "ข้อมูลส่วนบุคคลห้ามออกนอกองค์กร ตัดชื่อ รหัส และคะแนนออกก่อน เส้นเวลาใช้เพียงเวลา ข้อความผิดพลาด และ trace_id ก็พอ"],
    ["ตั้งให้ AI รวม Merge Request เข้า main เองเมื่อ Pipeline ผ่าน โดยไม่มีคนตรวจ", 2, "ข้ามกติกาการตรวจของทีม ด่านอัตโนมัติจับได้เฉพาะสิ่งที่มีคนเขียนให้ตรวจ ข้อผิดพลาดด้านความหมายหรือความปลอดภัยที่ไม่มีการทดสอบจะหลุดถึงผู้ใช้"],
  ]);

  const team = document.getElementById("team-practice");
  if (team) quizBox(team, ["Stream-aligned", "Platform", "Enabling", "Complicated subsystem"], [
    ["ทีม 4 คนที่ดูแลระบบบันทึกคะแนนตั้งแต่รับความต้องการจากครูจนขึ้น Production และรับเหตุเอง", 0, "ส่งของถึงผู้ใช้กลุ่มหนึ่งตั้งแต่ต้นจนจบ ทีมส่วนใหญ่ขององค์กรควรเป็นแบบนี้"],
    ["ทีมที่ดูแล GitLab, Runner, Registry และชิ้นส่วน Pipeline กลางให้ทุกทีมในวิทยาลัยใช้เอง", 1, "ทำบริการให้ทีมอื่นใช้เองได้ ผู้ใช้คือทีมพัฒนา จึงต้องดูแลเหมือนผลิตภัณฑ์"],
    ["ผู้เชี่ยวชาญความปลอดภัยเข้าไปช่วยทีมระบบลงทะเบียนตั้งด่านสแกน 2 สัปดาห์ แล้วไปช่วยทีมอื่นต่อ", 2, "ช่วยชั่วคราวจนทีมทำเองได้แล้วถอยออก ไม่ได้รับงานไปทำแทนตลอด"],
    ["ทีมที่ดูแลส่วนคำนวณเกรดตามระเบียบการวัดผลที่ซับซ้อน ซึ่งทีมอื่นเรียกใช้ผ่าน API", 3, "ต้องใช้ความรู้เฉพาะทางลึก แยกออกมาเพื่อไม่ให้ทุกทีมต้องเรียนระเบียบทั้งหมด"],
    ["ทีมที่สร้าง Project template ซึ่งมี Pipeline, การสแกน และ observability พร้อมใช้ สำหรับระบบใหม่", 1, "Template คือ Golden path ชิ้นหนึ่ง ทีมใหม่เริ่มได้ทันทีโดยไม่ต้องตั้งเองทุกอย่าง"],
  ]);

  const read = document.getElementById("read-practice");
  if (read) quizBox(read, ["ดีขึ้นจริง", "เร็วขึ้นแต่ไม่นิ่ง", "ยังสรุปไม่ได้"], [
    ["Lead time จาก 2 วันเหลือ 4.3 ชม. ติดตั้งจาก 1 เป็น 3 ครั้ง/สัปดาห์ อัตราล้มจาก 25% เหลือ 15% และกู้คืนจาก 2 ชม. เหลือ 12 นาที", 0, "ทั้งความคล่องตัวและความนิ่งดีขึ้นพร้อมกัน ควรอ่านคู่กับงบความผิดพลาดเพื่อยืนยันว่าผู้ใช้รู้สึกเหมือนกัน"],
    ["ติดตั้งจาก 1 เป็น 10 ครั้ง/สัปดาห์ แต่อัตราล้มจาก 10% เป็น 40%", 1, "ส่งของถี่ขึ้นแต่พังบ่อยขึ้นมาก ควรเพิ่มการทดสอบหรือลดขนาดงาน ก่อนเร่งความเร็วต่อ"],
    ["ทั้งเทอมติดตั้ง Production เพียง 2 ครั้ง และสำเร็จทั้งสองครั้ง", 2, "ข้อมูลน้อยเกินไป อัตราล้ม 0% จาก 2 ครั้งไม่มีความหมาย ให้รายงานตามจริงและหาว่าทำไมติดตั้งน้อย"],
    ["Lead time ลดจาก 1 วันเหลือ 2 ชม. เพราะทีมปิดงาน test-api ใน Pipeline และอัตราล้มขึ้นเป็น 30%", 1, "ความเร็วได้มาจากการตัดด่านตรวจ ข้อผิดพลาดจึงไปถึงผู้ใช้แทน"],
    ["ทีม A ติดตั้ง 8 ครั้ง/สัปดาห์ ทีม B ติดตั้ง 3 ครั้ง/สัปดาห์ ทีม A จึงเก่งกว่า", 2, "ระบบและผู้ใช้ต่างกัน เทียบข้ามทีมไม่ได้ และถ้าใช้จัดอันดับ คนจะปรับตัวเลขแทนการปรับงาน ให้เทียบกับอดีตของทีมตัวเอง"],
  ]);
})();
