/* หน่วยที่ 13: แบบฝึก 3 ชุด — Exit code, ตารางเวลา, อ่านอาการ */
(function () {
  "use strict";
  const { el, frame, bar, button, say, quizBox } = window.PracticeKit;

  const exit = document.getElementById("exit-practice");
  if (exit) quizBox(exit, ["สคริปต์จบด้วย 0 (สำเร็จ)", "สคริปต์จบด้วยค่าอื่น (ล้มเหลว)"], [
    ["$#!/bin/bash\nmariadb-dump nodb > nodb.sql     # ไม่มีฐานนี้\necho \"สำรองเสร็จแล้ว\"", 0, "Exit code ของสคริปต์คือของคำสั่งสุดท้าย ซึ่งคือ echo จึงดูเหมือนสำเร็จ"],
    ["$#!/bin/bash\nset -e\nmariadb-dump nodb > nodb.sql     # ไม่มีฐานนี้\necho \"สำรองเสร็จแล้ว\"", 1, "set -e หยุดทันทีเมื่อคำสั่งล้มเหลว"],
    ["$#!/bin/bash\nset -e\nmariadb-dump nodb | gzip > nodb.sql.gz     # ไม่มีฐานนี้\necho \"สำรองเสร็จแล้ว\"", 0, "ใน pipe นับเฉพาะคำสั่งสุดท้ายคือ gzip ซึ่งสำเร็จ ได้ไฟล์ที่ใช้ไม่ได้"],
    ["$#!/bin/bash\nset -euo pipefail\nmariadb-dump nodb | gzip > nodb.sql.gz     # ไม่มีฐานนี้\necho \"สำรองเสร็จแล้ว\"", 1, "pipefail ทำให้ pipe ล้มเหลวเมื่อคำสั่งใดคำสั่งหนึ่งล้มเหลว"]
  ]);

  const cron = document.getElementById("cron-practice");
  if (cron) {
    const JOBS = [
      ["ทุกวัน ตีหนึ่งครึ่ง", "30 1 * * *", "*-*-* 01:30:00"],
      ["ทุก 15 นาที", "*/15 * * * *", "*:0/15"],
      ["วันจันทร์ถึงศุกร์ 8 โมงเช้า", "0 8 * * 1-5", "Mon..Fri 08:00"],
      ["วันที่ 1 ของทุกเดือน เที่ยงคืน", "0 0 1 * *", "*-*-01 00:00:00"]
    ];
    const NAMES = ["นาที", "ชั่วโมง", "วันที่", "เดือน", "วันในสัปดาห์"];
    let j = 0;
    const draw = () => {
      const body = el("div", "padding:12px;"), a = el("div", "display:flex; flex-wrap:wrap; gap:8px;"), g = el("div", "display:grid; grid-template-columns:repeat(5,1fr); gap:6px; margin-top:12px; text-align:center;");
      JOBS.forEach((n, i) => a.append(button(n[0], () => { j = i; draw(); }, j === i)));
      JOBS[j][1].split(" ").forEach((v, i) => {
        const c = el("div", "background:" + (v === "*" ? "#f8fafc" : "#dbeafe") + "; border-radius:6px; padding:8px 2px;");
        c.append(el("div", "font-family:monospace; font-weight:700; font-size:1.05rem;", v), el("div", "font-size:0.75rem; color:#475569;", NAMES[i]));
        g.append(c);
      });
      body.append(a, g, el("div", "margin-top:10px; overflow-wrap:anywhere;", "systemd timer: OnCalendar=" + JOBS[j][2]));
      cron.replaceChildren(bar("อ่านตารางเวลา"), body, say(JOBS[j][0] + " เขียนแบบ cron ว่า " + JOBS[j][1], "ok"));
    };
    frame(cron); draw();
  }

  const sym = document.getElementById("ops-practice");
  if (sym) quizBox(sym, ["ตารางเวลาไม่ทำงาน", "สคริปต์ล้มเหลว", "สิทธิ์ของผู้ดึงไฟล์", "ระบบเฝ้าดูตั้งค่าผิด"], [
    ["$systemctl list-timers server-backup.timer\n0 timers listed.", 0, "Timer ถูกปิด ไม่มีข้อผิดพลาดใดเกิดขึ้นเลย จึงต้องมีกฎที่เตือนเมื่อการสำรองเก่าเกินไป"],
    ["$mariadb-dump: Got error: 1049: \"Unknown database 'shopold'\"\nFAILED line 21", 1, "ชื่อฐานในไฟล์ตั้งค่าผิด ชุดใหม่ไม่ถูกสร้าง แต่ชุดเก่ายังอยู่ครบ"],
    ["$rrsync error: unable to chdir to restricted dir: [Errno 13] Permission denied", 2, "กุญแจ SSH ใช้ได้ แต่ผู้ใช้ bkpull เข้าโฟลเดอร์สำรองไม่ได้"],
    ["$แจ้งเตือน: TargetDown node\nsystemctl is-active prometheus-node-exporter\nactive", 3, "ตัวบริการปกติ แต่ Prometheus ไปเก็บค่าผิดพอร์ต ตรวจ targets ใน prometheus.yml"]
  ]);
})();
