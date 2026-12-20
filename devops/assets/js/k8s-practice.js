/* หน่วยที่ 10: แบบฝึก 3 ชุด — เลือก Object ให้ตรงงาน, Probe แบบใดรับมือ, เปลี่ยนระบบด้วยวิธีใดเมื่อใช้ GitOps */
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

  const objects = document.getElementById("object-practice");
  if (objects) quizBox(objects, ["Deployment", "StatefulSet", "Service", "Secret", "HTTPRoute", "NetworkPolicy"], [
    ["ผู้ใช้เข้า /api ต้องไปที่ api ส่วนหน้าอื่นไปที่ web", 4, "เส้นทางจากประตูหน้าไปยัง Service เป็นหน้าที่ของ HTTPRoute ทีมของแอปแก้ได้เองโดยไม่ต้องแตะ Gateway"],
    ["PostgreSQL ต้องมีชื่อคงที่และดิสก์ของตัวเอง แม้ถูกสร้างใหม่", 1, "StatefulSet ให้ Pod ชื่อ db-0 คงที่ และผูกกับดิสก์ของตัวเองผ่าน volumeClaimTemplates"],
    ["ไม่ให้ Pod อื่นนอกจาก api เชื่อมต่อฐานข้อมูลที่พอร์ต 5432", 5, "NetworkPolicy กำหนดว่าใครเข้าถึง Pod ใดได้ โดยดูจากป้ายของ Pod ต้นทาง"],
    ["web ต้องมี 2 ตัวเสมอ และเปลี่ยนรุ่นทีละตัว", 0, "Deployment ดูแลจำนวน Pod ที่เหมือนกัน และทำ Rolling update ตาม strategy"],
    ["เก็บ JWT_SECRET แยกจาก Image และไม่ให้อยู่ใน Git", 3, "Secret เก็บค่าลับให้ Pod อ่านเป็นตัวแปร ในหน่วยนี้สร้างด้วยมือครั้งเดียว ไม่ใส่ใน deploy repo"],
    ["api ต้องเรียกฐานข้อมูลด้วยชื่อ db โดยไม่สนใจว่า Pod ของฐานข้อมูลได้ IP อะไร", 2, "Service ให้ชื่อและที่อยู่คงที่ แล้วส่งต่อไปยัง Pod ที่ตรงกับ selector และพร้อมใช้งาน"],
  ]);

  const probes = document.getElementById("probe-practice");
  if (probes) quizBox(probes, ["readinessProbe", "livenessProbe", "ทั้งสองแบบ", "ไม่ใช่งานของ Probe"], [
    ["api เชื่อมฐานข้อมูลไม่ได้ชั่วคราว ไม่ควรได้รับคำขอ แต่ไม่ควรถูกเริ่มใหม่", 0, "readiness ถอด Pod ออกจาก Service จนกว่าจะพร้อม การเริ่ม api ใหม่ไม่ได้ทำให้ฐานข้อมูลกลับมา"],
    ["โปรเซสของ api ค้างจนไม่ตอบอะไรเลย ต้องเริ่มใหม่จึงจะหาย", 1, "liveness มีไว้สำหรับกรณีที่การเริ่มใหม่ช่วยได้ และต้องตรวจเฉพาะตัวแอปเอง"],
    ["Pod รุ่นใหม่ระหว่าง Rolling update ยังโหลดไม่เสร็จ ไม่ควรได้รับคำขอ", 0, "Deployment รอให้ readiness ผ่านก่อนหยุดตัวเก่า ถ้าไม่มี readiness ผู้ใช้จะเจอตัวที่ยังไม่พร้อม"],
    ["เครื่อง k8s3 ดับทั้งเครื่อง", 3, "ไม่มี kubelet บนเครื่องนั้นมารัน Probe เลย Node controller เป็นผู้ตัดสินว่าเครื่องหายไป แล้วย้าย Pod หลังพ้น tolerationSeconds"],
    ["ต้องการให้ Pod ที่ยังไม่พร้อมไม่ได้รับคำขอ และถ้าค้างนานให้ถูกเริ่มใหม่", 2, "ใช้คู่กันได้ แต่ต้องคนละเงื่อนไข readiness ตรวจความพร้อมทั้งหมด ส่วน liveness ตรวจเพียงว่าตัวแอปยังทำงาน"],
  ]);

  const gitops = document.getElementById("gitops-practice");
  if (gitops) quizBox(gitops, ["git revert แล้ว push", "แก้ไฟล์ใน deploy repo ผ่าน Merge Request", "ใช้ kubectl ได้ เพราะไม่เปลี่ยนสิ่งที่อยู่ใน Git", "kubectl rollout undo"], [
    ["รุ่น 1.4.0 ที่เพิ่งขึ้นมีบั๊ก ต้องกลับไปรุ่นก่อนให้เร็วที่สุด", 0, "ย้อน Commit ที่ขึ้นรุ่น Argo CD จะติดตั้งรุ่นเดิมให้ และประวัติยังบอกได้ว่าย้อนเมื่อใด โดยใคร"],
    ["สร้าง Secret ของรหัสผ่านฐานข้อมูลครั้งแรก", 2, "ความลับไม่อยู่ใน Git Argo CD จึงไม่ดูแลและไม่ลบทิ้ง แต่ทีมต้องเก็บค่าไว้ใน Password manager"],
    ["ต้องการเพิ่ม web จาก 2 เป็น 3 ตัวอย่างถาวร", 1, "เป็นการเปลี่ยนสภาพที่ต้องการ จึงต้องอยู่ใน Git ถ้าใช้ kubectl scale Argo CD จะแก้กลับเป็น 2"],
    ["ครูขอให้ลบ Pod ของ api หนึ่งตัว เพื่อดูการฟื้นตัว", 2, "การลบ Pod ไม่เปลี่ยนสภาพที่ต้องการ Deployment สร้างตัวใหม่เองตามจำนวนใน Git"],
    ["เพื่อนใช้ kubectl rollout undo แล้วรุ่นเก่ากลับมาไม่กี่วินาที ก็เป็นรุ่นใหม่อีก ควรทำอย่างไร", 0, "Argo CD เห็นว่าคลัสเตอร์ไม่ตรงกับ Git จึงแก้กลับ การย้อนรุ่นที่อยู่ถาวรต้องทำใน Git"],
  ]);
})();
