/* หน่วยที่ 8: แบบฝึก 3 ชุด — Idempotent หรือไม่, เครื่องมือไหนรับผิดชอบ, อ่านผล tofu plan */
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

  const idem = document.getElementById("idem-practice");
  if (idem) quizBox(idem, ["รันซ้ำได้ผลเหมือนเดิม", "รันซ้ำแล้วผลเปลี่ยนไป"], [
    ["$echo 'PasswordAuthentication no' >> /etc/ssh/sshd_config", 1, "ทุกครั้งที่รันจะเพิ่มบรรทัดใหม่ ไฟล์ยาวขึ้นเรื่อย ๆ แบบประกาศสภาพที่ต้องการใช้ copy หรือ lineinfile ซึ่งเขียนเฉพาะเมื่อไม่ตรง"],
    ["$mkdir -p /opt/app", 0, "ถ้ามีอยู่แล้วก็ไม่ทำอะไร จึงรันกี่ครั้งก็ได้ผลเดียวกัน"],
    ["$useradd deploy", 1, "ครั้งที่สองจะล้มเพราะมีผู้ใช้แล้ว โมดูล user ของ Ansible ตรวจก่อนว่ามีหรือยัง"],
    ["$ufw allow 443/tcp", 0, "ufw ไม่เพิ่มกฎซ้ำ แต่ถ้าเคยมีกฎอื่นที่ไม่ได้อยู่ในรายการ คำสั่งนี้ก็ไม่ได้ลบให้"],
    ["$apt-get install -y docker-ce", 0, "ถ้าติดตั้งแล้วก็ไม่เปลี่ยน แต่ถ้าไม่ระบุรุ่น เครื่องที่สร้างคนละวันอาจได้คนละรุ่น"],
  ]);

  const who = document.getElementById("tool-practice");
  if (who) quizBox(who, ["Ansible", "OpenTofu", "Pipeline ของแอป (หน่วยที่ 7)"], [
    ["สร้าง VM ใหม่ 2 vCPU, RAM 2 GB, IP 10.20.30.12 จากต้นแบบ", 1, "เป็นการสร้างทรัพยากรผ่าน API ของ Proxmox OpenTofu จำไว้ใน State ว่าสร้างอะไรไปแล้ว"],
    ["ปิดการเข้าระบบด้วยรหัสผ่านของ SSH", 0, "เป็นการตั้งค่าภายในเครื่องที่เปิดอยู่แล้ว Ansible เข้าทาง SSH แล้วแก้ไฟล์ให้ตรง"],
    ["ติดตั้ง API รุ่น 1.1.1 ลง Production", 2, "รุ่นของแอปเปลี่ยนบ่อย จึงแยกเส้นทางไว้ใน Pipeline ที่มีด่านตรวจ ไม่ปนกับการตั้งค่าเครื่อง"],
    ["เพิ่ม RAM ของ staging จาก 2 GB เป็น 4 GB", 1, "แก้ตัวเลขใน variables.tf แล้ว plan จะบอกว่าเปลี่ยนในที่เดิม (~) ไม่ต้องสร้างเครื่องใหม่"],
    ["ติดตั้ง Docker และให้ผู้ใช้ deploy อยู่ในกลุ่ม docker", 0, "เป็นซอฟต์แวร์และผู้ใช้ภายในเครื่อง อยู่ใน role docker และ deploy"],
  ]);

  const plan = document.getElementById("plan-practice");
  if (plan) quizBox(plan, ["สร้างใหม่", "แก้ในที่เดิม", "ลบแล้วสร้างใหม่", "ลบทิ้ง"], [
    ['$  # proxmox_virtual_environment_vm.app["staging"] will be updated in-place\n  ~ resource "proxmox_virtual_environment_vm" "app" {\n      ~ memory {\n          ~ dedicated = 2048 -> 4096', 1, "เครื่องเดิมอยู่ต่อ ข้อมูลไม่หาย แต่อาจต้องรีบูต ให้ดูว่าเป็นเวลาที่ผู้ใช้ไม่ได้ใช้งาน"],
    ['$  # proxmox_virtual_environment_vm.app["staging"] must be replaced\n-/+ resource "proxmox_virtual_environment_vm" "app" {\n      ~ clone {\n          ~ vm_id = 9000 -> 9001 # forces replacement', 2, "ทุกอย่างบนดิสก์เดิมจะหาย ถ้าเป็น Production ต้องหยุดคิดก่อน apply ว่าข้อมูลอยู่ที่ไหน"],
    ['$  # proxmox_virtual_environment_vm.app["staging"] will be created\n  + resource "proxmox_virtual_environment_vm" "app" {\n      + name = "team1-staging"', 0, "ยังไม่มีใน State จึงสร้างใหม่ ถ้าเครื่องนั้นมีอยู่จริงแล้วแต่สร้างด้วยมือ จะได้เครื่องซ้ำ"],
    ['$  # proxmox_virtual_environment_vm.app["production"] will be destroyed\n  # (because key ["production"] is not in for_each map)\n  - resource "proxmox_virtual_environment_vm" "app" {', 3, "เกิดเมื่อลบชื่อออกจาก machines ผู้ตรวจ Merge Request ต้องเห็นบรรทัดนี้ และ protection ของ Production จะทำให้ apply ล้มก่อนลบจริง"],
  ]);
})();
