/* หน่วยที่ 7: ภาพเคลื่อนไหวการถามชื่อ learning.pornchai.in.th แบบไม่ใช้ Forwarder
   ตัวอย่างที่ 1 คำตอบทุกขั้นมาจาก dig จริงเมื่อ 20 ธ.ค. 2569 ตัวเล่นอยู่ใน flow-player.js */
(function () {
  "use strict";
  const Q = "learning.pornchai.in.th.", BLUE = "#2563eb", GREEN = "#15803d", GRAY = "#475569", AMBER = "#b45309";
  const IPS = "104.21.62.115\n172.67.223.95", NONE = "-ยังไม่มี";
  const TH = "b.thains.co.th และอีก 5 เครื่อง", CF = "theo.ns.cloudflare.com, edna.ns.cloudflare.com";
  const WAIT = "-รอคำตอบ";
  const st = (answer, status, th, zone, a) => [["learning.pornchai.in.th", answer, status], [th, zone, a]];

  const fromServer = (ip, who, rd, why, ask = `${Q} IN A`, askWhy = "ขอ IPv4 ของชื่อนี้") => [["#IP และ UDP"], ["IP ต้นทาง", "172.16.3.10", "server01 ออกทางการ์ด NAT"], ["IP ปลายทาง : พอร์ต", `${ip} : 53`, who, 1],
    ["#DNS: คำถาม"], ["Question", ask, askWhy, 1], ["Flag rd", rd, why]];
  const toServer = (ip, who, rows) => [["#IP และ UDP"], ["IP ต้นทาง : พอร์ต", `${ip} : 53`, who], ["IP ปลายทาง", "172.16.3.10", "server01"], ["#DNS: คำตอบ"], ["status", "NOERROR", "ไม่มีข้อผิดพลาด"], ...rows];
  const NORD = "ไม่ตั้ง", NOWHY = "ไม่ขอให้ถามแทน ขอเพียงสิ่งที่ปลายทางรู้ (Iterative)";
  const REF = ["Answer", "ว่าง", "ยังไม่ได้ IP ได้เพียงผู้ที่ควรถามต่อ (Referral)"];
  const trip = (a, b) => [[[a, b]]];

  window.FlowPlayer("dns-animation", {
    title: "ถามหา learning.pornchai.in.th", height: 300, short: 215,
    name: ["learning", ".pornchai", ".in", ".th", "."],
    nodes: { client: ["client01", "#4338ca", "192.168.10.50", 14, 50], server: ["server01", "#0f766e", "192.168.10.10", 48, 50, "172.16.3.10"], root: ["Root (.)", "#b91c1c", "198.41.0.4", 85, 16], th: [".th", "#b45309", "203.159.64.64", 85, 50], cf: ["Cloudflare", "#7c3aed", "172.64.33.144", 85, 84] },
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

  // ตัวอย่างที่ 2: สมมติว่า pornchai.in.th มี DNS ของตนเอง ไล่ครบทุกชั้นตาม QNAME Minimization ของ BIND
  // คำตอบของ Root และ .th เป็นของจริง ส่วน ns1 และ IP 203.0.113.x เป็นค่าสมมติ (ช่วงที่สงวนไว้สำหรับเอกสาร)
  const NS1 = "203.0.113.10", WEB = "203.0.113.20", D1 = "b.thains.co.th", D2 = "a.thains.co.th", OWN = `ns1.pornchai.in.th (${NS1})`;
  const s2 = (answer, status, ...cache) => [["learning.pornchai.in.th", answer, status], [0, 1, 2, 3].map((i) => cache[i] || NONE)];
  const askNS = (ip, who, zone, why) => fromServer(ip, who, NORD, NOWHY, `${zone} IN NS`, why);

  window.FlowPlayer("dns-animation-2", {
    title: "ไล่ครบทุกชั้น . → th → in → pornchai", height: 350, short: 260,
    name: ["learning", ".pornchai", ".in", ".th", "."],
    nodes: { client: ["client01", "#4338ca", "192.168.10.50", 14, 50], server: ["server01", "#0f766e", "192.168.10.10", 48, 50, "172.16.3.10"], root: ["Root (.)", "#b91c1c", "198.41.0.4", 85, 12.5], th: [".th", "#b45309", "203.159.64.64", 85, 37.5], inth: [".in.th", "#0369a1", "122.155.23.64", 85, 62.5], own: ["ns1.pornchai", "#7c3aed", NS1, 85, 87.5] },
    lines: [["client", "server"], ["server", "root"], ["server", "th"], ["server", "inth"], ["server", "own"]],
    cards: [["client01", "#4338ca", ["ถามหา", "ได้ IP", "สถานะ"]], ["Cache ของ server01 (BIND)", "#0f766e", ["ผู้ดูแล .th", "ผู้ดูแล .in.th", "ผู้ดูแล pornchai.in.th", "IP ของ learning"]]],
    scenes: [
      { tab: "เริ่มต้น", color: GRAY, title: "สมมติว่า pornchai.in.th ตั้ง DNS Server ของตนเอง", text: "เจ้าของโดเมนไม่ได้ฝาก Zone ไว้กับผู้ให้บริการ แต่ติดตั้ง BIND เองชื่อ ns1.pornchai.in.th คล้ายที่ server01 เป็นเจ้าของ vecskill.ovec server01 จะไล่ถามจากขวาไปซ้ายทีละชั้น",
        state: s2(NONE, "-ยังไม่ได้ถาม"), rows: [["#ใครดูแลชั้นใด"], ["Root (.)", "a.root-servers.net\n198.41.0.4", "รู้ว่าใครดูแล .th"], [".th", `${D1}\n203.159.64.64`, "รู้ว่าใครดูแล .in.th, .co.th และ .ac.th"], [".in.th", `${D2}\n122.155.23.64`, "รู้ว่าใครดูแลโดเมนที่จดใต้ .in.th"], ["pornchai.in.th (สมมติ)", `ns1.pornchai.in.th\n${NS1}`, "เก็บ Zone ซึ่งมี Host ชื่อ learning", 1]] },
      { tab: "1 client ถาม", pkt: "ถาม", hops: trip("client", "server"), glow: { server: "" }, color: BLUE, kind: "Recursive: ขอคำตอบสุดท้าย", lit: [0, 1, 2, 3, 4], title: "1. client01 → server01: “learning.pornchai.in.th คือ IP ใด”", text: "เหมือนตัวอย่างแรก client01 ถามครั้งเดียวแล้วรอ ส่วน server01 ไม่มีคำตอบใน Cache จึงเริ่มไล่ถามจากจุดท้ายชื่อ",
        state: s2(NONE, WAIT), rows: [["#IP และ UDP"], ["IP ต้นทาง", "192.168.10.50", "client01 ใช้พอร์ตสุ่ม"], ["IP ปลายทาง : พอร์ต", "192.168.10.10 : 53", "DNS ของวง LAB"], ["#DNS: คำถาม"], ["Question", `${Q} IN A`, "ขอ IPv4 ของชื่อนี้", 1], ["Flag rd", "ตั้งไว้", "ช่วยหาจนได้คำตอบ", 1]] },
      { tab: "2 ถาม Root (.)", pkt: "th ?", hops: trip("server", "root"), glow: { root: "" }, color: BLUE, kind: "ชั้นที่ 1: Root", lit: [4], title: "2. server01 → Root: “ใครดูแล th.”", text: "BIND รุ่นปัจจุบันถามเท่าที่ชั้นนั้นต้องรู้ Root จึงไม่เห็นว่าผู้ใช้กำลังหา learning",
        state: s2(NONE, WAIT), rows: askNS("198.41.0.4", "a.root-servers.net", "th.", "ขอรายชื่อผู้ดูแล .th ไม่ใช่ชื่อเต็ม") },
      { tab: "3 Root ตอบ", pkt: "ไป .th", hops: trip("root", "server"), glow: { server: "" }, color: AMBER, kind: "ชั้นที่ 1: Root", lit: [3, 4], title: "3. Root → server01: “ให้ไปถามผู้ดูแล .th”", text: "ได้ชื่อพร้อม IP ของผู้ดูแล .th ทั้ง 6 เครื่อง server01 เลือกมาหนึ่งเครื่อง",
        state: s2(NONE, WAIT, D1), rows: toServer("198.41.0.4", "a.root-servers.net", [REF, ["Authority", `th.  172800  NS  ${D1}.`, "แสดง 1 จาก 6 เครื่อง", 1], ["Additional", `${D1}.  172800  A  203.159.64.64`, "IP ที่แนบมา (Glue)", 1]]) },
      { tab: "4 ถาม .th", pkt: "in.th ?", hops: trip("server", "th"), glow: { th: "" }, color: BLUE, kind: "ชั้นที่ 2: .th", lit: [3, 4], title: "4. server01 → .th: “ใครดูแล in.th.”", text: "ขยับไปทางซ้ายหนึ่งส่วน .in.th เป็นหมวดสำหรับบุคคลทั่วไป คู่กับ .co.th ของนิติบุคคล และ .ac.th ของสถานศึกษา",
        state: s2(NONE, WAIT, D1), rows: askNS("203.159.64.64", D1, "in.th.", "ขอรายชื่อผู้ดูแล .in.th") },
      { tab: "5 .th ตอบ", pkt: "ไป .in.th", hops: trip("th", "server"), glow: { server: "" }, color: AMBER, kind: "ชั้นที่ 2: .th", lit: [2, 3, 4], title: "5. .th → server01: “ผู้ดูแล .in.th คือเครื่องเหล่านี้”", text: "ของจริงเครื่องชุดเดียวกันดูแลทั้ง .th และ .in.th จึงตอบในฐานะเจ้าของ (มี aa) และถ้าถามด้วยชื่อเต็มจะข้ามชั้นนี้ได้เหมือนตัวอย่างแรก ภาพนี้แยกให้เห็นว่าเป็นคนละชั้น",
        state: s2(NONE, WAIT, D1, D2), rows: toServer("203.159.64.64", D1, [["Flag aa", "ตั้งไว้", "เครื่องนี้เป็นเจ้าของ Zone in.th ด้วย"], ["Answer", `in.th.  86400  NS  ${D2}.`, "แสดง 1 จาก 6 เครื่อง", 1], ["Additional", "ไม่มี IP แนบ", "Root ให้ IP ของเครื่องนี้มาแล้วในขั้นที่ 3"]]) },
      { tab: "6 ถาม .in.th", pkt: "pornchai.in.th ?", hops: trip("server", "inth"), glow: { inth: "" }, color: BLUE, kind: "ชั้นที่ 3: .in.th", lit: [2, 3, 4], title: "6. server01 → .in.th: “ใครดูแล pornchai.in.th.”", text: "ขยับไปทางซ้ายอีกหนึ่งส่วน ถึงชั้นที่เก็บรายชื่อโดเมนซึ่งบุคคลจดทะเบียนไว้",
        state: s2(NONE, WAIT, D1, D2), rows: askNS("122.155.23.64", D2, "pornchai.in.th.", "ขอรายชื่อผู้ดูแลโดเมนนี้") },
      { tab: "7 .in.th ตอบ", pkt: "ไป ns1", hops: trip("inth", "server"), glow: { server: "" }, color: AMBER, kind: "ชั้นที่ 3: .in.th", lit: [1, 2, 3, 4], title: "7. .in.th → server01: “ให้ไปถาม ns1.pornchai.in.th”", text: "ต่างจากตัวอย่างแรก ครั้งนี้ต้องแนบ IP มาด้วย เพราะ ns1 อยู่ในโดเมนที่กำลังหาเอง ถ้าไม่แนบจะวนไม่รู้จบ: ต้องรู้ IP ของ ns1 จึงจะถามได้ แต่ต้องถาม ns1 จึงจะรู้ IP",
        state: s2(NONE, WAIT, D1, D2, OWN), rows: toServer("122.155.23.64", D2, [REF, ["Authority", "pornchai.in.th.  7200  NS  ns1.pornchai.in.th.", "ผู้ดูแลอยู่ในโดเมนของตนเอง", 1], ["Additional", `ns1.pornchai.in.th.  7200  A  ${NS1}`, "Glue Record เจ้าของโดเมนแจ้งไว้กับผู้รับจด", 1]]) },
      { tab: "8 ถาม pornchai", pkt: "learning ?", hops: trip("server", "own"), glow: { own: "" }, color: BLUE, kind: "ชั้นที่ 4: pornchai.in.th", lit: [0, 1, 2, 3, 4], title: "8. server01 → ns1.pornchai.in.th: “learning คือ IP ใด”", text: "ถึงเจ้าของ Zone แล้วจึงถามด้วยชื่อเต็มเป็นครั้งแรก และเปลี่ยนจากถาม NS เป็นถาม A",
        state: s2(NONE, WAIT, D1, D2, OWN), rows: fromServer(NS1, "ns1.pornchai.in.th", NORD, NOWHY) },
      { tab: "9 ได้คำตอบ", pkt: "A", hops: trip("own", "server"), glow: { server: "" }, color: GREEN, kind: "ชั้นที่ 4: pornchai.in.th", lit: [0, 1, 2, 3, 4], title: `9. ns1.pornchai.in.th → server01: “learning คือ ${WEB}”`, text: "ns1 อ่านจากไฟล์ Zone บรรทัด learning IN A ซึ่งเจ้าของเขียนเอง เหมือนไฟล์ db.vecskill.ovec ที่จะเขียนในปฏิบัติการ ได้ IP ของเครื่องเว็บจริง ไม่ใช่ IP ของผู้ให้บริการ",
        state: s2(NONE, WAIT, D1, D2, OWN, WEB), rows: toServer(NS1, "ns1.pornchai.in.th", [["Flag aa", "ตั้งไว้", "เจ้าของ Zone ตอบเอง", 1], ["Answer", `${Q}  3600  A  ${WEB}`, "คำตอบที่ต้องการ", 1]]) },
      { tab: "10 ตอบ client", pkt: "A", hops: trip("server", "client"), glow: { client: "" }, color: GREEN, kind: "ส่งคำตอบสุดท้าย", lit: [0, 1, 2, 3, 4], title: "10. server01 → client01: ส่งคำตอบ แล้วเก็บใน Cache", text: "client01 เห็นผลเหมือนตัวอย่างแรกทุกอย่าง ต่างกันเพียงว่าใครเป็นผู้เก็บ Zone การดูแลเองได้ควบคุมทุกอย่าง แต่ถ้า ns1 หยุด ทุกชื่อในโดเมนจะหาไม่พบ จึงควรมี DNS สำรองอย่างน้อยหนึ่งเครื่อง",
        state: s2(WEB, "พร้อมเปิดเว็บ", D1, D2, OWN, WEB), rows: [["#DNS: คำตอบ"], ["status", "NOERROR", "ไม่มีข้อผิดพลาด"], ["Flag aa", "ไม่ตั้ง", "เป็นคำตอบที่ถามต่อมา"], ["Answer", `${Q}  3600  A  ${WEB}`, "IP ของ learning", 1], ["#เทียบสองตัวอย่าง"], ["ผู้เก็บ Zone", "1: Cloudflare\n2: ns1 ของเราเอง", "Root, .th และ .in.th ทำงานเหมือนเดิม", 1], ["IP ของ DNS", "1: ต้องไปหาเพิ่ม\n2: แนบมาเป็น Glue", "ขึ้นกับว่าชื่อ DNS อยู่ในโดเมนตนเองหรือไม่", 1]] }
    ]
  });
})();
