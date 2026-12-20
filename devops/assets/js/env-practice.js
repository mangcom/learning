/* หน่วยที่ 2: แบบฝึก 3 ชุด — ไฟล์ตั้งค่าของทีม, ออกแบบ Firewall, ไล่หาปัญหาทีละชั้น */
(function () {
  "use strict";
  const el = (tag, style, text) => { const e = document.createElement(tag); if (style) e.style.cssText = style; if (text !== undefined) e.textContent = text; return e; };
  const BTN = "border:1px solid #94a3b8; border-radius:6px; background:#fff; color:#0f172a; padding:6px 12px; font-family:inherit; font-size:0.85rem; cursor:pointer;";
  const frame = (box) => { box.style.cssText = "border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; margin:14px 0; background:#fff;"; };
  const bar = () => el("div", "display:flex; flex-wrap:wrap; gap:8px 12px; align-items:center; padding:10px 12px; background:#f1f5f9; border-bottom:1px solid #cbd5e1; font-size:0.88rem;");
  const button = (text, act, on) => { const b = el("button", BTN + (on ? "background:#1e3a8a; color:#fff; border-color:#1e3a8a;" : ""), text); b.type = "button"; if (on !== undefined) b.setAttribute("aria-pressed", String(!!on)); b.onclick = act; return b; };
  const say = (text, ok = true) => { const d = el("div", `padding:10px 14px; font-size:0.92rem; line-height:1.6; border-top:1px solid #cbd5e1; background:${ok ? "#f0fdf4" : "#fef2f2"}; color:${ok ? "#166534" : "#991b1b"};`, text); d.setAttribute("role", "status"); return d; };
  const select = (label, items, value, act) => { const l = el("label", "", label + " "), s = el("select", "font-family:inherit; font-size:0.88rem; padding:4px 6px;"); for (const [v, t] of items) { const o = el("option", "", t); o.value = v; s.append(o); } s.value = value; s.onchange = () => act(s.value); l.append(s); return l; };
  const copy = (text, b) => {
    const done = () => { b.textContent = "✓ คัดลอกแล้ว"; setTimeout(() => { b.textContent = "คัดลอก"; }, 1500); };
    const old = () => { const t = el("textarea", "position:fixed; opacity:0;"); t.value = text; document.body.append(t); t.select(); document.execCommand("copy"); t.remove(); done(); };
    if (navigator.clipboard && window.isSecureContext) navigator.clipboard.writeText(text).then(done, old); else old();
  };

  /* 1) ไฟล์ตั้งค่าของทีม */
  const plan = document.getElementById("plan-practice");
  if (plan) {
    let team = "1", nic = "vmware", tab = "netplan-tools";
    const NIC = { vmware: ["ens33", "ens37"], proxmox: ["ens18", "ens19"] };
    const build = () => {
      const t = "team" + team, d = t + ".vecskill.ovec", ip = (n) => `10.20.30.${team}${n}`, [wan, lan] = NIC[nic];
      const net = (n) => `network:\n  version: 2\n  ethernets:\n    ${wan}:              # ขา Internet รับค่าอัตโนมัติ\n      dhcp4: true\n    ${lan}:              # ขา Private กำหนดเอง\n      addresses: [${ip(n)}/25]\n      nameservers:\n        search: [${d}]\n        addresses: [${ip(1)}]\n`;
      const env = (name, site, n) => `ENV_NAME=${name}\nSITE=${site}.${d}\nCA_HOST=ca.${d}\nDNS_IP=${ip(1)}\nLAN_IP=${ip(n)}\n`;
      return {
        d,
        rows: [["tools", ip(1), "tools, ca, gitlab, registry", "GitLab, Registry, DNS, CA"], ["staging", ip(2), "staging", "ทดสอบก่อนขึ้นจริง"], ["production", ip(3), "app", "ผู้ใช้จริง"]],
        files: {
          "netplan-tools": ["Netplan: tools", "/etc/netplan/60-lan.yaml บนเครื่อง tools", net(1)],
          "netplan-staging": ["Netplan: staging", "/etc/netplan/60-lan.yaml บนเครื่อง staging", net(2)],
          "netplan-production": ["Netplan: production", "/etc/netplan/60-lan.yaml บนเครื่อง production", net(3)],
          "tools.env": ["tools.env", "infra/tools.env", `TEAM=${t}\nLAN_IP=${ip(1)}\n`],
          "staging.env": ["staging.env", "app/staging.env", env("staging", "staging", 2)],
          "production.env": ["production.env", "app/production.env", env("production", "app", 3)],
          hosts: ["hosts (Windows)", "C:\\Windows\\System32\\drivers\\etc\\hosts", `${ip(1)} tools.${d} ca.${d} gitlab.${d} registry.${d}\n${ip(2)} staging.${d}\n${ip(3)} app.${d}\n`],
        },
      };
    };
    const draw = () => {
      const p = build(), top = bar(), wrap = el("div", "overflow-x:auto; padding:12px;"), table = el("table", "width:100%; border-collapse:collapse; font-size:0.88rem;"), head = el("tr");
      top.append(select("ทีมที่", Array.from({ length: 9 }, (_, i) => [String(i + 1), String(i + 1)]), team, (v) => { team = v; draw(); }), select("VM อยู่บน", [["vmware", "VMware Workstation"], ["proxmox", "Proxmox"]], nic, (v) => { nic = v; draw(); }));
      for (const h of ["เครื่อง", "Private IP", `ชื่อใน ${p.d}`, "หน้าที่"]) head.append(el("th", "text-align:left; padding:6px; border-bottom:2px solid #cbd5e1; color:#334155;", h));
      table.append(head);
      for (const r of p.rows) { const tr = el("tr"); r.forEach((c, i) => tr.append(el("td", "padding:6px; border-bottom:1px solid #e2e8f0;" + (i === 1 ? "font-family:Consolas,monospace;" : ""), c))); table.append(tr); }
      wrap.append(table);
      const tabs = el("div", "display:flex; flex-wrap:wrap; gap:6px; padding:0 12px 10px;"), f = p.files[tab];
      const path = el("div", "display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:8px; padding:8px 12px; background:#0f172a; color:#e2e8f0; font-size:0.82rem;");
      const pre = el("pre", "margin:0; padding:12px; background:#1e293b; color:#e2e8f0; overflow-x:auto; font-size:0.86rem; line-height:1.6;", f[2]), c = button("คัดลอก", () => copy(f[2], c));
      for (const k in p.files) tabs.append(button(p.files[k][0], () => { tab = k; draw(); }, k === tab));
      path.append(el("span", "overflow-wrap:anywhere;", f[1]), c);
      plan.replaceChildren(top, wrap, tabs, path, pre);
    };
    frame(plan); draw();
  }

  /* 2) ออกแบบ Firewall : [เครื่อง, พอร์ต, ต้นทาง, คำอธิบาย, จำเป็นไหม] */
  const fw = document.getElementById("firewall-practice");
  if (fw) {
    const RULES = [
      ["tools", 22, "lan", "tools: SSH จากวง Private", true],
      ["tools", 443, "lan", "tools: HTTPS จากวง Private", true],
      ["tools", 53, "lan", "tools: DNS จากวง Private", true],
      ["tools", 22, "any", "tools: SSH จากทุกที่", false],
      ["staging", 22, "lan", "staging: SSH จากวง Private", true],
      ["staging", 443, "lan", "staging: HTTPS จากวง Private", true],
      ["production", 443, "lan", "production: HTTPS จากวง Private", true],
      ["production", 22, "tools", "production: SSH จากเครื่อง tools เท่านั้น", true],
      ["production", 22, "lan", "production: SSH จากวง Private", false],
      ["production", 5432, "lan", "production: ฐานข้อมูลจากวง Private", false],
    ];
    const PC = "PC ห้องเรียน";
    const TEST = [
      [PC, "lan", "tools", 53, true, "ถามชื่อเครื่อง"], [PC, "lan", "tools", 443, true, "เปิด GitLab"], [PC, "lan", "tools", 22, true, "เข้าไปดูแลเครื่อง"],
      [PC, "lan", "staging", 443, true, "ทดสอบระบบ"], [PC, "lan", "staging", 22, true, "เข้าไปดูแลเครื่อง"],
      [PC, "lan", "production", 443, true, "ใช้งานระบบจริง"], ["tools", "tools", "production", 22, true, "ดูแล Production ผ่านเครื่องกลาง"],
      [PC, "lan", "production", 22, false, "ข้ามเครื่องกลางเข้า Production"], [PC, "lan", "production", 5432, false, "ต่อฐานข้อมูลจริงโดยตรง"], ["อินเทอร์เน็ต", "any", "tools", 22, false, "เดารหัสผ่านจากภายนอก"],
    ];
    const START = [0, 3, 8, 9];
    let on = new Set(START);
    const reach = (src, host, port) => [...on].some((i) => { const r = RULES[i]; return r[0] === host && r[1] === port && (r[2] === "any" || r[2] === src || (r[2] === "lan" && src === "tools")); });
    const draw = (focus) => {
      const top = bar(), body = el("div", "display:grid; grid-template-columns:repeat(auto-fit,minmax(260px,1fr)); gap:16px; padding:12px;"), left = el("div"), right = el("div");
      top.append(el("strong", "", "ค่าเริ่มต้น: ปิดขาเข้าทั้งหมด"), el("span", "color:#475569;", "เลือกเฉพาะกฎที่จำเป็น"), button("↺ เริ่มใหม่", () => { on = new Set(START); draw(); }));
      left.append(el("div", "font-weight:700; margin-bottom:6px;", "กฎที่อนุญาต"));
      RULES.forEach((r, i) => {
        const l = el("label", "display:flex; gap:8px; align-items:flex-start; padding:5px 0; font-size:0.9rem; line-height:1.45; cursor:pointer;"), c = el("input");
        c.type = "checkbox"; c.checked = on.has(i); c.dataset.i = i; c.style.marginTop = "4px";
        c.onchange = () => { if (c.checked) on.add(i); else on.delete(i); draw(i); };
        l.append(c, el("span", "", `${r[3]} (${r[1]})`)); left.append(l);
      });
      right.append(el("div", "font-weight:700; margin-bottom:6px;", "ผลทดสอบการเชื่อมต่อ"));
      let wrong = 0;
      for (const [from, src, host, port, want, why] of TEST) {
        const got = reach(src, host, port), ok = got === want;
        if (!ok) wrong++;
        right.append(el("div", `padding:5px 8px; margin-bottom:4px; border-radius:5px; font-size:0.86rem; line-height:1.45; background:${ok ? "#f0fdf4" : "#fef2f2"}; color:${ok ? "#166534" : "#991b1b"};`, `${ok ? "✓" : "✗"} ${from} → ${host}:${port} ${got ? "เข้าได้" : "ถูกปิด"} — ${why}${ok ? "" : want ? " (ควรเข้าได้)" : " (ไม่ควรเข้าได้)"}`));
      }
      body.append(left, right);
      const extra = [...on].filter((i) => !RULES[i][4]).length;
      fw.replaceChildren(top, body, wrong ? say(`ยังไม่ตรง ${wrong} ข้อ` + (extra ? ` และมีกฎที่เปิดกว้างเกินจำเป็น ${extra} ข้อ` : " ยังมีบริการที่ผู้ใช้เข้าไม่ได้"), false) : say("🎉 ใช้งานได้ครบ และเปิดเท่าที่จำเป็นเท่านั้น นี่คือแนวคิดเดียวกับกฎที่จะตั้งในขั้นที่ 5"));
      if (focus !== undefined) { const c = fw.querySelector(`input[data-i="${focus}"]`); if (c) c.focus(); }
    };
    frame(fw); draw();
  }

  /* 3) ไล่หาปัญหาทีละชั้น (ข้อความจากเครื่องทดสอบจริง) */
  const dbg = document.getElementById("debug-practice");
  if (dbg) {
    const LAYER = ["ชื่อ (DNS)", "เครื่องหรือ IP", "Firewall", "บริการไม่ได้ฟังพอร์ต", "ใบรับรอง (TLS)", "แอปหลัง Reverse Proxy"], H = "app.team1.vecskill.ovec";
    const CASES = [
      [`$ curl https://${H}\ncurl: (6) Could not resolve host: ${H}\n\n$ curl --cacert team-root.crt --resolve ${H}:443:10.20.30.13 https://${H}\nName: production`, 0, "ระบุ IP เองแล้วใช้ได้ แปลว่า Production ปกติ ปัญหาอยู่ที่การแปลงชื่อ ตรวจ DNS บนเครื่อง tools"],
      ["$ ping 10.20.30.11\n2 packets transmitted, 2 received, 0% packet loss\n\n$ curl http://10.20.30.11:5380\ncurl: (28) Connection timed out after 4002 milliseconds", 2, "เครื่องตอบ ping แต่พอร์ตเงียบจนหมดเวลา เป็นอาการของ Firewall ที่ทิ้งข้อมูลโดยไม่ตอบ"],
      ["$ ping 10.20.30.12\n2 packets transmitted, 2 received, 0% packet loss\n\n$ curl https://staging.team1.vecskill.ovec\ncurl: (7) Failed to connect to staging.team1.vecskill.ovec port 443 after 2 ms: Couldn't connect to server", 3, "ถูกปฏิเสธทันทีใน 2 ms แปลว่าไปถึงเครื่องแล้ว แต่ไม่มีโปรแกรมรอรับ ตรวจ docker compose ps"],
      [`$ curl https://${H}\ncurl: (60) SSL certificate problem: unable to get local issuer certificate`, 4, "ต่อถึงแล้ว แต่เครื่องเราไม่รู้จัก CA ของทีม ต้องระบุ Root CA ไม่ใช่ปิดการตรวจด้วย -k"],
      [`$ curl -I --cacert team-root.crt https://${H}\nHTTP/2 502\nserver: Caddy`, 5, "Caddy ตอบเองว่า 502 ชื่อ เครือข่าย และใบรับรองจึงผ่านหมดแล้ว แต่ Caddy คุยกับแอปไม่ได้"],
      ["$ ping 10.20.30.44\n2 packets transmitted, 0 received, 100% packet loss\n\n$ curl http://10.20.30.44\ncurl: (7) Failed to connect to 10.20.30.44 port 80 after 1029 ms: Couldn't connect to server", 1, "ไม่มีเครื่องตอบที่ IP นี้ ตรวจว่าเปิดเครื่องหรือยัง IP ถูกไหม และอยู่วงเดียวกันหรือไม่"],
    ];
    let n = 0, score = 0, picked = null;
    const draw = () => {
      const [out, ans, why] = CASES[n], last = n === CASES.length - 1, top = bar(), opts = el("div", "display:flex; flex-wrap:wrap; gap:8px; padding:12px;");
      top.append(el("strong", "", `อาการที่ ${n + 1} จาก ${CASES.length}`), el("span", "color:#475569;", "ปัญหาอยู่ชั้นใด"));
      LAYER.forEach((l, i) => {
        const b = button(l, () => { if (picked !== null) return; picked = i; if (i === ans) score++; draw(); }, picked === null ? undefined : i === ans);
        if (picked !== null && i !== ans) { b.disabled = true; b.style.opacity = "0.5"; }
        opts.append(b);
      });
      const parts = [top, el("pre", "margin:0; padding:12px; background:#1e293b; color:#e2e8f0; overflow-x:auto; font-size:0.84rem; line-height:1.6;", out), opts];
      if (picked !== null) {
        const next = el("div", "padding:10px 12px; text-align:right;");
        next.append(button(last ? "🏁 ดูผลคะแนน" : "ข้อต่อไป →", () => { const go = () => { if (last) { n = 0; score = 0; } else n++; picked = null; draw(); }; if (last && window.Notify) Notify.score(score, CASES.length, go); else go(); }));
        parts.push(say((picked === ans ? "✓ ถูกต้อง " : `✗ คำตอบคือ “${LAYER[ans]}” `) + why + (last ? ` — ได้ ${score}/${CASES.length} ข้อ` : ""), picked === ans), next);
      }
      dbg.replaceChildren(...parts);
    };
    frame(dbg); draw();
  }
})();
