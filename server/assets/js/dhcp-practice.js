/* หน่วยที่ 6: แบบฝึก 3 ชุด — เรียงขั้นตอน DORA, วางแผนช่วง IP, อ่านหลักฐาน */
(function () {
  "use strict";
  const { el, frame, bar, button, say, quizBox } = window.PracticeKit;

  const dora = document.getElementById("dora-practice");
  if (dora) {
    const STEP = [["Discover", "ลูกข่าย → ทุกเครื่อง", "0.0.0.0.68 > 255.255.255.255.67", "มีใครแจก IP บ้าง"], ["Offer", "แม่ข่าย → ลูกข่าย", "192.168.10.10.67 > 192.168.10.100.68", "เสนอ 192.168.10.100"], ["Request", "ลูกข่าย → ทุกเครื่อง", "0.0.0.0.68 > 255.255.255.255.67", "ขอใช้ 192.168.10.100 ของ 192.168.10.10"], ["ACK", "แม่ข่าย → ลูกข่าย", "192.168.10.10.67 > 192.168.10.100.68", "ตกลง ใช้ได้ 600 วินาที"]];
    const SHOW = [2, 0, 3, 1];
    let done = 0, wrong = "";
    const draw = () => {
      const top = bar("กดข้อความตามลำดับที่เกิดขึ้นจริง"), body = el("div", "padding:12px;"), row = el("div", "display:flex; flex-wrap:wrap; gap:8px;");
      SHOW.forEach((i) => { const b = button(STEP[i][0], () => { if (i === done) { done++; wrong = ""; } else if (i > done) wrong = STEP[i][0]; draw(); }, i < done); row.append(b); });
      row.append(button("เริ่มใหม่", () => { done = 0; wrong = ""; draw(); }));
      body.append(row);
      STEP.slice(0, done).forEach(([n, who, pkt, msg], i) => { const d = el("div", "margin-top:10px; padding:8px 12px; border-left:4px solid #4338ca; background:#f8fafc; line-height:1.6;"); d.append(el("strong", "", `${i + 1}. ${n} `), el("span", "", `${who}: ${msg}`), el("div", "font-family:monospace; font-size:0.82rem; color:#475569; overflow-wrap:anywhere;", pkt)); body.append(d); });
      dora.replaceChildren(top, body, done === 4 ? say("✓ ครบสี่ขั้น สังเกตว่า Request ยังส่งถึงทุกเครื่อง เพื่อบอกแม่ข่ายอื่นที่เสนอมาด้วยว่าไม่ได้เลือก", "ok") : wrong ? say(`ยังไม่ใช่ ${wrong} ลองคิดว่าตอนนี้ฝ่ายใดยังไม่รู้อะไร`, "bad") : say(done ? `ถูกต้อง เหลืออีก ${4 - done} ข้อความ` : "ลูกข่ายเพิ่งเปิดเครื่อง ยังไม่มี IP และไม่รู้ว่าแม่ข่ายอยู่ที่ใด", "info"));
    };
    frame(dora); draw();
  }

  const plan = document.getElementById("pool-practice");
  if (plan) quizBox(plan, ["เหมาะสม", "มีปัญหา"], [
    ["$server01 ตั้ง IP คงที่ 192.168.10.10\nPool: 192.168.10.1 - 192.168.10.254", 1, "Pool ทับ IP คงที่ของ server01 ลูกข่ายอาจได้ 192.168.10.10 ซ้ำกับแม่ข่าย"],
    ["$Subnet: 192.168.10.0/24\nPool: 192.168.10.100 - 192.168.10.199\nจอง 192.168.10.50 ให้เครื่องพิมพ์", 0, "แยกช่วงชัดเจน: ต่ำกว่า 100 สำหรับค่าคงที่และการจอง 100–199 สำหรับแจก"],
    ["$ร้านกาแฟมีลูกค้าวันละ 300 คน ใช้คนละ 30 นาที\nPool 100 หมายเลข, Lease 8 ชั่วโมง", 1, "ลูกค้ากลับแล้วแต่ IP ยังถูกจองไว้ จึงหมดก่อนเย็น ลด Lease เหลือ 1 ชั่วโมงหรือน้อยกว่า"],
    ["$สำนักงาน 40 คน ใช้เครื่องประจำ\nPool 100 หมายเลข, Lease 8 ชั่วโมง", 0, "เครื่องเดิมกลับมาทุกวัน Lease ยาวลดจำนวนการขอและทนต่อการที่แม่ข่ายหยุดชั่วคราว"]
  ]);

  const ev = document.getElementById("evidence-practice");
  if (ev) quizBox(ev, ["ตั้งการ์ดผิด", "Subnet ไม่ตรงวง", "ไฟล์ JSON ผิด", "มีแม่ข่าย DHCP อื่น"], [
    ["$Active: failed\nsyntax error, unexpected authoritative, expecting \",\" or }", 2, "ขาดเครื่องหมาย , ท้ายบรรทัดก่อนหน้า ข้อความชี้บรรทัดที่อ่านแล้วงง ไม่ใช่บรรทัดที่ผิด"],
    ["$$ sudo ss -lnup | grep :67\n172.16.3.10:67   kea-dhcp4\n\nลูกข่ายอยู่วง 192.168.10.0/24", 0, "Kea รอรับที่การ์ด NAT แทนการ์ด LAB จึงไม่ได้ยินลูกข่ายเลย"],
    ["$Log มี DHCP4_QUERY_LABEL ทุกครั้งที่ลูกข่ายขอ แต่ไม่มี DHCP4_LEASE_OFFER\nss แสดง 192.168.10.10:67", 1, "ได้ยินคำขอแล้วแต่ไม่มี Subnet ใดตรงกับการ์ดที่รับ จึงไม่มีอะไรจะเสนอ"],
    ["$ลูกข่ายได้ 192.168.1.37 ทั้งที่ Pool คือ 192.168.10.100–199\nLog ของ Kea ไม่มีบรรทัดของเครื่องนี้", 3, "มีผู้ตอบก่อน เช่น Router ที่นำมาเสียบเอง ดูหมายเลขผู้แจกที่ Server-ID ใน tcpdump"]
  ]);
})();
