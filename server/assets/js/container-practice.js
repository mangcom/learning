/* หน่วยที่ 12: แบบฝึก 3 ชุด — ข้อมูลหายหรือไม่, หัวข้อ MQTT, อ่านอาการ */
(function () {
  "use strict";
  const { el, frame, bar, button, say, quizBox } = window.PracticeKit;

  const life = document.getElementById("life-practice");
  if (life) quizBox(life, ["ข้อมูลอยู่", "ข้อมูลหาย"], [
    ["แก้ไฟล์ใน container แล้วสั่ง docker restart", 0, "restart ใช้ container เดิม ชั้นที่เขียนได้ยังอยู่"],
    ["แก้ไฟล์ใน container แล้ว docker rm -f จากนั้น docker run ใหม่", 1, "ชั้นที่เขียนได้ถูกลบไปพร้อม container"],
    ["ข้อมูลอยู่ใน Volume แล้วสั่ง docker compose down และ up", 0, "down ลบ container และ network แต่ไม่ลบ Volume"],
    ["ข้อมูลอยู่ใน Volume แล้วสั่ง docker compose down -v", 1, "-v ลบ Volume ด้วย ใช้เมื่อตั้งใจล้างข้อมูลเท่านั้น"]
  ]);

  const topic = document.getElementById("topic-practice");
  if (topic) {
    const FILTERS = ["room/server/temp", "room/+/temp", "room/#", "#"];
    const TOPICS = ["room/server/temp", "room/office/temp", "room/server/door", "room/alert", "factory/line1/temp"];
    const match = (f, t) => {
      const a = f.split("/"), b = t.split("/");
      for (let i = 0; i < a.length; i++) {
        if (a[i] === "#") return true;
        if (i >= b.length || (a[i] !== "+" && a[i] !== b[i])) return false;
      }
      return a.length === b.length;
    };
    let f = 1;
    const draw = () => {
      const body = el("div", "padding:12px;"), a = el("div", "display:flex; flex-wrap:wrap; gap:8px;"), list = el("div", "margin-top:10px;");
      FILTERS.forEach((n, i) => a.append(button(n, () => { f = i; draw(); }, f === i)));
      const got = TOPICS.filter((t) => match(FILTERS[f], t));
      TOPICS.forEach((t) => {
        const ok = got.includes(t);
        list.append(el("div", "padding:6px 8px; margin-bottom:4px; border-radius:6px; overflow-wrap:anywhere; background:" + (ok ? "#dcfce7" : "#f8fafc") + "; color:" + (ok ? "#166534" : "#64748b") + ";", (ok ? "✓ ได้รับ  " : "– ไม่ได้รับ  ") + t));
      });
      body.append(el("div", "font-weight:600; margin-bottom:6px;", "สมัครรับ (subscribe) หัวข้อใด"), a, list);
      const note = ["ตรงตัวเท่านั้น", "+ แทนหนึ่งชั้น", "# แทนทุกชั้นที่เหลือ", "รับทุกอย่างในระบบ ไม่ควรให้สิทธิ์นี้กับบัญชีทั่วไป"][f];
      topic.replaceChildren(bar("ใครได้รับข้อความบ้าง"), body, say("ได้รับ " + got.length + " จาก " + TOPICS.length + " หัวข้อ: " + note, f === 3 ? "bad" : "ok"));
    };
    frame(topic); draw();
  }

  const sym = document.getElementById("iot-practice");
  if (sym) quizBox(sym, ["รหัสผ่าน", "สิทธิ์หัวข้อ (ACL)", "พอร์ตที่เปิด", "ชื่อปลายทางใน container"], [
    ["$Connection error: Connection Refused: not authorised.", 0, "Broker ตอบแล้วแต่ไม่รับบัญชีนี้ ตรวจชื่อและรหัสผ่าน"],
    ["$mosquitto_pub ... PUBACK (RC:0)\nแต่ viewer ไม่ได้รับข้อความใดเลย", 1, "Mosquitto ทิ้งข้อความที่ไม่มีสิทธิ์โดยไม่บอก ลองใหม่ด้วย -V 5 จะเห็น RC:135"],
    ["$client01: หมดเวลา\ndocker compose ps: 127.0.0.1:1883->1883/tcp", 2, "เปิดพอร์ตเฉพาะในเครื่อง เครื่องอื่นจึงเข้าไม่ได้"],
    ["$[mqtt-broker:mosquitto] Connection failed to broker: nodered@mqtt://localhost:1883", 3, "localhost ใน container คือตัว container เอง ต้องใช้ชื่อ service คือ mosquitto"]
  ]);
})();
