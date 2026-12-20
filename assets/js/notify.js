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

  /* ---------- ผลการรันโค้ด: แสดงในกล่องกลางจอ พร้อมกับผลใต้กล่องโค้ด ---------- */
  const OFF = "run-dialog-off";
  const saved = () => { try { return localStorage.getItem(OFF) === "1"; } catch { return false; } };
  const save = (off) => { try { if (off) localStorage.setItem(OFF, "1"); else localStorage.removeItem(OFF); } catch { /* เบราว์เซอร์ไม่ให้จำค่า */ } };

  // ย้ายผลตัวจริงเข้ากล่องเพื่อให้ยังคลิกและพิมพ์ได้ ระหว่างนั้นใต้กล่องโค้ดเป็นสำเนา ปิดแล้วย้ายกลับที่เดิม
  function openResult(win, parts) {
    const body = document.createElement("div"), label = win.querySelector(".code-lang");
    body.style.cssText = "text-align:left; font-size:1rem; max-height:68vh; overflow:auto; border:1px solid #cbd5e1; border-radius:8px;";
    const copies = parts.map((part) => {
      const copy = part.cloneNode(true);
      copy.inert = true;
      // id และ name ซ้ำทำให้ label และ radio ของตัวจริงทำงานผิด
      [copy, ...copy.querySelectorAll("[id], [name]")].forEach((e) => { e.removeAttribute("id"); e.removeAttribute("name"); });
      part.replaceWith(copy);
      body.append(part);
      return copy;
    });
    let back = false;
    const restore = () => { if (back) return; back = true; watch.disconnect(); copies.forEach((copy, i) => copy.replaceWith(parts[i])); };
    const foot = document.createElement("label"), box = document.createElement("input");
    box.type = "checkbox"; box.checked = saved(); box.style.marginRight = "8px";
    box.onchange = () => save(box.checked);
    foot.style.cursor = "pointer";
    foot.append(box, "ครั้งต่อไปแสดงเฉพาะใต้กล่องโค้ด (เปิดกล่องนี้ได้จากปุ่ม ⤢ ขยายผล)");
    const head = () => {
      const t = Swal.getTitle(), bad = !!body.querySelector(".err, .type-err");
      if (!t) return;
      const text = (bad ? "✖ มีข้อผิดพลาด: " : "▶ ผลการรัน: ") + (label ? label.textContent.trim() : "");
      if (t.textContent !== text) t.textContent = text;
      t.style.cssText = `font-size:1.15rem; padding:16px 48px 0 20px; text-align:left; color:${bad ? "#b91c1c" : "#166534"};`;
    };
    const watch = new MutationObserver(head);
    watch.observe(body, { childList: true, subtree: true });
    Swal.fire({
      ...base, title: "ผลการรัน", html: body, footer: foot, width: "min(960px, 96vw)", padding: "0 0 12px", showCloseButton: true, confirmButtonText: "ปิด",
      stopKeydownPropagation: false, // ให้ปุ่มลูกศรและ Enter ไปถึง Terminal และช่องกรอกในผลการรัน
      didOpen: () => { Swal.getHtmlContainer().style.cssText = "display:block; margin:0; padding:12px 16px 0; overflow:visible;"; head(); },
      didDestroy: restore
    });
  }

  // เรียกหลังรันเสร็จ: เพิ่มปุ่มขยายผลครั้งแรก แล้วเปิดกล่องถ้าผู้เรียนไม่ได้ปิดไว้
  function result(win, parts) {
    if (!has()) return;
    // ส่งไปทุกส่วนรวมถึงส่วนที่ยังซ่อนอยู่ เช่น ช่องส่งคำขอที่ขึ้นมาเมื่อเซิร์ฟเวอร์เปิดเสร็จ
    const all = parts.filter(Boolean), shown = () => all.some((p) => !p.hidden && p.isConnected);
    let big = win.querySelector(".run-expand");
    if (!big) {
      big = document.createElement("button");
      big.type = "button"; big.className = "run-expand"; big.textContent = "⤢ ขยายผล";
      big.style.cssText = "background:transparent; color:#cbd5e1; border:1px solid #525252; border-radius:6px; padding:4px 10px; font-size:0.75rem; cursor:pointer; font-family:inherit;";
      const copy = win.querySelector(".copy-icon-btn");
      if (copy) copy.before(big); else win.querySelector(".code-header").append(big);
    }
    big.onclick = () => { if (shown()) openResult(win, all); else toast("ยังไม่มีผล กดรันก่อน", "info"); };
    if (!saved() && shown() && !document.querySelector(".swal2-popup:not(.swal2-toast)")) openResult(win, all);
  }

  return { ask, toast, tell, busy, reset, score, result };
})();
