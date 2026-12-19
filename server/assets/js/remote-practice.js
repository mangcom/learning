/* หน่วยที่ 5: แบบฝึก 3 ชุด — กุญแจใดอยู่ที่ใด, ลำดับกฎ UFW, อาการที่เข้าไม่ได้ */
(function () {
  "use strict";
  const { el, frame, bar, button, say, quizBox } = window.PracticeKit;

  const key = document.getElementById("key-practice");
  if (key) quizBox(key, ["ทำได้", "ห้ามทำ"], [
    ["ส่งไฟล์ id_ed25519.pub ให้ผู้ดูแลทางอีเมล เพื่อขอเข้าเครื่อง", 0, "ไฟล์ .pub คือแม่กุญแจ เปิดเผยได้ ผู้ที่ได้ไปใช้เข้าเครื่องเราไม่ได้"],
    ["ส่งไฟล์ id_ed25519 ให้เพื่อนร่วมทีม เพื่อใช้กุญแจเดียวกัน", 1, "เป็นกุญแจส่วนตัว ให้แต่ละคนสร้างของตนเอง แล้วเพิ่ม .pub ของแต่ละคนในเครื่องแม่ข่าย"],
    ["วางกุญแจส่วนตัวไว้ใน ~/.ssh/authorized_keys ของเครื่องแม่ข่าย", 1, "ไฟล์นี้เก็บเฉพาะกุญแจสาธารณะ บรรทัดขึ้นต้นด้วย ssh-ed25519"],
    ["โน้ตบุ๊กหาย ลบบรรทัดของเครื่องนั้นออกจาก authorized_keys ทันที", 0, "กุญแจนั้นใช้เข้าไม่ได้อีก โดยเครื่องอื่นไม่ได้รับผลกระทบ"]
  ]);

  const fw = document.getElementById("ufw-practice");
  if (fw) {
    const RULES = { ssh: ["ALLOW", "22/tcp", "Anywhere"], denyssh: ["DENY", "22/tcp", "Anywhere"], web: ["ALLOW", "8080/tcp", "172.16.3.0/24"], ck: ["ALLOW", "9090/tcp", "Anywhere"] };
    const LABEL = { ssh: "allow OpenSSH", denyssh: "insert 1 deny 22/tcp", web: "allow from 172.16.3.0/24 … 8080", ck: "allow 9090/tcp" };
    const TESTS = [["SSH จาก Windows 172.16.3.2", "22/tcp", "172.16.3.", true], ["หน้าสถานะ จาก Windows 172.16.3.2", "8080/tcp", "172.16.3.", true], ["หน้าสถานะ จากวง LAB 192.168.10.50", "8080/tcp", "192.168.10.", false], ["Cockpit จากที่ใดก็ได้", "9090/tcp", "x", false]];
    let on = [];
    const hit = (port, from) => { const r = on.map((k) => RULES[k]).find(([, p, f]) => p === port && (f === "Anywhere" || f.startsWith(from))); return !!r && r[0] === "ALLOW"; };
    const draw = () => {
      const top = bar("โจทย์: เปิดให้ครบตามช่อง “ต้องการ”");
      const body = el("div", "padding:12px;"), row = el("div", "display:flex; flex-wrap:wrap; gap:8px;");
      Object.keys(LABEL).forEach((k) => row.append(button("ufw " + LABEL[k], () => { on = on.includes(k) ? on.filter((x) => x !== k) : k === "denyssh" ? [k, ...on] : [...on, k]; draw(); }, on.includes(k))));
      const list = on.length ? on.map((k, i) => `[${i + 1}] ${RULES[k][1].padEnd(10)} ${RULES[k][0].padEnd(6)} ${RULES[k][2]}`).join("\n") : "(ยังไม่มีกฎ)";
      body.append(row, el("pre", "margin:12px 0; padding:10px 12px; background:#0f172a; color:#e2e8f0; border-radius:6px; font-size:0.85rem; white-space:pre-wrap;", `Default: deny (incoming)\n${list}`));
      let good = 0;
      TESTS.forEach(([name, port, from, want]) => { const got = hit(port, from); if (got === want) good++; body.append(el("div", `padding:4px 0; font-size:0.92rem; color:${got === want ? "#166534" : "#b91c1c"};`, `${got === want ? "✓" : "✗"} ${name}: ${got ? "ผ่าน" : "ถูกกัน"} (ต้องการ: ${want ? "ผ่าน" : "ถูกกัน"})`)); });
      const lock = !hit("22/tcp", "172.16.3.");
      fw.replaceChildren(top, body, good === TESTS.length ? say("✓ ถูกต้อง เปิดเฉพาะที่ใช้ ส่วนที่เหลือถูกกันด้วยค่าตั้งต้น", "ok")
        : on.includes("ssh") && on.includes("denyssh") ? say("กฎข้อบนสุดที่ตรงถูกใช้ก่อน กฎ allow ข้างล่างจึงไม่มีผล", "bad")
        : lock ? say("ถ้าสั่ง ufw enable ตอนนี้ จะเข้าเครื่องทาง SSH ไม่ได้อีก", "bad") : say("กดเพิ่มหรือเอากฎออก แล้วดูผลทั้งสี่บรรทัด", "info"));
    };
    frame(fw); draw();
  }

  const sym = document.getElementById("symptom-practice");
  if (sym) quizBox(sym, ["Firewall ทิ้งแพ็กเก็ต", "ไม่มีโปรแกรมรอรับ หรือถูกแบน", "ยืนยันตัวตนไม่ผ่าน", "กุญแจเครื่องเปลี่ยน"], [
    ["$ssh: connect to host 172.16.3.10 port 22: Connection timed out", 0, "ไม่มีคำตอบใดเลย UFW แบบ deny จะเงียบ อาจเป็นเพราะ IP ผิดหรือเครื่องปิดอยู่ด้วย ให้ ping ก่อน"],
    ["$ssh: connect to host 172.16.3.10 port 22: Connection refused", 1, "เครื่องตอบปฏิเสธทันที บริการ ssh ไม่ทำงาน หรือ Fail2ban แบน IP ของเราอยู่"],
    ["$sysadmin@172.16.3.10: Permission denied (publickey).", 2, "ถึงโปรแกรม SSH แล้ว จึงไม่ใช่เรื่อง Firewall ตรวจกุญแจ สิทธิ์ของ ~/.ssh และรายชื่อที่อนุญาต"],
    ["$WARNING: REMOTE HOST IDENTIFICATION HAS CHANGED!", 3, "เกิดเมื่อติดตั้งเครื่องใหม่หรือ IP ไปอยู่กับเครื่องอื่น ถ้าไม่รู้สาเหตุอย่าเพิ่งเข้า เพราะอาจมีผู้ดักกลาง"]
  ]);
})();
