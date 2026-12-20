// admin-sync.js: กล่องยืนยันและแจ้งผลของหน้า admin/sync.php ข้อมูลมาจาก data-* ของ #sync-state
(function () {
  const s = document.getElementById("sync-state").dataset, behind = Number(s.behind), ahead = Number(s.ahead);
  const form = (name) => document.querySelector(`form[data-sync="${name}"]`);
  const send = (name, title) => { Notify.busy(title); form(name).submit(); };

  async function pull() {
    const body = document.createElement("div"), line = (label, text, color) => {
      const p = document.createElement("p"), b = document.createElement("strong");
      p.style.cssText = `margin:0 0 10px; text-align:left; font-size:0.95rem; overflow-wrap:anywhere; color:${color || "inherit"};`;
      b.textContent = label + " "; p.append(b, text); body.append(p);
    };
    line("ตอนนี้:", s.local);
    line("ล่าสุดบน GitHub ที่ตรวจพบ:", s.remote);
    if (ahead > 0) line("ระวัง:", `มี ${ahead} คอมมิตในเครื่องนี้ที่ไม่อยู่บน GitHub และจะหายไป`, "#b91c1c");
    line("หมายเหตุ:", "ไฟล์ที่แก้ในเครื่องนี้และยังไม่ได้ push จะถูกเขียนทับ");
    if (await Notify.ask({ title: "ดึงโค้ดล่าสุดจาก GitHub", body, ok: "ดึงโค้ด", danger: ahead > 0 })) send("pull", "กำลังดึงโค้ดจาก GitHub");
  }

  form("check").addEventListener("submit", (e) => { e.preventDefault(); send("check", "กำลังตรวจสอบอัปเดต"); });
  form("build").addEventListener("submit", (e) => { e.preventDefault(); send("build", "กำลังล้างแคช"); });
  form("pull").addEventListener("submit", (e) => { e.preventDefault(); pull(); });
  // กดย้อนกลับมาหน้านี้ กล่อง "กำลังทำงาน" ต้องไม่ค้าง
  window.addEventListener("pageshow", (e) => { if (e.persisted && window.Swal) Swal.close(); });

  (async () => {
    if (!s.message) return;
    if (s.type !== "success") return Notify.tell("ทำไม่สำเร็จ", s.message, "error");
    if (s.action === "build") return Notify.toast(s.message);
    if (s.action === "pull") return Notify.tell("ดึงโค้ดล่าสุดสำเร็จ", s.message.split("\n").slice(1).join("\n"));
    if (!behind) return Notify.toast("ตรงกับ GitHub ล่าสุดแล้ว");
    if (await Notify.ask({ title: `มีอัปเดต ${behind} คอมมิต`, text: "ต้องการดึงมาใช้กับเว็บนี้เลยหรือไม่", icon: "info", danger: false, ok: "ดูรายละเอียดและดึงโค้ด", cancel: "ไว้ก่อน" })) pull();
  })();
})();
