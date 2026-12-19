/* หน่วยที่ 1: แบบฝึก 3 ชุด — เลือกเครือข่ายของ VM, Snapshot/Clone/Backup, จัดสรร RAM */
(function () {
  "use strict";
  const el = (tag, style, text) => { const e = document.createElement(tag); if (style) e.style.cssText = style; if (text !== undefined) e.textContent = text; return e; };
  const BTN = "border:1px solid #94a3b8; border-radius:6px; background:#fff; color:#0f172a; padding:6px 12px; font-family:inherit; font-size:0.88rem; cursor:pointer; text-align:left;";
  const frame = (box) => { box.style.cssText = "border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; margin:14px 0; background:#fff;"; };
  const bar = (label) => { const d = el("div", "display:flex; flex-wrap:wrap; gap:8px 12px; align-items:center; padding:10px 12px; background:#f1f5f9; border-bottom:1px solid #cbd5e1; font-size:0.88rem;"); if (label) d.append(el("strong", "", label)); return d; };
  const button = (text, act, on) => { const b = el("button", BTN + (on ? "background:#1e3a8a; color:#fff; border-color:#1e3a8a;" : ""), text); b.type = "button"; if (on !== undefined) b.setAttribute("aria-pressed", String(!!on)); b.onclick = act; return b; };
  const say = (text, kind = "info") => { const c = { ok: ["#f0fdf4", "#166534"], bad: ["#fef2f2", "#991b1b"], info: ["#eff6ff", "#1e3a8a"] }[kind], d = el("div", `padding:10px 14px; font-size:0.92rem; line-height:1.6; border-top:1px solid #cbd5e1; background:${c[0]}; color:${c[1]};`, text); d.setAttribute("role", "status"); return d; };

  // แบบเลือกตอบทีละข้อ ใช้ร่วมกันสองชุดแรก ข้อที่ขึ้นต้นด้วย $ แสดงเป็นโค้ด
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
        next.append(button(last ? "↺ ทำใหม่" : "ข้อต่อไป →", () => { if (last) { n = 0; score = 0; } else n++; picked = null; draw(); }));
        parts.push(say((picked === ans ? "✓ ถูกต้อง " : `✗ คำตอบคือ “${choices[ans]}” `) + why + (last ? ` — ได้ ${score}/${cases.length} ข้อ` : ""), picked === ans ? "ok" : "bad"), next);
      }
      box.replaceChildren(...parts);
    };
    frame(box); draw();
  };

  const net = document.getElementById("net-practice");
  if (net) quizBox(net, ["NAT", "Bridged", "LAN Segment"], [
    ["VM ต้องดาวน์โหลดแพ็กเกจจากอินเทอร์เน็ต แต่ไม่ต้องการให้เครื่องอื่นในวิทยาลัยเห็น", 0, "NAT ให้ VM ออกอินเทอร์เน็ตผ่านเครื่องหลัก โดยไม่ขอ IP จากเครือข่ายวิทยาลัย"],
    ["จะทดลองทำ DHCP Server โดยไม่ให้ไปแจก IP ในเครือข่ายวิทยาลัย", 2, "วงนี้มีเฉพาะ VM ที่เราเลือก และไม่มี DHCP ของ VMware มาแจก IP แข่ง"],
    ["นำเว็บขึ้นให้เพื่อนทั้งห้องเปิดจากเครื่องของตนเอง โดย VM มี IP วงเดียวกับห้อง", 1, "Bridged ทำให้ VM เหมือนเครื่องจริงอีกเครื่องบนสาย LAN ต้องได้รับอนุญาตจากผู้ดูแลเครือข่ายก่อน"],
    ["ให้ server01 กับ client01 คุยกันเองในบริษัทจำลอง 192.168.10.0/24", 2, "ทั้งสองเครื่องต้องเลือก LAN Segment ชื่อเดียวกัน ถ้าคนละชื่อจะมองไม่เห็นกัน"]
  ]);

  const snap = document.getElementById("snapshot-practice");
  if (snap) quizBox(snap, ["Snapshot", "Full clone", "Backup"], [
    ["กำลังจะแก้ไฟล์ตั้งค่าที่เสี่ยง ถ้าพังอยากย้อนกลับภายในไม่กี่วินาที", 0, "จดสภาพของ VM ไว้ก่อนแก้ แล้วย้อนกลับได้ทันที เมื่อมั่นใจแล้วจึงลบ Snapshot ทิ้ง"],
    ["อยากได้เครื่องที่สองจากต้นแบบ ใช้พร้อมกันกับเครื่องแรกและย้ายไปเครื่องอื่นได้", 1, "Full clone เป็นเครื่องแยกขาด ต้องเปลี่ยนชื่อเครื่อง machine-id และกุญแจ SSH ก่อนใช้งานร่วมกัน"],
    ["กลัว SSD ของเครื่องหลักเสีย แล้วงานทั้งเทอมหาย", 2, "Snapshot เก็บอยู่ในโฟลเดอร์เดียวกับ VM ดิสก์เสียก็หายพร้อมกัน ต้องคัดลอก VM ที่ปิดแล้วไปไว้ที่อื่น"],
    ["ลบไฟล์ในฐานข้อมูลของเครื่องที่มีผู้ใช้จริง และต้องการเฉพาะข้อมูลเมื่อวานคืน", 2, "ย้อน Snapshot จะทำให้ทั้งเครื่องย้อนไปด้วย รวมงานของวันนี้ ต้องกู้เฉพาะข้อมูลจากไฟล์สำรอง"]
  ]);

  const ram = document.getElementById("ram-practice");
  if (ram) {
    const HOST = [8, 16, 32], KEEP = 4;
    let host = 8, sv = 1, cl = 1;
    const counter = (label, get, set, max) => {
      const d = el("div", "display:flex; align-items:center; gap:8px; margin:6px 0;");
      const less = button("−", () => { set(Math.max(0, get() - 1)); draw(); }), more = button("+", () => { set(Math.min(max, get() + 1)); draw(); });
      less.setAttribute("aria-label", "ลด " + label); more.setAttribute("aria-label", "เพิ่ม " + label);
      d.append(less, el("strong", "min-width:1.5em; text-align:center;", String(get())), more, el("span", "", label)); return d;
    };
    const draw = () => {
      const top = bar("RAM ของเครื่องหลัก");
      HOST.forEach((g) => top.append(button(g + " GB", () => { host = g; draw(); }, g === host)));
      const body = el("div", "padding:12px;");
      body.append(counter("Ubuntu Server (เครื่องละ 2 GB)", () => sv, (n) => { sv = n; }, 6), counter("Windows 11 (เครื่องละ 4 GB)", () => cl, (n) => { cl = n; }, 4));
      const vm = sv * 2 + cl * 4, left = host - vm, line = el("div", "display:flex; height:26px; border:1px solid #94a3b8; border-radius:6px; overflow:hidden; margin-top:10px; font-size:0.8rem; text-align:center; line-height:26px; color:#fff;");
      const seg = (gb, color, text) => { if (gb > 0) line.append(el("div", `width:${gb / Math.max(host, vm) * 100}%; background:${color}; white-space:nowrap; overflow:hidden;`, text)); };
      seg(sv * 2, "#4338ca", `Server ${sv * 2}`); seg(cl * 4, "#0f766e", `Windows ${cl * 4}`); seg(Math.max(0, left), "#64748b", `เครื่องหลัก ${left}`);
      body.append(line);
      const r = left < 0 ? ["bad", `ต้องใช้ ${vm} GB แต่มี ${host} GB เปิดพร้อมกันไม่ได้`]
        : left < KEEP ? ["bad", `เหลือให้เครื่องหลัก ${left} GB น้อยกว่า ${KEEP} GB Windows จะสลับข้อมูลลงดิสก์และช้ามาก ให้เปิด VM ทีละเครื่องหรือลดจำนวน`]
        : ["ok", `VM ใช้ ${vm} GB เหลือให้เครื่องหลัก ${left} GB เปิดพร้อมกันได้`];
      ram.replaceChildren(top, body, say(r[1], r[0]));
    };
    frame(ram); draw();
  }
})();
