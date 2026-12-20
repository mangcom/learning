// notify.js: กล่องแจ้งเตือนของทั้งเว็บ ใช้ SweetAlert2 (assets/vendor/sweetalert2)
// ถ้าโหลดไลบรารีไม่ได้ จะใช้ confirm และ alert ของเบราว์เซอร์แทน ปุ่มต่าง ๆ จึงยังทำงาน
window.Notify = (function () {
  const has = () => typeof Swal !== "undefined";
  const base = { heightAuto: false, confirmButtonColor: "#2563eb", cancelButtonColor: "#475569", confirmButtonText: "ตกลง", cancelButtonText: "ยกเลิก" };

  // ถามยืนยัน คืนค่า true เมื่อกดยืนยัน ปุ่มที่เลือกไว้ก่อนคือปุ่มยกเลิก
  async function ask({ title, text, body, ok = "ยืนยัน", cancel = "ยกเลิก", danger = true, icon = "warning" }) {
    if (!has()) return window.confirm([title, text || (body && body.innerText)].filter(Boolean).join("\n"));
    const r = await Swal.fire({ ...base, icon, title, text, html: body, showCancelButton: true, focusCancel: danger, reverseButtons: true, confirmButtonText: ok, cancelButtonText: cancel, confirmButtonColor: danger ? "#dc2626" : "#2563eb" });
    return r.isConfirmed;
  }

  // แจ้งสั้น ๆ มุมจอ ไม่ต้องกดปิด
  function toast(title, icon = "success") {
    if (!has()) return;
    Swal.fire({ toast: true, position: "bottom-end", icon, title, showConfirmButton: false, timer: icon === "success" ? 1800 : 5000, timerProgressBar: icon !== "success" });
  }

  // แจ้งผลที่ต้องอ่าน
  function tell(title, text, icon = "success") {
    if (!has()) return window.alert(title + "\n" + (text || ""));
    return Swal.fire({ ...base, icon, title, text, didOpen: () => { Swal.getHtmlContainer().style.whiteSpace = "pre-line"; } });
  }

  function busy(title) {
    if (!has()) return;
    Swal.fire({ title, text: "กรุณารอสักครู่ อย่าปิดหน้านี้", heightAuto: false, allowOutsideClick: false, allowEscapeKey: false, showConfirmButton: false, didOpen: () => Swal.showLoading() });
  }

  // ปุ่มคืนค่าเดิม: ถามเฉพาะเมื่อมีสิ่งที่จะหายไป
  async function reset(changed, act) {
    if (!changed || await ask({ title: "คืนค่าเดิมหรือไม่", text: "สิ่งที่พิมพ์แก้ไว้ในกล่องนี้จะหายไป", ok: "คืนค่าเดิม" })) act();
  }

  // คะแนนเมื่อทำแบบฝึกครบทุกข้อ
  async function score(got, total, again) {
    if (!has()) return again();
    const p = got / total, r = await Swal.fire({
      ...base, icon: p >= 0.8 ? "success" : p >= 0.5 ? "info" : "warning",
      title: `ได้ ${got} จาก ${total} ข้อ`,
      text: p === 1 ? "ตอบถูกทุกข้อ" : p >= 0.8 ? "เข้าใจเกือบครบแล้ว ลองดูเหตุผลของข้อที่พลาดอีกครั้ง" : p >= 0.5 ? "ทบทวนเรื่องที่ตอบผิด แล้วลองทำใหม่อีกรอบ" : "แนะนำให้กลับไปอ่านเนื้อหาก่อนหน้าแบบฝึก แล้วลองทำใหม่",
      showCancelButton: true, reverseButtons: true, confirmButtonText: "↺ ทำใหม่", cancelButtonText: "ปิด"
    });
    if (r.isConfirmed) again();
  }

  return { ask, toast, tell, busy, reset, score };
})();
