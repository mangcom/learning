/* หน่วยที่ 3: แบบฝึก 3 ชุด — คำนวณสิทธิ์, ใครเข้าถึงได้, ควรให้ sudo หรือไม่ */
(function () {
  "use strict";
  const { el, frame, bar, button, say, quizBox } = window.PracticeKit;

  const calc = document.getElementById("chmod-practice");
  if (calc) {
    const WHO = ["เจ้าของ (u)", "กลุ่ม (g)", "คนอื่น (o)"], BIT = [["r", 4], ["w", 2], ["x", 1]];
    const GOAL = [
      ["ไฟล์เอกสาร: เจ้าของอ่านและแก้ได้ กลุ่มอ่านได้ คนอื่นไม่ได้อะไรเลย", "-", 0, [6, 4, 0]],
      ["โฟลเดอร์ฝ่ายขาย: เจ้าของและกลุ่มใช้ได้เต็มที่ คนอื่นเข้าไม่ได้ ไฟล์ใหม่เป็นของกลุ่มเดียวกับโฟลเดอร์", "d", 2, [7, 7, 0]],
      ["โฟลเดอร์สาธารณะ: ทุกคนวางไฟล์ได้ แต่ลบไฟล์ของคนอื่นไม่ได้", "d", 1, [7, 7, 7]]
    ];
    let goal = 0, mode = [0, 0, 0], special = 0;
    const text = (type) => {
      const s = mode.map((m) => BIT.map(([c, v]) => (m & v ? c : "-")));
      if (special & 2) s[1][2] = mode[1] & 1 ? "s" : "S";
      if (special & 1) s[2][2] = mode[2] & 1 ? "t" : "T";
      return type + s.map((x) => x.join("")).join("");
    };
    const draw = () => {
      const [ask, type, sp, want] = GOAL[goal];
      const top = bar("โจทย์"); GOAL.forEach((_, i) => top.append(button(String(i + 1), () => { goal = i; mode = [0, 0, 0]; special = 0; draw(); }, i === goal)));
      const body = el("div", "padding:12px;"); body.append(el("div", "font-weight:700; margin-bottom:8px; line-height:1.6;", ask));
      const row = (label, items) => { const d = el("div", "display:flex; flex-wrap:wrap; gap:8px; align-items:center; margin:6px 0;"); d.append(el("span", "min-width:7.5em; font-size:0.9rem;", label), ...items); return d; };
      WHO.forEach((w, i) => body.append(row(w, [...BIT.map(([c, v]) => { const b = button(c, () => { mode[i] ^= v; draw(); }, !!(mode[i] & v)); b.style.fontFamily = "monospace"; b.setAttribute("aria-label", `${w} ${c}`); return b; }), el("strong", "", "= " + mode[i])])));
      body.append(row("บิตพิเศษ", [["SGID (2)", 2], ["Sticky (1)", 1]].map(([n, v]) => button(n, () => { special ^= v; draw(); }, !!(special & v)))));
      const num = (special || "") + mode.join("");
      body.append(el("pre", "margin:10px 0 0; padding:10px 12px; background:#0f172a; color:#e2e8f0; border-radius:6px; font-size:0.9rem; overflow-x:auto;", `$ chmod ${num} ${type === "d" ? "โฟลเดอร์" : "ไฟล์"}\n${text(type)}`));
      const same = mode.every((m, i) => m === want[i]), ok = same && special === sp;
      const msg = ok ? ["ok", `✓ ถูกต้อง ${num}` + (goal < 2 ? " ไปโจทย์ข้อต่อไปได้" : " ครบทุกข้อ")]
        : same ? ["bad", "สิทธิ์ rwx ถูกแล้ว ตรวจบิตพิเศษอีกครั้ง"]
        : type === "d" && mode.some((m) => m && !(m & 1)) ? ["bad", "โฟลเดอร์ที่ไม่มี x จะเข้าไม่ได้ แม้มี r หรือ w"]
        : ["info", "กดเปิดและปิดสิทธิ์ แล้วดูว่าตัวเลขเปลี่ยนอย่างไร"];
      calc.replaceChildren(top, body, say(msg[1], msg[0]));
    };
    frame(calc); draw();
  }

  const access = document.getElementById("access-practice");
  if (access) quizBox(access, ["ได้", "ไม่ได้"], [
    ["$-rw-r----- somchai sales plan.txt\n\nmalee อยู่กลุ่ม sales แก้ไฟล์นี้ได้หรือไม่", 1, "malee ตรงกับช่องกลุ่ม ซึ่งมีเพียง r จึงอ่านได้แต่แก้ไม่ได้"],
    ["$-r--rw---- somchai sales plan.txt\n\nsomchai อยู่กลุ่ม sales ด้วย เขียนต่อท้ายไฟล์นี้ได้หรือไม่", 1, "ระบบตรวจช่องเจ้าของก่อนแล้วหยุด ไม่นำสิทธิ์ของกลุ่มมารวม แต่เจ้าของใช้ chmod เพิ่มสิทธิ์ให้ตนเองได้"],
    ["$drwxr-x--- root sales /srv/data/share/sales\n-rw-rw-rw- root sales /srv/data/share/sales/plan.txt\n\nanan อยู่กลุ่ม account อ่าน plan.txt ได้หรือไม่", 1, "anan ผ่านโฟลเดอร์ sales ไม่ได้ สิทธิ์ของไฟล์ข้างในจึงไม่มีผล"],
    ["$drwxrwx--- root sales sales/\n-r--r--r-- root root  sales/plan.txt\n\nmalee อยู่กลุ่ม sales ลบ plan.txt ได้หรือไม่", 0, "การลบคือการแก้รายชื่อในโฟลเดอร์ จึงใช้สิทธิ์ w และ x ของโฟลเดอร์ ไม่ใช่สิทธิ์ของไฟล์"],
    ["$drwxrwxrwt root    root    public/\n-rw-rw-rw- somchai somchai public/memo.txt\n\nmalee ลบ memo.txt ได้หรือไม่", 1, "t คือ Sticky bit ในโฟลเดอร์นี้ลบได้เฉพาะเจ้าของไฟล์ เจ้าของโฟลเดอร์ และ root"]
  ]);

  const rule = document.getElementById("sudo-practice");
  if (rule) quizBox(rule, ["ให้ได้", "ไม่ควรให้"], [
    ["$%it ALL=(root) /usr/bin/systemctl restart ssh.service\n\nฝ่าย IT ต้องเริ่มบริการ SSH ใหม่เมื่อค้าง", 0, "ระบุคำสั่งและอาร์กิวเมนต์ครบ ทำได้เพียงเรื่องเดียว"],
    ["$%it ALL=(root) /usr/bin/less /var/log/syslog\n\nฝ่าย IT ขออ่าน Log ของระบบ", 1, "พิมพ์ !sh ใน less แล้วได้ Shell ของ root ให้เพิ่มเข้ากลุ่ม adm ซึ่งอ่าน Log ได้โดยไม่ต้องใช้ sudo"],
    ["$krit ALL=(root) /usr/bin/passwd\n\nkrit ช่วยตั้งรหัสผ่านใหม่ให้พนักงาน", 1, "ไม่ได้จำกัดชื่อบัญชี krit จึงสั่ง sudo passwd root เพื่อยึดเครื่องได้"],
    ["$%sales ALL=(ALL) ALL\n\nฝ่ายขายต้องติดตั้งโปรแกรมหนึ่งตัวในวันนี้", 1, "เท่ากับให้เป็น root ทั้งฝ่ายตลอดไป ให้ผู้ดูแลติดตั้งให้แทน"],
    ["$krit ALL=(root) /usr/bin/nano /etc/motd\n\nkrit แก้ข้อความต้อนรับ", 1, "nano เปิดไฟล์อื่นและเรียกคำสั่งได้จากข้างใน ให้กลุ่มเขียนไฟล์นั้นโดยตรงแทน"]
  ]);
})();
