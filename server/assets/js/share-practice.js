/* หน่วยที่ 10: แบบฝึก 3 ชุด — สิทธิ์ซ้อนสองชั้น, SMB หรือ NFS, อ่านข้อความผิดพลาด */
(function () {
  "use strict";
  const { el, frame, bar, button, say, quizBox } = window.PracticeKit;

  const layer = document.getElementById("layer-practice");
  if (layer) {
    const SH = [["แชร์: เข้าไม่ได้", 0], ["แชร์: อ่าน", 1], ["แชร์: อ่านและเขียน", 2]];
    const FS = [["ไฟล์: เข้าไม่ได้", 0], ["ไฟล์: อ่าน", 1], ["ไฟล์: อ่านและเขียน", 2]];
    const OUT = ["เข้าไม่ได้", "อ่านได้อย่างเดียว", "อ่านและเขียนได้"];
    let s = 2, f = 1;
    const draw = () => {
      const body = el("div", "padding:12px;"), a = el("div", "display:flex; flex-wrap:wrap; gap:8px;"), b = el("div", "display:flex; flex-wrap:wrap; gap:8px; margin-top:10px;");
      SH.forEach(([n, v]) => a.append(button(n, () => { s = v; draw(); }, s === v)));
      FS.forEach(([n, v]) => b.append(button(n, () => { f = v; draw(); }, f === v)));
      body.append(el("div", "font-weight:600; margin-bottom:6px;", "1. สิทธิ์ใน smb.conf"), a, el("div", "font-weight:600; margin-top:12px;", "2. สิทธิ์ของโฟลเดอร์ใน Linux"), b);
      const r = Math.min(s, f);
      const why = s === f ? "สองชั้นตรงกัน" : s < f ? "ชั้นแชร์เข้มกว่า จึงเป็นตัวตัดสิน" : "ชั้นไฟล์เข้มกว่า จึงเป็นตัวตัดสิน แก้ smb.conf อย่างเดียวไม่ช่วย";
      layer.replaceChildren(bar("ผู้ใช้ได้สิทธิ์อะไร"), body, say("ผลที่ได้: " + OUT[r] + " — " + why, r ? "ok" : "bad"));
    };
    frame(layer); draw();
  }

  const pick = document.getElementById("pick-practice");
  if (pick) quizBox(pick, ["SMB (Samba)", "NFS"], [
    ["ฝ่ายขายใช้ Windows ต้องการไดรฟ์ S: และเข้าด้วยชื่อของแต่ละคน", 0, "Windows ใช้ SMB ได้ทันที และตรวจรหัสผ่านรายคน"],
    ["web01 และ web02 (Ubuntu) อยู่ในวงแม่ข่าย ต้องใช้โฟลเดอร์รูปภาพชุดเดียวกัน", 1, "Linux กับ Linux ในวงที่ควบคุมได้ NFS ตั้งง่ายและเก็บเจ้าของไฟล์แบบ Linux"],
    ["อาจารย์นำโน้ตบุ๊กส่วนตัวมาใช้ ซึ่งผู้ใช้เป็นผู้ดูแลเครื่องเอง", 0, "NFS แบบ sec=sys เชื่อเลข UID ที่เครื่องลูกส่งมา ผู้ดูแลเครื่องลูกจึงปลอมเป็นใครก็ได้"]
  ]);

  const err = document.getElementById("err-practice");
  if (err) quizBox(err, ["รหัสผ่าน", "สิทธิ์ (แชร์หรือไฟล์)", "ชื่อแชร์หรือ path", "Firewall"], [
    ["$NT_STATUS_LOGON_FAILURE", 0, "ยืนยันตัวตนไม่ผ่าน หรือยังไม่ได้ทำ smbpasswd -a ให้บัญชีนี้"],
    ["$tree connect failed: NT_STATUS_ACCESS_DENIED", 1, "รหัสถูกแล้ว แต่ไม่อยู่ใน valid users ของแชร์นี้"],
    ["$tree connect failed: NT_STATUS_BAD_NETWORK_NAME", 2, "ไม่มีแชร์ชื่อนี้ หรือ path ใน smb.conf ไม่มีอยู่จริง"],
    ["$do_connect: Connection to server01.vecskill.ovec failed (Error NT_STATUS_IO_TIMEOUT)", 3, "ไม่มีคำตอบจากพอร์ต 445 เลย ตรวจ UFW"],
    ["$NT_STATUS_ACCESS_DENIED listing \\*", 1, "ต่อแชร์ได้แล้วแต่เปิดโฟลเดอร์ไม่ได้ ติดที่สิทธิ์ของ Linux ตรวจ ls -ld และ getfacl"]
  ]);
})();
