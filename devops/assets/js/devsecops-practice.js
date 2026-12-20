/* หน่วยที่ 9: แบบฝึก 3 ชุด — ภัยแบบ STRIDE, ด่านใดจับได้, ช่องโหว่ใดแก้ก่อน */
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

  const stride = document.getElementById("stride-practice");
  if (stride) quizBox(stride, ["Spoofing ปลอมตัว", "Tampering แก้ไข", "Repudiation ปฏิเสธ", "Information disclosure ข้อมูลรั่ว", "Denial of service ใช้งานไม่ได้", "Elevation of privilege ได้สิทธิ์เกิน"], [
    ["หน้า login ส่งรหัสผ่านไปใน URL จึงไปปรากฏใน Log ของ Caddy", 3, "ข้อมูลลับไปอยู่ในที่ที่คนอื่นอ่านได้ ZAP ของหน่วยนี้จับเรื่องนี้ได้จริงในแบบทดสอบ"],
    ["มีคนได้ JWT_SECRET ไป แล้วสร้าง Token ของครูขึ้นเองเพื่อเข้าระบบ", 0, "ผู้โจมตีแอบอ้างเป็นคนอื่น การป้องกันคือเก็บความลับให้ดี และเปลี่ยนความลับทันทีเมื่อสงสัยว่ารั่ว"],
    ["กุญแจของ Pipeline ที่ควรสั่ง deploy-app ได้อย่างเดียว ถูกใช้เปิด Shell บน Production ได้", 5, "ได้สิทธิ์เกินที่ควรได้ หน่วยที่ 7 จึงผูกกุญแจกับคำสั่งเดียวด้วย restrict,command="],
    ["มีคน push Image ชื่อเดิมทับใน Registry ให้ Production ดึงตัวที่ถูกแก้ไปใช้", 1, "ของถูกแก้ระหว่างทาง ลายมือชื่อบน Digest ทำให้ผู้ติดตั้งรู้ได้ว่าไม่ใช่ตัวที่ผ่านการตรวจ"],
    ["ผู้ใช้คนหนึ่งยิงคำขอ login หลายพันครั้งต่อนาทีจนระบบช้าสำหรับทุกคน", 4, "ทำให้คนอื่นใช้งานไม่ได้ API ของเรามี express-rate-limit จำกัดจำนวนครั้งไว้แล้ว"],
    ["คะแนนของนักเรียนถูกแก้ แต่ระบบไม่ได้บันทึกว่าใครแก้และเมื่อใด จึงไม่มีหลักฐาน", 2, "ไม่มีหลักฐานว่าใครทำ การป้องกันคือบันทึกการกระทำสำคัญพร้อมผู้ใช้และเวลา และเก็บ Log ไว้ในที่ที่ผู้ใช้แก้ไม่ได้"],
  ]);

  const shift = document.getElementById("shift-practice");
  if (shift) quizBox(shift, ["ตอน Commit (secret-scan)", "หลังสร้าง Image (scan-images)", "ก่อนติดตั้ง (verify-images)", "หลังขึ้น Staging (zap-staging)"], [
    ["นักเรียนวาง Personal access token ไว้ในไฟล์ config.js", 0, "ตรวจได้จากโค้ดโดยตรง ยิ่งพบเร็วยิ่งดี แต่ถ้าถึง Git แล้วต้องยกเลิก Token นั้นทันที เพราะยังอยู่ในประวัติ"],
    ["busybox ใน Image ฐานมีช่องโหว่ที่มีรุ่นแก้แล้ว", 1, "ช่องโหว่อยู่ในแพ็กเกจของระบบปฏิบัติการใน Image ไม่ได้อยู่ในโค้ดของเรา ต้องดูจาก Image ที่สร้างเสร็จ"],
    ["ไม่มี Header Content-Security-Policy ในหน้าเว็บ", 3, "Header เกิดตอนเว็บทำงานจริง ดูจากโค้ดอย่างเดียวไม่เห็น ต้องลองเข้าเว็บแบบผู้ใช้"],
    ["Image ที่จะขึ้น Production ไม่ได้ผ่าน Pipeline ของ main แต่มีคน push เอง", 2, "ตัวสแกนไม่รู้ว่าใครสร้าง แต่ลายมือชื่อบอกได้ว่าผ่านเส้นทางที่กำหนดหรือไม่"],
    ["Dockerfile ไม่มีคำสั่ง USER โปรแกรมจึงทำงานด้วย root", 0, "เป็นการตั้งค่าที่อ่านได้จากไฟล์ trivy fs --scanners misconfig จับได้ตั้งแต่ใน Merge Request"],
  ]);

  const triage = document.getElementById("triage-practice");
  if (triage) quizBox(triage, ["ทำทันที ทิ้งงานอื่น", "แก้ในรอบนี้ ผ่าน Merge Request", "ยกเว้นชั่วคราว มีเหตุผลและวันหมดอายุ", "จดไว้ ทำเมื่อมีเวลา"], [
    ["ZAP แจ้งว่าไม่มี Header กันการซ้อนหน้าใน iframe", 1, "แก้ง่ายใน Caddyfile และทดสอบได้ทันทีด้วย ZAP ซ้ำ"],
    ["LOW 1 รายการ ไม่มีรุ่นแก้ และอยู่ในโปรแกรมที่แอปไม่ได้เรียกใช้", 3, "ความเสี่ยงต่ำและยังแก้ไม่ได้ ไม่ควรให้ทำ Pipeline ล้ม แต่ต้องยังเห็นในรายงานเต็ม"],
    ["พบ Token ของ GitLab ใน Commit ที่ push ขึ้น main ไปแล้ว", 0, "ลบไฟล์อย่างเดียวไม่พอ Token ยังอยู่ในประวัติ ต้องยกเลิก Token ก่อน แล้วจึงแก้โค้ด"],
    ["HIGH 8 รายการอยู่ในไฟล์ caddy ของ Image ต้นทาง ซึ่งยังไม่มีรุ่นใหม่ที่แก้", 2, "เราแก้เองไม่ได้ จึงบันทึกเหตุผลว่า Caddy ตัวนี้เสิร์ฟไฟล์นิ่งอย่างเดียว ใส่วันหมดอายุ แล้วกลับมาดูเมื่อมีรุ่นใหม่"],
    ["HIGH 3 รายการในแพ็กเกจของ Alpine ใน Image ของ API มีรุ่นแก้แล้ว", 1, "แก้ได้ด้วยการเพิ่ม apk upgrade แล้วสร้างใหม่ ในการทดสอบของบทเรียนนี้ลดจาก 12 เหลือ 0"],
  ]);
})();
