/* หน่วยที่ 4: แบบฝึก 3 ชุด — อยู่วงเดียวกันหรือไม่, ขาดค่าใด, start กับ enable */
(function () {
  "use strict";
  const { el, frame, bar, button, say, quizBox } = window.PracticeKit;

  const net = document.getElementById("subnet-practice");
  if (net) quizBox(net, ["วงเดียวกัน", "คนละวง"], [
    ["$192.168.10.10/24\n192.168.10.200/24", 0, "/24 ใช้สามชุดแรกเป็นเลขวง คือ 192.168.10 เหมือนกัน"],
    ["$192.168.10.10/24\n192.168.11.10/24", 1, "ชุดที่สามต่างกัน ต้องผ่าน Gateway จึงคุยกันได้"],
    ["$172.16.3.10/16\n172.16.9.50/16", 0, "/16 ใช้เพียงสองชุดแรก คือ 172.16 เหมือนกัน"],
    ["$10.20.30.10/25\n10.20.30.200/25", 1, "/25 แบ่งชุดสุดท้ายเป็นสองช่วง 0–127 และ 128–255 สองเครื่องนี้อยู่คนละช่วง"]
  ]);

  const miss = document.getElementById("netcheck-practice");
  if (miss) quizBox(miss, ["หมายเลข IP", "Gateway", "DNS", "ไม่ใช่เรื่องเครือข่าย"], [
    ["$ping 172.16.3.1          ได้\nping 8.8.8.8             Network is unreachable", 1, "คุยในวงได้แต่ออกนอกวงไม่ได้ ตรวจบรรทัด default ใน ip route"],
    ["$ping 8.8.8.8             ได้\nping archive.ubuntu.com  Temporary failure in name resolution", 2, "ออกอินเทอร์เน็ตได้แล้ว ขาดเพียงการแปลงชื่อ ตรวจ nameservers ด้วย resolvectl status"],
    ["$ip -br address\nens32  UP  fe80::20c:29ff:fe9c:a3c5/64", 0, "การ์ดทำงานแต่ไม่มีหมายเลข 4 ชุด จึงยังคุยแบบ IPv4 กับใครไม่ได้"],
    ["$ping server01                  ได้\ncurl http://server01:8080     Connection refused", 3, "เครื่องตอบแล้ว แต่ไม่มีโปรแกรมรอรับที่พอร์ต 8080 ให้ตรวจบริการด้วย systemctl และ ss"]
  ]);

  const box = document.getElementById("unit-practice");
  if (box) {
    const GOAL = [
      ["ให้บริการทำงานตอนนี้ และทำงานเองหลังเปิดเครื่องใหม่", (s) => s.active && s.enabled && !s.masked],
      ["หยุดตอนนี้ แต่ให้กลับมาทำงานเองเมื่อเปิดเครื่องครั้งหน้า", (s) => !s.active && s.enabled && !s.masked],
      ["หยุด และห้ามใครเริ่มได้จนกว่าจะปลดล็อก", (s) => !s.active && s.masked]
    ];
    let goal = 0, s, log;
    const reset = () => { s = goal === 0 ? { active: false, enabled: false, masked: false } : { active: true, enabled: true, masked: false }; log = []; };
    const CMD = {
      start: () => { if (s.masked) return "Failed to start app.service: Unit app.service is masked."; s.active = true; },
      stop: () => { s.active = false; },
      enable: () => { if (s.masked) return "Failed: unit is masked"; s.enabled = true; },
      disable: () => { s.enabled = false; },
      mask: () => { s.masked = true; },
      unmask: () => { s.masked = false; }
    };
    const run = (c) => { const out = CMD[c](); log.push(`$ sudo systemctl ${c} app` + (out ? "\n" + out : "")); draw(); };
    const boot = () => { s.active = s.enabled && !s.masked; log.push("--- เปิดเครื่องใหม่ ---"); draw(); };
    const draw = () => {
      const top = bar("โจทย์"); GOAL.forEach((_, i) => top.append(button(String(i + 1), () => { goal = i; reset(); draw(); }, i === goal)));
      const body = el("div", "padding:12px;"); body.append(el("div", "font-weight:700; margin-bottom:10px; line-height:1.6;", GOAL[goal][0]));
      const row = el("div", "display:flex; flex-wrap:wrap; gap:8px;");
      Object.keys(CMD).forEach((c) => row.append(button(c, () => run(c))));
      row.append(button("เปิดเครื่องใหม่", boot), button("เริ่มใหม่", () => { reset(); draw(); }));
      const state = `is-active:  ${s.active ? "active" : "inactive"}\nis-enabled: ${s.masked ? "masked" : s.enabled ? "enabled" : "disabled"}`;
      body.append(row, el("pre", "margin:12px 0 0; padding:10px 12px; background:#0f172a; color:#e2e8f0; border-radius:6px; font-size:0.85rem; white-space:pre-wrap; overflow-wrap:anywhere;", [...log.slice(-5), state].join("\n")));
      const ok = log.length > 0 && GOAL[goal][1](s);
      box.replaceChildren(top, body, ok ? say("✓ ตรงตามโจทย์ ลองกดเปิดเครื่องใหม่แล้วดูว่าสถานะเป็นอย่างไร", "ok") : say("เลือกคำสั่ง แล้วดูสองบรรทัดล่าง active คือตอนนี้ enabled คือครั้งหน้า", "info"));
    };
    frame(box); reset(); draw();
  }

  const ip = document.getElementById("ipclass-practice");
  if (ip) window.PracticeKit.quizBox(ip, ["Private IP", "Public IP", "ใช้เฉพาะกรณีพิเศษ"], [
    ["192.168.1.20", 0, "อยู่ในช่วง 192.168.0.0/16 ซึ่ง Router ตามบ้านใช้กันมาก"],
    ["172.32.10.5", 1, "Private จบที่ 172.31.255.255 หมายเลขนี้จึงเป็น Public ที่มีเจ้าของ ห้ามนำมาใช้เป็นวงภายใน"],
    ["172.16.3.10", 0, "อยู่ในช่วง 172.16 ถึง 172.31 คือ server01 ของเรา"],
    ["169.254.12.7", 2, "Windows ตั้งให้ตนเองเมื่อขอ IP จาก DHCP ไม่สำเร็จ ให้ตรวจแม่ข่าย DHCP"],
    ["10.200.0.9", 0, "ทุกหมายเลขที่ขึ้นต้นด้วย 10 เป็น Private"],
    ["1.1.1.1", 1, "เป็น DNS สาธารณะของ Cloudflare ทุกคนในอินเทอร์เน็ตเรียกได้"],
    ["เพื่อนที่บ้านจะเปิดเว็บบน server01 (172.16.3.10) ต้องทำอย่างไร", 2, "172.16.3.10 ใช้ได้เฉพาะในวงของเรา ต้องมี Public IP รับแทนแล้วส่งต่อเข้ามา", ["ให้ IP 172.16.3.10 กับเพื่อนก็พอ", "เปิดพอร์ต 80 ใน UFW เพิ่มก็พอ", "ใช้ Public IP แล้วส่งต่อเข้ามา"]],
    ["เพื่อนทั้งห้องเปิดเว็บเดียวกัน เว็บนั้นเห็นต้นทางเป็นอะไร", 1, "Router แปลงต้นทางด้วย NAT ทุกเครื่องจึงออกด้วย Public IP เดียวกัน", ["Private IP ของแต่ละคน", "Public IP เดียวกันทั้งห้อง", "MAC Address ของแต่ละคน"]]
  ]);
})();
