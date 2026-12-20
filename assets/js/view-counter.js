// view-counter.js: นับการเข้าดูหน้านี้ แล้วแสดงยอดที่หัวหน้าเว็บ
// เปิดหน้าเดิมซ้ำใน 30 นาทีไม่นับเพิ่ม เบราว์เซอร์จำแค่เวลาที่เปิด ไม่ส่งข้อมูลที่ระบุตัวผู้ชม
(function () {
  const { page, url } = document.currentScript.dataset;
  const store = (kind, key, value) => {
    try { const s = window[kind]; if (value === undefined) return s.getItem(key); s.setItem(key, value); } catch { /* เบราว์เซอร์ไม่ให้จำค่า */ }
    return null;
  };

  async function count() {
    const key = "view:" + page, now = Date.now(), today = new Date().toLocaleDateString("sv");
    const fresh = now - Number(store("sessionStorage", key) || 0) > 30 * 60 * 1000;
    const first = store("localStorage", "view-day") !== today;
    const body = new URLSearchParams({ page, first: first ? "1" : "0" });
    try {
      const r = await fetch(fresh ? url : url + "?" + new URLSearchParams({ page }), fresh ? { method: "POST", body } : {});
      if (!r.ok) return;
      const { views } = await r.json();
      if (fresh) { store("sessionStorage", key, String(now)); store("localStorage", "view-day", today); }
      const head = document.querySelector(".page-header .container");
      if (!head) return;
      const p = document.createElement("p");
      p.className = "view-count";
      p.textContent = (page === "home" ? "👁 เข้าชมเว็บนี้แล้ว " : "👁 เข้าดูหน้านี้แล้ว ") + views.toLocaleString("th-TH") + " ครั้ง";
      head.append(p);
    } catch { /* นับไม่ได้ก็ไม่กระทบการอ่านบทเรียน */ }
  }

  if (document.prerendering) document.addEventListener("prerenderingchange", count, { once: true }); else count();
})();
