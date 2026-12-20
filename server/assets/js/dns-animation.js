/* หน่วยที่ 7: ภาพเคลื่อนไหวการถามชื่อ learning.pornchai.in.th แบบไม่ใช้ Forwarder
   คำตอบทุกขั้นมาจาก dig จริงเมื่อ 20 ธ.ค. 2569 ตัวเล่นอยู่ใน flow-player.js */
(function () {
  "use strict";
  const Q = "learning.pornchai.in.th.", BLUE = "#2563eb", GREEN = "#15803d", GRAY = "#475569", AMBER = "#b45309";
  const IPS = "104.21.62.115\n172.67.223.95", NONE = "-ยังไม่มี";
  const TH = "b.thains.co.th และอีก 5 เครื่อง", CF = "theo.ns.cloudflare.com, edna.ns.cloudflare.com";
  const WAIT = "-รอคำตอบ";
  const st = (answer, status, th, zone, a) => [["learning.pornchai.in.th", answer, status], [th, zone, a]];

  const fromServer = (ip, who, rd, why) => [["#IP และ UDP"], ["IP ต้นทาง", "172.16.3.10", "server01 ออกทางการ์ด NAT"], ["IP ปลายทาง : พอร์ต", `${ip} : 53`, who, 1],
    ["#DNS: คำถาม"], ["Question", `${Q} IN A`, "ขอ IPv4 ของชื่อนี้", 1], ["Flag rd", rd, why]];
  const toServer = (ip, who, rows) => [["#IP และ UDP"], ["IP ต้นทาง : พอร์ต", `${ip} : 53`, who], ["IP ปลายทาง", "172.16.3.10", "server01"], ["#DNS: คำตอบ"], ["status", "NOERROR", "ไม่มีข้อผิดพลาด"], ...rows];
  const NORD = "ไม่ตั้ง", NOWHY = "ไม่ขอให้ถามแทน ขอเพียงสิ่งที่ปลายทางรู้ (Iterative)";
  const REF = ["Answer", "ว่าง", "ยังไม่ได้ IP ได้เพียงผู้ที่ควรถามต่อ (Referral)"];
  const trip = (a, b) => [[[a, b]]];

  window.FlowPlayer("dns-animation", {
    title: "ถามหา learning.pornchai.in.th", height: 300, short: 215,
    name: ["learning", ".pornchai", ".in", ".th", "."],
    nodes: { client: ["client01", "#4338ca", "192.168.10.50", 14, 50], server: ["server01", "#0f766e", "192.168.10.10", 48, 50], root: ["Root (.)", "#b91c1c", "198.41.0.4", 85, 16], th: [".th", "#b45309", "203.159.64.64", 85, 50], cf: ["Cloudflare", "#7c3aed", "172.64.33.144", 85, 84] },
    lines: [["client", "server"], ["server", "root"], ["server", "th"], ["server", "cf"]],
    cards: [["client01", "#4338ca", ["ถามหา", "ได้ IP", "สถานะ"]], ["Cache ของ server01 (BIND)", "#0f766e", ["ผู้ดูแล .th", "ผู้ดูแล pornchai.in.th", "IP ของ learning"]]],
    scenes: [
      { tab: "เริ่มต้น", color: GRAY, title: "ผู้ใช้เปิดเว็บ learning.pornchai.in.th", text: "client01 รู้แต่ชื่อ จึงต้องหา IP ก่อน ส่วน server01 เพิ่งเริ่มทำงาน Cache ว่าง สิ่งเดียวที่รู้ล่วงหน้าคือ IP ของ Root ซึ่งติดมากับ BIND อ่านชื่อจากขวาไปซ้าย กด “เล่น” หรือ “ถัดไป” เพื่อเริ่ม",
        state: st(NONE, "-ยังไม่ได้ถาม", NONE, NONE, NONE), rows: [["#แต่ละเครื่องรู้อะไร"], ["server01", "192.168.10.10", "DNS ของวง LAB ถามแทนลูกข่าย (Recursive)"], ["Root (.)", "a.root-servers.net\n198.41.0.4", "รู้ว่าใครดูแล .th, .com และชื่อชั้นบนอื่น ๆ"], [".th", "b.thains.co.th\n203.159.64.64", "รู้ว่าใครดูแลโดเมนที่จดใต้ .th"], ["Cloudflare", "theo.ns.cloudflare.com\n172.64.33.144", "เก็บ Zone ของ pornchai.in.th (Authoritative)"]] },
      { tab: "1 client ถาม", pkt: "ถาม", hops: trip("client", "server"), glow: { server: "" }, color: BLUE, kind: "Recursive: ขอคำตอบสุดท้าย", lit: [0, 1, 2, 3, 4], title: "1. client01 → server01: “learning.pornchai.in.th คือ IP ใด”", text: "client01 ถามเพียงครั้งเดียวแล้วรอ งานที่เหลือเป็นของ server01 ซึ่งเปิดดู Zone ของตนเองและ Cache ก่อน เมื่อไม่พบจึงต้องออกไปถาม",
        state: st(NONE, WAIT, NONE, NONE, NONE), rows: [["#IP และ UDP"], ["IP ต้นทาง", "192.168.10.50", "client01 ใช้พอร์ตสุ่ม"], ["IP ปลายทาง : พอร์ต", "192.168.10.10 : 53", "DNS ที่ได้มาจาก DHCP ในหน่วยที่ 6", 1], ["#DNS: คำถาม"], ["Question", `${Q} IN A`, "ขอ IPv4 ของชื่อนี้", 1], ["Flag rd", "ตั้งไว้", "Recursion Desired: ช่วยหาจนได้คำตอบ", 1]] },
      { tab: "2 ถาม Root", pkt: "ถาม", hops: trip("server", "root"), glow: { root: "" }, color: BLUE, kind: "Iterative: ถามทีละชั้น", lit: [4], title: "2. server01 → Root: เริ่มจากจุดท้ายชื่อ", text: "Root มี 13 ชื่อ ตั้งแต่ a ถึง m.root-servers.net แต่ละชื่อมีเครื่องกระจายอยู่ทั่วโลก server01 เลือกถามเพียงหนึ่งเครื่อง",
        state: st(NONE, WAIT, NONE, NONE, NONE), rows: fromServer("198.41.0.4", "a.root-servers.net", NORD, NOWHY) },
      { tab: "3 Root ตอบ", pkt: "ไป .th", hops: trip("root", "server"), glow: { server: "" }, color: AMBER, kind: "Referral: บอกผู้ที่ควรถามต่อ", lit: [3, 4], title: "3. Root → server01: “ไม่รู้ แต่ให้ไปถามผู้ดูแล .th”", text: "Root ไม่รู้จัก learning และไม่รู้จัก pornchai.in.th รู้เพียงว่าใครดูแล .th จึงส่งรายชื่อพร้อม IP มาให้ server01 จำไว้ใช้กับชื่อ .th อื่นได้อีก 2 วัน",
        state: st(NONE, WAIT, TH, NONE, NONE), rows: toServer("198.41.0.4", "a.root-servers.net", [REF, ["Authority", "th.  172800  NS  b.thains.co.th.", "ผู้ดูแล .th มี 6 เครื่อง แสดงหนึ่งเครื่อง", 1], ["Additional", "b.thains.co.th.  172800  A  203.159.64.64", "IP ที่แนบมาให้ถามต่อได้ทันที (Glue)", 1]]) },
      { tab: "4 ถาม .th", pkt: "ถาม", hops: trip("server", "th"), glow: { th: "" }, color: BLUE, kind: "Iterative: ถามทีละชั้น", lit: [3, 4], title: "4. server01 → .th: ถามคำถามเดิมกับชั้นถัดไป", text: "ใช้ IP ที่ Root ให้มา คำถามเหมือนเดิมทุกตัวอักษร เปลี่ยนเพียงผู้ที่ถาม",
        state: st(NONE, WAIT, TH, NONE, NONE), rows: fromServer("203.159.64.64", "b.thains.co.th", NORD, NOWHY) },
      { tab: "5 .th ตอบ", pkt: "ไป Cloudflare", hops: trip("th", "server"), glow: { server: "" }, color: AMBER, kind: "Referral: บอกผู้ที่ควรถามต่อ", lit: [1, 2, 3, 4], title: "5. .th → server01: “โดเมนนี้ฝากไว้กับ Cloudflare”", text: "เครื่องชุดนี้ดูแลทั้ง .th และ .in.th จึงตอบข้ามชั้น .in ได้เลย ครั้งนี้ไม่ได้แนบ IP มา เพราะชื่อ DNS อยู่ใต้ .com server01 ต้องหา IP ของ theo.ns.cloudflare.com ด้วยวิธีเดียวกันก่อน (Root → .com → Cloudflare) ภาพนี้ย่อไว้",
        state: st(NONE, WAIT, TH, CF, NONE), rows: toServer("203.159.64.64", "b.thains.co.th", [REF, ["Authority", "pornchai.in.th.  7200  NS  theo.ns.cloudflare.com.\npornchai.in.th.  7200  NS  edna.ns.cloudflare.com.", "ค่า NS ที่เจ้าของโดเมนแจ้งไว้กับผู้รับจด", 1], ["Additional", "ไม่มี IP แนบ", "ต้องหา IP ของชื่อเหล่านี้เอง"]]) },
      { tab: "6 ถาม Cloudflare", pkt: "ถาม", hops: trip("server", "cf"), glow: { cf: "" }, color: BLUE, kind: "Iterative: ถามทีละชั้น", lit: [0, 1, 2, 3, 4], title: "6. server01 → Cloudflare: ถามเจ้าของ Zone", text: "ถึงเครื่องที่เก็บ Zone ของ pornchai.in.th แล้ว ในนั้นมีระเบียนของ Host ชื่อ learning",
        state: st(NONE, WAIT, TH, CF, NONE), rows: fromServer("172.64.33.144", "theo.ns.cloudflare.com", NORD, NOWHY) },
      { tab: "7 ได้คำตอบ", pkt: "A", hops: trip("cf", "server"), glow: { server: "" }, color: GREEN, kind: "Authoritative: เจ้าของตอบเอง", lit: [0, 1, 2, 3, 4], title: "7. Cloudflare → server01: “learning คือ 104.21.62.115 และ 172.67.223.95”", text: "มี flag aa เพราะตอบจาก Zone ของตนเอง ได้สอง IP เพื่อสำรองกัน ทั้งสองเป็นของ Cloudflare ซึ่งรับคำขอแทนเครื่องเว็บจริง คล้าย Reverse Proxy",
        state: st(NONE, WAIT, TH, CF, IPS), rows: toServer("172.64.33.144", "theo.ns.cloudflare.com", [["Flag aa", "ตั้งไว้", "Authoritative Answer: เจ้าของ Zone ตอบเอง", 1], ["Answer", `${Q}  300  A  104.21.62.115\n${Q}  300  A  172.67.223.95`, "คำตอบที่ต้องการ จำไว้ได้ 300 วินาที", 1]]) },
      { tab: "8 ตอบ client", pkt: "A", hops: trip("server", "client"), glow: { client: "" }, color: GREEN, kind: "ส่งคำตอบสุดท้าย", lit: [0, 1, 2, 3, 4], title: "8. server01 → client01: ส่งคำตอบ แล้วเก็บใน Cache", text: "client01 ไม่รู้เลยว่ามีการถามต่อหลายเครื่อง ไม่มี flag aa เพราะ server01 ไม่ใช่เจ้าของ Zone จากนั้นเบราว์เซอร์จึงเริ่มต่อไปที่ IP นี้ด้วย HTTPS",
        state: st(IPS, "พร้อมเปิดเว็บ", TH, CF, IPS), rows: [["#IP และ UDP"], ["IP ต้นทาง : พอร์ต", "192.168.10.10 : 53", "server01"], ["IP ปลายทาง", "192.168.10.50", "client01"], ["#DNS: คำตอบ"], ["status", "NOERROR", "ไม่มีข้อผิดพลาด"], ["Flag ra", "ตั้งไว้", "Recursion Available: ถามแทนให้ได้"], ["Flag aa", "ไม่ตั้ง", "เป็นคำตอบที่ถามต่อมา"], ["Answer", `${Q}  300  A  104.21.62.115\n${Q}  300  A  172.67.223.95`, "IP ของ learning", 1]] },
      { tab: "9 ถามซ้ำ", pkt: "ถาม", hops: [[["client", "server", "ถาม", BLUE]], [["server", "client", "A"]]], glow: { client: "" }, color: GREEN, kind: "ตอบจาก Cache", lit: [0, 1, 2, 3, 4], title: "9. ถามซ้ำภายใน 300 วินาที: ตอบจาก Cache ทันที", text: "ไม่ว่าเครื่องใดในวงถาม server01 ก็ไม่ต้องออกไปถามใคร TTL ในคำตอบลดลงตามเวลาที่ผ่านไป เมื่อครบ 300 วินาทีจะถาม Cloudflare ใหม่ แต่ไม่ต้องเริ่มที่ Root เพราะยังจำผู้ดูแลโดเมนได้",
        state: st(IPS, "พร้อมเปิดเว็บ", TH, CF, IPS), rows: [["#DNS: คำตอบเมื่อผ่านไป 60 วินาที"], ["Answer", `${Q}  240  A  104.21.62.115\n${Q}  240  A  172.67.223.95`, "TTL เหลือ 240 จาก 300", 1], ["Flag aa", "ไม่ตั้ง", "ตอบจาก Cache ไม่ใช่เจ้าของ"], ["#จำได้นานเท่าใด"], ["IP ของ learning", "300 วินาที", "เปลี่ยน IP แล้วผู้ใช้เห็นภายใน 5 นาที"], ["ผู้ดูแล pornchai.in.th", "7200 วินาที", "2 ชั่วโมง ตามค่าที่ .th ให้มา"], ["ผู้ดูแล .th", "172800 วินาที", "2 วัน ตามค่าที่ Root ให้มา"]] }
    ]
  });
})();
