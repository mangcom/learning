/* หน่วยที่ 6: ภาพเคลื่อนไหว DORA — ค่าทุกช่องมาจาก tcpdump จริงของการทดลองในหน่วยนี้
   (เปลี่ยนเฉพาะ MAC ของ server01 ให้จำง่าย) */
(function () {
  "use strict";
  const root = document.getElementById("dora-animation");
  if (!root) return;
  const { el, frame, bar, button } = window.PracticeKit;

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

  const BLUE = "#2563eb", GREEN = "#15803d", GRAY = "#475569", NONE = "ยังไม่มี";
  const SET = ["192.168.10.100", "255.255.255.0", "192.168.10.10", "192.168.10.10", "600 วินาที"], EMPTY = [NONE, NONE, NONE, NONE, NONE];
  const SCENES = [
    { tab: "เริ่มต้น", color: GRAY, title: "client01 เพิ่งเปิดเครื่อง", text: "มีเพียง MAC Address ที่ติดมากับการ์ดเครือข่าย ยังไม่มี IP และไม่รู้ว่าแม่ข่าย DHCP อยู่ที่ใด กด “เล่น” หรือ “ถัดไป” เพื่อเริ่ม",
      client: EMPTY, offer: "", pool: "ว่าง", rows: [["#เครื่องในวง 192.168.10.0/24"], ["client01", CMAC, "ลูกข่ายที่กำลังขอ IP"], ["server01", `${SMAC}  192.168.10.10`, "แม่ข่าย DHCP (Kea) แจก .100 ถึง .199"], ["เครื่องอื่น", "00:0c:29:aa:bb:77", "ใช้ดูว่าข้อความใดส่งถึงทุกเครื่อง"]] },
    { tab: "1 Discover", pkt: "Discover", from: "client", all: true, color: BLUE, title: "1. Discover: “มีใครแจก IP บ้าง”", text: "client01 ไม่รู้จักใครจึงส่งถึงทุกเครื่อง เครื่องอื่นได้รับด้วยแต่ทิ้งไป เพราะไม่ได้เปิดพอร์ต 67 มีเพียง server01 ที่ตอบ",
      client: EMPTY, offer: "", pool: "ว่าง กำลังเลือกให้ client01", rows: fromClient([["Message Type (53)", "Discover", "ชนิดของข้อความ", 1], ["Transaction ID", XID, "เลขสุ่มของรอบนี้ ใช้จับคู่คำถามกับคำตอบ"], ["Client MAC (chaddr)", CMAC, "บอกแม่ข่ายว่าใครขอ", 1], ["Hostname (12)", "client01", "ชื่อเครื่องที่ขอ"], ["Parameter Request (55)", "1, 3, 6, 15, …", "ค่าที่อยากได้: Mask, Gateway, DNS, โดเมน"]]) },
    { tab: "2 Offer", pkt: "Offer", from: "server", color: GREEN, title: "2. Offer: “ใช้ 192.168.10.100 ไหม”", text: "server01 เลือกหมายเลขว่างจาก Pool แล้วเสนอพร้อมค่าอื่น ตอนนี้เป็นเพียงข้อเสนอ client01 ยังใช้ IP นี้ไม่ได้",
      client: EMPTY, offer: "ได้รับข้อเสนอ 192.168.10.100", pool: "เสนอให้ client01 รอคำตอบ", rows: fromServer([["Message Type (53)", "Offer", "ชนิดของข้อความ", 1], ["Transaction ID", XID, "เลขเดิม client01 จึงรู้ว่าตอบคำถามของตน"], ...OPTIONS]) },
    { tab: "3 Request", pkt: "Request", from: "client", all: true, color: BLUE, title: "3. Request: “ขอใช้ .100 ของ server01”", text: "ยังส่งถึงทุกเครื่อง เพราะอาจมีแม่ข่ายหลายเครื่องเสนอมา Server ID บอกว่าเลือกใคร แม่ข่ายอื่นเห็นแล้วจะเก็บข้อเสนอของตนคืน",
      client: EMPTY, offer: "ขอใช้ 192.168.10.100 แล้ว รอยืนยัน", pool: "client01 ตอบรับ กำลังบันทึก", rows: fromClient([["Message Type (53)", "Request", "ชนิดของข้อความ", 1], ["Transaction ID", XID, "ยังเป็นรอบเดียวกัน"], ["Client MAC (chaddr)", CMAC, "ผู้ขอ"], ["Requested IP (50)", "192.168.10.100", "หมายเลขที่ขอใช้", 1], ["Server ID (54)", "192.168.10.10", "เลือกข้อเสนอของ server01", 1], ["Hostname (12)", "client01", "ชื่อเครื่องที่ขอ"]]) },
    { tab: "4 ACK", pkt: "ACK", from: "server", color: GREEN, title: "4. ACK: “ตกลง ใช้ได้ 600 วินาที”", text: "server01 บันทึก Lease ลงไฟล์ แล้วยืนยันพร้อมส่งค่าทั้งหมดอีกครั้ง ถ้าให้ไม่ได้จะตอบ NAK และ client01 ต้องเริ่มที่ Discover ใหม่",
      client: EMPTY, offer: "ได้รับการยืนยันแล้ว กำลังตรวจว่า IP ไม่ซ้ำ", pool: `ให้เช่าแก่ ${CMAC}`, rows: fromServer([["Message Type (53)", "ACK", "ชนิดของข้อความ", 1], ["Transaction ID", XID, "ยังเป็นรอบเดียวกัน"], ...OPTIONS]) },
    { tab: "ใช้งานได้", pkt: "ARP", from: "client", all: true, color: GRAY, title: "ตรวจหมายเลขซ้ำ แล้วเริ่มใช้งาน", text: "client01 ถามทั้งวงด้วย ARP ว่ามีใครใช้ .100 อยู่หรือไม่ ไม่มีใครตอบจึงตั้งค่าการ์ดและใช้งานได้ ลูกข่ายบางระบบข้ามการตรวจนี้ เมื่อผ่านไป 300 วินาทีจะขอต่ออายุด้วย Request และ ACK เท่านั้น",
      client: SET, offer: "พร้อมใช้งาน", pool: `ให้เช่าแก่ ${CMAC}`, rows: [["#Ethernet"], ["MAC ต้นทาง", CMAC, "client01"], ["MAC ปลายทาง", ALL, "ทุกเครื่องในวง (Broadcast)"], ["#ARP (ไม่ใช่ DHCP)"], ["คำถาม", "who-has 192.168.10.100", "มีใครใช้หมายเลขนี้อยู่หรือไม่", 1], ["ผู้ถาม", "0.0.0.0", "ยังไม่ใช้ IP ใหม่จนกว่าจะแน่ใจ"], ["คำตอบ", "ไม่มี", "หมายเลขว่าง ใช้ได้", 1]] }
  ];

  // ตำแหน่งเป็นเปอร์เซ็นต์ของเวที จึงย่อได้บนโทรศัพท์
  const POS = { client: [16, 34], sw: [50, 34], server: [84, 34], other: [50, 82] };
  const still = window.matchMedia("(prefers-reduced-motion: reduce)");
  let now = 0, playing = false, slow = false, run = 0, timer = 0;

  frame(root);
  const top = bar("DORA ทีละขั้น"), tabs = bar(), stage = el("div", "position:relative; height:250px; background:#f8fafc; overflow:hidden;");
  stage.setAttribute("aria-hidden", "true");
  stage.innerHTML = '<svg width="100%" height="100%" style="position:absolute; inset:0;"><g stroke="#94a3b8" stroke-width="2"><line x1="16%" y1="34%" x2="84%" y2="34%"/><line x1="50%" y1="34%" x2="50%" y2="82%"/></g></svg>';
  const place = (e, [x, y]) => { e.style.left = x + "%"; e.style.top = y + "%"; };
  const CENTER = "position:absolute; transform:translate(-50%,-50%); text-align:center; line-height:1.4;";
  const node = (key, name, color) => {
    const d = el("div", `${CENTER} min-width:72px; padding:8px 4px; border:2px solid ${color}; border-radius:8px; background:#fff; font-size:0.78rem; color:#334155; transition:box-shadow .25s;`);
    const sub = el("div", "white-space:nowrap;"); d.append(el("strong", `color:${color}; font-size:0.88rem;`, name), sub); place(d, POS[key]); stage.append(d);
    return { d, sub, color };
  };
  const N = { client: node("client", "client01", "#4338ca"), sw: node("sw", "สวิตช์", "#64748b"), server: node("server", "server01", "#0f766e"), other: node("other", "เครื่องอื่น", "#64748b") };
  N.sw.sub.textContent = "วง LAB"; N.server.sub.textContent = "192.168.10.10";
  const kind = el("div", "position:absolute; left:10px; top:8px; font-size:0.8rem; font-weight:700;"); stage.append(kind);

  const title = el("div", "font-weight:700; font-size:1.02rem;"), text = el("div", "grid-area:1/1; line-height:1.65;");
  const caption = el("div", "padding:12px 14px; border-top:1px solid #cbd5e1;"), live = el("div", "");
  live.setAttribute("aria-live", "polite"); live.append(title); caption.append(live);

  // วางทุกฉากซ้อนในช่องเดียวกัน ความสูงจึงคงที่และหน้าเว็บไม่กระตุกขณะเล่น
  const stack = (make) => { const g = el("div", "display:grid;"); const items = SCENES.map((s) => { const d = make(s); d.style.gridArea = "1 / 1"; d.style.minWidth = "0"; g.append(d); return d; }); return { g, show: (n) => items.forEach((d, i) => { d.style.visibility = i === n ? "visible" : "hidden"; }) }; };
  const words = stack((s) => el("div", "line-height:1.65; font-size:0.94rem;", s.text)); caption.append(words.g);
  const MONO = "font-family:Consolas,monospace; font-size:0.86rem; overflow-wrap:anywhere;";
  const rows = stack((s) => {
    const d = el("div", "");
    s.rows.forEach(([k, v, why, hot]) => {
      if (k[0] === "#") { d.append(el("div", "padding:5px 14px; background:#e2e8f0; font-weight:700; font-size:0.84rem;", k.slice(1))); return; }
      const r = el("div", `display:flex; flex-wrap:wrap; gap:0 12px; padding:5px 14px; border-top:1px solid #e2e8f0; font-size:0.86rem; line-height:1.55; ${hot ? "background:#fef9c3;" : ""}`);
      r.append(el("span", "flex:0 0 165px; color:#334155;", k), el("span", `flex:1 1 170px; font-weight:700; ${MONO}`, v), el("span", "flex:1 1 210px; color:#475569;", why)); d.append(r);
    });
    return d;
  });

  const cards = el("div", "display:flex; flex-wrap:wrap; gap:10px; padding:12px 14px; border-top:1px solid #cbd5e1; background:#f8fafc;");
  const card = (head, color, names) => {
    const c = el("div", `flex:1 1 260px; min-width:0; padding:8px 12px; border-left:4px solid ${color}; background:#fff; font-size:0.86rem; line-height:1.6;`); c.append(el("strong", `color:${color};`, head));
    const vals = names.map((n) => { const r = el("div", "display:flex; gap:8px;"), v = el("span", `${MONO} flex:1; min-width:0;`); r.append(el("span", "flex:0 0 84px; color:#475569;", n), v); c.append(r); return v; }); cards.append(c); return vals;
  };
  const cv = card("ค่าบนการ์ดของ client01", "#4338ca", ["MAC", "IP", "Mask", "Gateway", "DNS", "Lease", "สถานะ"]);
  const sv = card("สมุดของ server01 (Kea)", "#0f766e", ["Pool", ".100", "Lease"]);
  const put = (span, v, on) => { span.textContent = v; span.style.fontFamily = /[ก-๙]/.test(v) ? "inherit" : "Consolas,monospace"; span.style.color = on ? "#166534" : "#64748b"; span.style.fontWeight = on ? "700" : "400"; };
  const state = (n) => {
    const s = SCENES[n]; put(cv[0], CMAC, true); s.client.forEach((v, i) => put(cv[i + 1], v, v !== NONE)); put(cv[6], s.offer || "รอผู้แจก IP", n === 5);
    put(sv[0], "192.168.10.100 ถึง .199", true); put(sv[1], s.pool, n > 0); put(sv[2], n >= 4 ? "บันทึกแล้ว 600 วินาที" : "ยังไม่บันทึก", n >= 4);
    N.client.sub.textContent = n === 5 ? "192.168.10.100" : "ไม่มี IP";
  };

  const fly = async (s, from, to, ms, mine) => {
    const p = el("div", `${CENTER} white-space:nowrap; padding:4px 9px; border-radius:6px; background:${s.color}; color:#fff; font-size:0.8rem; font-weight:700; z-index:2; box-shadow:0 2px 6px rgba(15,23,42,.35);`, "✉ " + s.pkt);
    p.className = "dora-pkt"; place(p, POS[to]); stage.append(p);
    if (!still.matches) await p.animate([{ left: POS[from][0] + "%", top: POS[from][1] + "%" }, { left: POS[to][0] + "%", top: POS[to][1] + "%" }], { duration: ms, easing: "ease-in-out" }).finished.catch(() => {});
    if (mine !== run) return; p.remove();
  };
  const glow = (key, text2) => { N[key].d.style.boxShadow = `0 0 0 5px ${text2 ? "#cbd5e1" : "#86efac"}`; if (key === "other") N.other.sub.textContent = text2; };
  const clear = () => { stage.querySelectorAll(".dora-pkt").forEach((p) => p.remove()); Object.values(N).forEach((n) => { n.d.style.boxShadow = ""; }); N.other.sub.textContent = "ไม่เกี่ยวข้อง"; };

  const go = async (n) => {
    const mine = ++run, s = SCENES[n]; clearTimeout(timer); now = n; clear(); controls();
    title.textContent = s.title; title.style.color = s.color; words.show(n); rows.show(n);
    kind.textContent = !s.pkt ? "" : s.all ? "Broadcast ถึงทุกเครื่อง" : "Unicast ถึงเครื่องเดียว"; kind.style.color = s.color;
    state(n && s.pkt ? n - 1 : n);
    if (s.pkt) {
      const ms = slow ? 1800 : 1000, back = s.from === "client" ? "server" : "client";
      await fly(s, s.from, "sw", ms, mine); if (mine !== run) return;
      await Promise.all([fly(s, "sw", back, ms, mine), s.all ? fly(s, "sw", "other", ms, mine) : null]); if (mine !== run) return;
      if (n < 5) glow(back); else glow("client");
      if (s.all) glow("other", n === 5 ? "ไม่ใช่ของฉัน" : "รับแล้วทิ้ง");
      state(n);
    }
    if (!playing) return;
    if (n === SCENES.length - 1) { playing = false; controls(); return; }
    timer = setTimeout(() => go(n + 1), n === 0 ? 600 : slow ? 12000 : 6000);
  };
  const manual = (n) => { playing = false; go(n); };

  // ปุ่มสร้างครั้งเดียวแล้วปรับสถานะ เพื่อไม่ให้โฟกัสแป้นพิมพ์หลุด
  const paint = (b, on) => { b.setAttribute("aria-pressed", String(on)); b.style.background = on ? "#1e3a8a" : "#fff"; b.style.color = on ? "#fff" : "#0f172a"; };
  const bPlay = button("▶ เล่น", () => { if (playing) { playing = false; clearTimeout(timer); controls(); } else { playing = true; go(now === SCENES.length - 1 ? 0 : now === 0 ? 1 : now); } });
  const bPrev = button("ก่อนหน้า", () => manual(Math.max(0, now - 1))), bNext = button("ถัดไป", () => manual(Math.min(SCENES.length - 1, now + 1))), bSlow = button("ช้าลง", () => { slow = !slow; controls(); }, false);
  const tabBtn = SCENES.map((s, i) => button(s.tab, () => manual(i), false));
  top.append(bPlay, bPrev, bNext, bSlow); tabs.append(...tabBtn);
  function controls() {
    bPlay.textContent = playing ? "⏸ หยุด" : "▶ เล่น"; paint(bSlow, slow); tabBtn.forEach((b, i) => paint(b, i === now));
    [[bPrev, now === 0], [bNext, now === SCENES.length - 1]].forEach(([b, off]) => { b.setAttribute("aria-disabled", String(off)); b.style.opacity = off ? "0.45" : "1"; });
  }

  root.replaceChildren(top, tabs, stage, caption, cards, el("div", "padding:8px 14px; background:#1e293b; color:#fff; font-weight:700; font-size:0.9rem;", "ข้อมูลในข้อความนี้ (แถวสีเหลืองคือจุดสำคัญ)"), rows.g);
  go(0);
})();
