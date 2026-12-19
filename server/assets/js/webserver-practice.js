/* หน่วยที่ 8: แบบฝึก 3 ชุด — เลือก Virtual Host, ตรวจใบรับรอง, อ่านหลักฐานเว็บเสีย */
(function () {
  "use strict";
  const { el, frame, bar, button, say, quizBox } = window.PracticeKit;

  const vh = document.getElementById("vhost-practice");
  if (vh) {
    const REQ = [
      ["http://sales.vecskill.ovec/", "sales.vecskill.ovec", "sales.conf", "ส่งไฟล์จาก /var/www/sales", "200"],
      ["http://status.vecskill.ovec/", "status.vecskill.ovec", "status.conf", "ส่งต่อไปที่ 127.0.0.1:8080", "200"],
      ["http://192.168.10.10/", "192.168.10.10", "default-deny.conf", "ไม่มี server_name ตรง จึงใช้ default_server", "404"],
      ["http://hr.vecskill.ovec/ (มีใน DNS แต่ไม่มีไฟล์ตั้งค่า)", "hr.vecskill.ovec", "default-deny.conf", "ไม่มี server_name ตรง จึงใช้ default_server", "404"]
    ];
    const FILES = ["www.conf", "sales.conf", "status.conf", "default-deny.conf"];
    let n = 0, pick = null;
    const draw = () => {
      const [url, host, file, act, code] = REQ[n], body = el("div", "padding:12px;");
      body.append(el("div", "font-family:monospace; padding:8px 12px; background:#0f172a; color:#e2e8f0; border-radius:6px; overflow-wrap:anywhere; white-space:pre-wrap;", `${url}\n\nGET / HTTP/1.1\nHost: ${host}`));
      const row = el("div", "display:flex; flex-wrap:wrap; gap:8px; margin-top:10px;");
      FILES.forEach((f) => row.append(button(f, () => { pick = f; draw(); }, pick === f)));
      if (pick === file) row.append(button(n + 1 < REQ.length ? "คำขอถัดไป" : "เริ่มใหม่", () => { n = (n + 1) % REQ.length; pick = null; draw(); }));
      body.append(row);
      vh.replaceChildren(bar(`คำขอ ${n + 1} จาก ${REQ.length}: ทุกชื่อชี้มาที่ 192.168.10.10 Nginx จะใช้ไฟล์ใด`), body, !pick ? say("ดูบรรทัด Host แล้วเลือกไฟล์", "info") : pick === file ? say(`✓ ถูกต้อง ${act} ตอบ ${code}`, "ok") : say(`ยังไม่ใช่ ${pick} มี server_name ไม่ตรงกับ ${host}`, "bad"));
    };
    frame(vh); draw();
  }

  const cert = document.getElementById("cert-practice");
  if (cert) quizBox(cert, ["เชื่อถือได้", "ชื่อไม่ตรง", "ไม่รู้จัก CA", "หมดอายุ"], [
    ["$เปิด: https://www.vecskill.ovec\nSAN: *.vecskill.ovec\nIssuer: Vecskill Classroom CA (ติดตั้งในเครื่องแล้ว)\nใช้ได้ถึง: 19 Dec 2027 (วันนี้ 19 Dec 2026)", 0, "ผ่านครบสามข้อ: ชื่อตรง, CA อยู่ในรายการที่เชื่อถือ และยังไม่หมดอายุ"],
    ["$เปิด: https://a.b.vecskill.ovec\nSAN: *.vecskill.ovec\nIssuer: Vecskill Classroom CA (ติดตั้งในเครื่องแล้ว)", 1, "เครื่องหมาย * แทนได้ชั้นเดียว a.b มีสองชั้น จึงต้องเพิ่มชื่อใน SAN"],
    ["$เปิด: https://caddy.vecskill.ovec\nSAN: caddy.vecskill.ovec\nIssuer: Caddy Local Authority - ECC Intermediate", 2, "Caddy สร้าง CA ของตนเอง ลูกข่ายยังไม่มี Root ของ CA นี้"],
    ["$เปิด: https://www.vecskill.ovec\nSAN: *.vecskill.ovec\nnotAfter: 1 Nov 2026 (วันนี้ 19 Dec 2026)", 3, "ต่ออายุไม่ทัน งานจริงต้องต่ออัตโนมัติและมีการแจ้งเตือนล่วงหน้า"]
  ]);

  const ev = document.getElementById("weblog-practice");
  if (ev) quizBox(ev, ["สิทธิ์ไฟล์", "แอปหลัง Proxy หยุด", "Nginx ไม่ทำงาน", "พอร์ตชนกัน"], [
    ["$502 Bad Gateway\nconnect() failed (111: Connection refused) while connecting to upstream", 1, "Nginx ทำงานปกติ แต่ปลายทางไม่รับ ตรวจบริการที่ proxy_pass ชี้ไป"],
    ["$403 Forbidden\n\"/var/www/www/index.html\" is forbidden (13: Permission denied)", 0, "www-data เข้าโฟลเดอร์หรืออ่านไฟล์ไม่ได้ ตรวจด้วย namei -l"],
    ["$curl: (7) Failed to connect to www.vecskill.ovec port 443\nเว็บอื่นในเครื่องเดียวกันก็เปิดไม่ได้", 2, "ไม่มีใครรอรับพอร์ตเลย ตรวจ systemctl status nginx และ nginx -t"],
    ["$(98)Address already in use: AH00072: make_sock: could not bind to address 0.0.0.0:80", 3, "Apache เริ่มไม่ได้เพราะ Nginx ใช้พอร์ต 80 อยู่ หาเจ้าของด้วย ss -lntp"]
  ]);
})();
