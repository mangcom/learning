// script.js
document.addEventListener("DOMContentLoaded", () => {
  const mobileMenuBtn = document.getElementById("mobile-menu-btn");
  const navMenuList = document.getElementById("nav-menu-list");

  if (mobileMenuBtn && navMenuList) {
    mobileMenuBtn.addEventListener("click", () => {
      mobileMenuBtn.classList.toggle("active");
      navMenuList.classList.toggle("active");
    });
  }
});

// ปุ่มคัดลอกบนกล่องโค้ด แจ้งผลด้วย Notify (assets/js/notify.js)
async function copyCode(button) {
  const text = button.closest(".code-window").querySelector("pre").innerText;
  let ok = true;
  try {
    await navigator.clipboard.writeText(text);
  } catch {
    // หน้าเว็บที่เปิดผ่าน http:// ไม่มี navigator.clipboard จึงคัดลอกด้วยวิธีเดิมของเบราว์เซอร์
    const area = document.createElement("textarea");
    area.value = text;
    area.style.cssText = "position:fixed; top:0; opacity:0;";
    document.body.append(area);
    area.select();
    ok = document.execCommand("copy");
    area.remove();
  }
  if (window.Notify) Notify.toast(ok ? "คัดลอกแล้ว" : "คัดลอกไม่สำเร็จ ลองลากเลือกข้อความแล้วกด Ctrl+C", ok ? "success" : "error");
}
