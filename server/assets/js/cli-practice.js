/* หน่วยที่ 2: แบบฝึก 3 ชุด — เส้นทางไฟล์, ต่อ Pipe, ทิศทางของ stdout/stderr */
(function () {
  "use strict";
  const { el, frame, bar, button, say, quizBox } = window.PracticeKit;

  const path = document.getElementById("path-practice");
  if (path) quizBox(path, [], [
    ["$อยู่ที่ /home/sysadmin/unit2-lab\n$ cd docs", 0, "ไม่ขึ้นต้นด้วย / จึงนับจากที่อยู่ปัจจุบัน", ["/home/sysadmin/unit2-lab/docs", "/docs", "/home/sysadmin/docs"]],
    ["$อยู่ที่ /home/sysadmin/unit2-lab/docs\n$ cd ../logs", 2, ".. ขึ้นไปที่ unit2-lab หนึ่งชั้น แล้วเข้า logs", ["/home/sysadmin/logs", "/logs", "/home/sysadmin/unit2-lab/logs"]],
    ["$อยู่ที่ /home/sysadmin/unit2-lab\n$ cd /var/log", 1, "ขึ้นต้นด้วย / คือเส้นทางเต็ม อยู่ที่ใดก็ได้ผลเดียวกัน", ["/home/sysadmin/unit2-lab/var/log", "/var/log", "/home/sysadmin/var/log"]],
    ["$อยู่ที่ /var/log\n$ cd", 0, "cd ที่ไม่ระบุปลายทางพากลับบ้านของผู้ใช้ เหมือน cd ~", ["/home/sysadmin", "/", "/var/log"]],
    ["$อยู่ที่ /etc และเพิ่งมาจาก /var/log\n$ cd -", 1, "cd - สลับกลับไปที่อยู่ก่อนหน้า", ["/", "/var/log", "/home/sysadmin"]]
  ]);

  const stream = document.getElementById("stream-practice");
  if (stream) quizBox(stream, ["หน้าจอ", "ไฟล์ out.txt", "ทั้งหน้าจอและไฟล์"], [
    ["$ls docs /nofile > out.txt\n\nข้อความ cannot access '/nofile' ไปที่ใด", 0, "> เปลี่ยนเฉพาะ stdout ข้อผิดพลาดออกทาง stderr จึงยังขึ้นหน้าจอ"],
    ["$ls docs /nofile > out.txt 2>&1\n\nข้อความ cannot access '/nofile' ไปที่ใด", 1, "2>&1 ส่ง stderr ไปที่เดียวกับ stdout ซึ่งขณะนั้นคือ out.txt"],
    ["$ls docs /nofile 2> out.txt\n\nรายชื่อไฟล์ใน docs ไปที่ใด", 0, "2> เปลี่ยนเฉพาะ stderr ผลปกติยังออกหน้าจอ"],
    ["$ls docs | tee out.txt\n\nรายชื่อไฟล์ใน docs ไปที่ใด", 2, "tee เขียนลงไฟล์และส่งต่อออก stdout พร้อมกัน"]
  ]);

  const lab = document.getElementById("pipe-lab");
  if (lab) {
    const LOG = [["101", "/", 200], ["104", "/old.pdf", 404], ["101", "/news", 200], ["109", "/promo", 404], ["104", "/old.pdf", 404], ["101", "/", 200], ["109", "/old.pdf", 404], ["104", "/promo", 404], ["101", "/icon", 404], ["109", "/old.pdf", 404]]
      .map(([ip, p, c], i) => `192.168.10.${ip} - - [25/May/2026:09:00:${String(i * 5 + 3).padStart(2, "0")} +0700] "GET ${p} HTTP/1.1" ${c} 162`);
    const num = (s) => parseFloat(s.trim()) || 0, cmp = (a, b) => (a < b ? -1 : a > b ? 1 : 0), field = (n) => (a) => a.map((l) => l.trim().split(/\s+/)[n - 1] || "");
    const STAGE = {
      "grep ' 404 '": (a) => a.filter((l) => l.includes(" 404 ")),
      "awk '{print $1}'": field(1),
      "awk '{print $7}'": field(7),
      "sort": (a) => [...a].sort(cmp),
      "uniq -c": (a) => { const o = []; a.forEach((l) => { const z = o[o.length - 1]; if (z && z[1] === l) z[0]++; else o.push([1, l]); }); return o.map(([n, l]) => String(n).padStart(7) + " " + l); },
      "sort -rn": (a) => [...a].sort((x, y) => num(y) - num(x) || cmp(y, x)),
      "head -1": (a) => a.slice(0, 1),
      "wc -l": (a) => [String(a.length)]
    };
    const GOAL = [
      ["มีคำขอที่ได้ 404 กี่ครั้ง", ["grep ' 404 '", "wc -l"]],
      ["เรียงหน้าที่ได้ 404 จากมากไปน้อย พร้อมจำนวน", ["grep ' 404 '", "awk '{print $7}'", "sort", "uniq -c", "sort -rn"]],
      ["IP ใดส่งคำขอมากที่สุด แสดงบรรทัดเดียว", ["awk '{print $1}'", "sort", "uniq -c", "sort -rn", "head -1"]]
    ];
    const run = (p) => p.reduce((a, s) => STAGE[s](a), LOG);
    let goal = 0, pipe = [];
    const draw = () => {
      const top = bar("โจทย์"); GOAL.forEach((_, i) => top.append(button(String(i + 1), () => { goal = i; pipe = []; draw(); }, i === goal)));
      const ask = el("div", "padding:12px 12px 4px; font-weight:700;", GOAL[goal][0]), tools = el("div", "display:flex; flex-wrap:wrap; gap:8px; padding:8px 12px;");
      Object.keys(STAGE).forEach((s) => { const b = button("| " + s, () => { pipe.push(s); draw(); }); b.style.fontFamily = "monospace"; b.disabled = pipe.length >= 8; tools.append(b); });
      const undo = button("⌫ ถอยหนึ่งขั้น", () => { pipe.pop(); draw(); }), clear = button("↺ เริ่มใหม่", () => { pipe = []; draw(); });
      undo.disabled = clear.disabled = !pipe.length; tools.append(undo, clear);
      const out = run(pipe), view = el("pre", "margin:4px 12px 12px; padding:10px 12px; background:#0f172a; color:#e2e8f0; border-radius:6px; font-size:0.8rem; overflow-x:auto; min-height:210px;", "$ " + ["cat access.log", ...pipe].join(" | ") + "\n" + out.join("\n"));
      const done = out.join("\n") === run(GOAL[goal][1]).join("\n");
      const raw = pipe.includes("uniq -c") && !pipe.slice(0, pipe.indexOf("uniq -c")).some((s) => s.startsWith("sort"));
      const msg = done ? ["ok", "✓ ได้คำตอบแล้ว" + (goal < 2 ? " เลือกโจทย์ข้อต่อไปได้" : " ครบทุกข้อ")] : raw ? ["bad", "ค่าเดียวกันยังขึ้นหลายบรรทัด เพราะ uniq นับเฉพาะบรรทัดที่อยู่ติดกัน ต้องมี sort ก่อน"] : ["info", pipe.length ? `ขั้นนี้เหลือ ${out.length} บรรทัด กดต่อ หรือถอยแล้วลองทางอื่น` : "กดคำสั่งเพื่อต่อท่อทีละขั้น แล้วดูว่าข้อมูลเปลี่ยนอย่างไร"];
      lab.replaceChildren(top, ask, tools, view, say(msg[1], msg[0]));
    };
    frame(lab); draw();
  }
})();
