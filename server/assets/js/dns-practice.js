/* หน่วยที่ 7: แบบฝึก 3 ชุด — เส้นทางการถามชื่อ, อ่านระเบียนใน Zone, อ่านผล dig */
(function () {
  "use strict";
  const { el, frame, bar, button, say, quizBox } = window.PracticeKit;

  const look = document.getElementById("lookup-practice");
  if (look) {
    const NAMES = ["www.vecskill.ovec", "archive.ubuntu.com", "nothere.vecskill.ovec"];
    let cache = {}, last = null;
    const ask = (n) => {
      if (n === NAMES[0]) return { path: ["server01 เปิดดู Zone ของตนเอง", "www เป็นชื่อเล่นของ server01", "server01 คือ 192.168.10.10"], status: "NOERROR", ms: 1, note: "flags มี aa: ตอบจากข้อมูลของตนเอง ไม่ต้องถามใคร" };
      if (n === NAMES[2]) return { path: ["server01 เปิดดู Zone ของตนเอง", "ไม่มีชื่อนี้"], status: "NXDOMAIN", ms: 1, note: "เป็นเจ้าของ Zone จึงยืนยันได้ว่าไม่มี ไม่ส่งต่อไปถามที่อื่น" };
      if (cache[n]) return { path: ["server01 พบคำตอบใน Cache"], status: "NOERROR", ms: 0, note: "จำไว้จากครั้งก่อน ใช้ได้จนหมด TTL" };
      cache[n] = true;
      return { path: ["server01 ไม่ใช่เจ้าของ Zone และไม่มีใน Cache", "ส่งต่อไปถาม 1.1.1.1 (Forwarder)", "จำคำตอบไว้ตาม TTL 60 วินาที"], status: "NOERROR", ms: 310, note: "ไม่มี aa เพราะเป็นคำตอบที่ถามต่อมา กดชื่อเดิมอีกครั้งเพื่อดู Cache" };
    };
    const draw = () => {
      const body = el("div", "padding:12px;"), row = el("div", "display:flex; flex-wrap:wrap; gap:8px;");
      NAMES.forEach((n) => row.append(button(n, () => { last = { n, ...ask(n) }; draw(); }, last && last.n === n)));
      row.append(button("ล้าง Cache", () => { cache = {}; last = null; draw(); }));
      body.append(row);
      if (last) {
        const ol = el("ol", "margin:12px 0 0; padding-left:1.4em; line-height:1.7;");
        last.path.forEach((t) => ol.append(el("li", "", t)));
        body.append(ol, el("div", "font-family:monospace; margin-top:8px; padding:8px 12px; background:#0f172a; color:#e2e8f0; border-radius:6px; overflow-wrap:anywhere;", `status: ${last.status}   Query time: ${last.ms} msec`));
      }
      look.replaceChildren(bar("client01 ถาม server01 ว่าชื่อนี้คือ IP ใด"), body, last ? say(last.note, "info") : say("ทายก่อนว่าชื่อใดต้องออกไปถามข้างนอก แล้วกดดู", "info"));
    };
    frame(look); draw();
  }

  const zone = document.getElementById("zone-practice");
  if (zone) quizBox(zone, ["ถูกต้อง", "ผิด"], [
    ["$www   IN  CNAME  server01.vecskill.ovec", 1, "ไม่มีจุดท้ายชื่อ BIND จึงต่อชื่อ Zone ให้ กลายเป็น server01.vecskill.ovec.vecskill.ovec."],
    ["$printer01  IN  A  192.168.10.51", 0, "ชื่อสั้นไม่มีจุด จะได้ printer01.vecskill.ovec. ตามต้องการ"],
    ["$; ใน Zone 10.168.192.in-addr.arpa\n192.168.10.50  IN  PTR  client01.vecskill.ovec.", 1, "ใส่เฉพาะเลขท้าย คือ 50 ส่วนที่เหลืออยู่ในชื่อ Zone แล้ว"],
    ["$files  IN  CNAME  192.168.10.10", 1, "CNAME ชี้ไปหาชื่อเท่านั้น ถ้าจะชี้ไป IP ต้องใช้ A"]
  ]);

  const ev = document.getElementById("dig-practice");
  if (ev) quizBox(ev, ["UFW ปิดพอร์ต", "ไม่มีชื่อใน Zone", "Zone โหลดไม่ได้", "ไม่ได้รับอนุญาต"], [
    ["$;; communications error to 192.168.10.10#53: timed out\n\nบน server01: dig @192.168.10.10 ใช้ได้ปกติ", 0, "เงียบจากเครื่องอื่นแต่ใช้ได้ในเครื่องเอง แปลว่าถูกกันระหว่างทาง ตรวจ sudo ufw status"],
    ["$status: REFUSED\nLog: query 'www.vecskill.ovec/A/IN' denied", 3, "BIND ได้รับคำถามแล้วปฏิเสธ ตรวจ allow-query และ acl"],
    ["$status: SERVFAIL\nชื่ออินเทอร์เน็ตยังใช้ได้ปกติ", 2, "ไฟล์ Zone ผิดจึงไม่ถูกโหลด แต่บริการยัง active ตรวจด้วย named-checkconf -z"],
    ["$status: NXDOMAIN, flags: qr aa rd ra", 1, "มี aa แปลว่าเจ้าของ Zone ยืนยันเองว่าไม่มีชื่อนี้ ตรวจตัวสะกดและไฟล์ Zone"]
  ]);
})();
