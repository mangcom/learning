/* หน่วยที่ 6: ภาพเคลื่อนไหว DORA — ค่าทุกช่องมาจาก tcpdump จริงของการทดลองในหน่วยนี้
   (เปลี่ยนเฉพาะ MAC ของ server01 ให้จำง่าย) ตัวเล่นอยู่ใน flow-player.js */
(function () {
  "use strict";
  const CMAC = "00:0c:29:aa:bb:01", SMAC = "00:0c:29:aa:bb:10", ALL = "ff:ff:ff:ff:ff:ff", XID = "0x82eeab6d";
  const OPTIONS = [
    ["Your IP (yiaddr)", "192.168.10.100", "IP ที่แม่ข่ายเลือกจาก Pool", 1],
    ["Subnet Mask (1)", "255.255.255.0", "ขนาดของวง เท่ากับ /24"],
    ["Router (3)", "192.168.10.10", "Gateway ทางออกไปวงอื่น"],
    ["DNS Server (6)", "192.168.10.10", "เครื่องที่ใช้ถามชื่อ"],
    ["Domain Name (15)", "vecskill.ovec", "ชื่อโดเมนของวง"],
    ["Lease Time (51)", "600 วินาที", "อายุการเช่า IP", 1],
    ["Server ID (54)", "192.168.10.10", "บอกว่าแม่ข่ายใดเป็นผู้ตอบ", 1]
  ];
  // แต่ละแถว: [ช่อง, ค่า, ความหมาย, เน้นหรือไม่] ขึ้นต้นด้วย # คือหัวข้อชั้นของแพ็กเก็ต
  const fromClient = (dhcp) => [
    ["#Ethernet"], ["MAC ต้นทาง", CMAC, "client01"], ["MAC ปลายทาง", ALL, "ทุกเครื่องในวง (Broadcast)", 1],
    ["#IP และ UDP"], ["IP ต้นทาง : พอร์ต", "0.0.0.0 : 68", "ยังไม่มี IP ใช้"], ["IP ปลายทาง : พอร์ต", "255.255.255.255 : 67", "ทุกเครื่อง ที่พอร์ตของแม่ข่าย DHCP"],
    ["#DHCP"], ...dhcp];
  const fromServer = (dhcp) => [
    ["#Ethernet"], ["MAC ต้นทาง", SMAC, "server01"], ["MAC ปลายทาง", CMAC, "client01 เครื่องเดียว (Unicast)", 1],
    ["#IP และ UDP"], ["IP ต้นทาง : พอร์ต", "192.168.10.10 : 67", "server01"], ["IP ปลายทาง : พอร์ต", "192.168.10.100 : 68", "หมายเลขที่กำลังจะให้ ส่งถึงได้เพราะใช้ MAC นำทาง"],
    ["#DHCP"], ...dhcp];

  const BLUE = "#2563eb", GREEN = "#15803d", GRAY = "#475569", NONE = "-ยังไม่มี";
  const SET = ["192.168.10.100", "255.255.255.0", "192.168.10.10", "192.168.10.10", "600 วินาที"], EMPTY = [NONE, NONE, NONE, NONE, NONE];
  // ค่าในการ์ดที่ขึ้นต้นด้วย - แสดงเป็นสีเทา (ยังไม่มีผล)
  const state = (client, status, pool, lease) => [[CMAC, ...client, status], ["192.168.10.100 ถึง .199", pool, lease]];
  const NOLEASE = "-ยังไม่บันทึก", LEASED = "บันทึกแล้ว 600 วินาที", OWNER = `ให้เช่าแก่ ${CMAC}`;
  const ask = { hops: [[["client", "sw"]], [["sw", "server"], ["sw", "other"]]], kind: "Broadcast ถึงทุกเครื่อง", glow: { server: "", other: "รับแล้วทิ้ง" } };
  const reply = { hops: [[["server", "sw"]], [["sw", "client"]]], kind: "Unicast ถึงเครื่องเดียว", glow: { client: "" } };
  const SCENES = [
    { tab: "เริ่มต้น", color: GRAY, title: "client01 เพิ่งเปิดเครื่อง", text: "มีเพียง MAC Address ที่ติดมากับการ์ดเครือข่าย ยังไม่มี IP และไม่รู้ว่าแม่ข่าย DHCP อยู่ที่ใด กด “เล่น” หรือ “ถัดไป” เพื่อเริ่ม",
      state: state(EMPTY, "-รอผู้แจก IP", "-ว่าง", NOLEASE), rows: [["#เครื่องในวง 192.168.10.0/24"], ["client01", CMAC, "ลูกข่ายที่กำลังขอ IP"], ["server01", `${SMAC}  192.168.10.10`, "แม่ข่าย DHCP (Kea) แจก .100 ถึง .199"], ["เครื่องอื่น", "00:0c:29:aa:bb:77", "ใช้ดูว่าข้อความใดส่งถึงทุกเครื่อง"]] },
    { tab: "1 Discover", pkt: "Discover", ...ask, color: BLUE, title: "1. Discover: “มีใครแจก IP บ้าง”", text: "client01 ไม่รู้จักใครจึงส่งถึงทุกเครื่อง เครื่องอื่นได้รับด้วยแต่ทิ้งไป เพราะไม่ได้เปิดพอร์ต 67 มีเพียง server01 ที่ตอบ",
      state: state(EMPTY, "-รอผู้แจก IP", "ว่าง กำลังเลือกให้ client01", NOLEASE), rows: fromClient([["Message Type (53)", "Discover", "ชนิดของข้อความ", 1], ["Transaction ID", XID, "เลขสุ่มของรอบนี้ ใช้จับคู่คำถามกับคำตอบ"], ["Client MAC (chaddr)", CMAC, "บอกแม่ข่ายว่าใครขอ", 1], ["Hostname (12)", "client01", "ชื่อเครื่องที่ขอ"], ["Parameter Request (55)", "1, 3, 6, 15, …", "ค่าที่อยากได้: Mask, Gateway, DNS, โดเมน"]]) },
    { tab: "2 Offer", pkt: "Offer", ...reply, color: GREEN, title: "2. Offer: “ใช้ 192.168.10.100 ไหม”", text: "server01 เลือกหมายเลขว่างจาก Pool แล้วเสนอพร้อมค่าอื่น ตอนนี้เป็นเพียงข้อเสนอ client01 ยังใช้ IP นี้ไม่ได้",
      state: state(EMPTY, "-ได้รับข้อเสนอ 192.168.10.100", "เสนอให้ client01 รอคำตอบ", NOLEASE), rows: fromServer([["Message Type (53)", "Offer", "ชนิดของข้อความ", 1], ["Transaction ID", XID, "เลขเดิม client01 จึงรู้ว่าตอบคำถามของตน"], ...OPTIONS]) },
    { tab: "3 Request", pkt: "Request", ...ask, color: BLUE, title: "3. Request: “ขอใช้ .100 ของ server01”", text: "ยังส่งถึงทุกเครื่อง เพราะอาจมีแม่ข่ายหลายเครื่องเสนอมา Server ID บอกว่าเลือกใคร แม่ข่ายอื่นเห็นแล้วจะเก็บข้อเสนอของตนคืน",
      state: state(EMPTY, "-ขอใช้ 192.168.10.100 แล้ว รอยืนยัน", "client01 ตอบรับ กำลังบันทึก", NOLEASE), rows: fromClient([["Message Type (53)", "Request", "ชนิดของข้อความ", 1], ["Transaction ID", XID, "ยังเป็นรอบเดียวกัน"], ["Client MAC (chaddr)", CMAC, "ผู้ขอ"], ["Requested IP (50)", "192.168.10.100", "หมายเลขที่ขอใช้", 1], ["Server ID (54)", "192.168.10.10", "เลือกข้อเสนอของ server01", 1], ["Hostname (12)", "client01", "ชื่อเครื่องที่ขอ"]]) },
    { tab: "4 ACK", pkt: "ACK", ...reply, color: GREEN, title: "4. ACK: “ตกลง ใช้ได้ 600 วินาที”", text: "server01 บันทึก Lease ลงไฟล์ แล้วยืนยันพร้อมส่งค่าทั้งหมดอีกครั้ง ถ้าให้ไม่ได้จะตอบ NAK และ client01 ต้องเริ่มที่ Discover ใหม่",
      state: state(EMPTY, "-ได้รับการยืนยันแล้ว กำลังตรวจว่า IP ไม่ซ้ำ", OWNER, LEASED), rows: fromServer([["Message Type (53)", "ACK", "ชนิดของข้อความ", 1], ["Transaction ID", XID, "ยังเป็นรอบเดียวกัน"], ...OPTIONS]) },
    { tab: "ใช้งานได้", pkt: "ARP", ...ask, glow: { client: "", other: "ไม่ใช่ของฉัน" }, color: GRAY, title: "ตรวจหมายเลขซ้ำ แล้วเริ่มใช้งาน", text: "client01 ถามทั้งวงด้วย ARP ว่ามีใครใช้ .100 อยู่หรือไม่ ไม่มีใครตอบจึงตั้งค่าการ์ดและใช้งานได้ ลูกข่ายบางระบบข้ามการตรวจนี้ เมื่อผ่านไป 300 วินาทีจะขอต่ออายุด้วย Request และ ACK เท่านั้น",
      subs: { client: "192.168.10.100" }, state: state(SET, "พร้อมใช้งาน", OWNER, LEASED), rows: [["#Ethernet"], ["MAC ต้นทาง", CMAC, "client01"], ["MAC ปลายทาง", ALL, "ทุกเครื่องในวง (Broadcast)"], ["#ARP (ไม่ใช่ DHCP)"], ["คำถาม", "who-has 192.168.10.100", "มีใครใช้หมายเลขนี้อยู่หรือไม่", 1], ["ผู้ถาม", "0.0.0.0", "ยังไม่ใช้ IP ใหม่จนกว่าจะแน่ใจ"], ["คำตอบ", "ไม่มี", "หมายเลขว่าง ใช้ได้", 1]] }
  ];

  window.FlowPlayer("dora-animation", {
    title: "DORA ทีละขั้น", height: 270, short: 215,
    nodes: { client: ["client01", "#4338ca", "ไม่มี IP", 15, 34], sw: ["สวิตช์", "#64748b", "วง LAB", 50, 34, "192.168.10.0/24"], server: ["server01", "#0f766e", "192.168.10.10", 86, 34], other: ["เครื่องอื่น", "#64748b", "ไม่เกี่ยวข้อง", 50, 80, "192.168.10.101"] },
    lines: [["client", "server"], ["sw", "other"]],
    cards: [["ค่าบนการ์ดของ client01", "#4338ca", ["MAC", "IP", "Mask", "Gateway", "DNS", "Lease", "สถานะ"]], ["สมุดของ server01 (Kea)", "#0f766e", ["Pool", ".100", "Lease"]]],
    scenes: SCENES
  });
})();
