// ตัวรันคำสั่ง SQL ในหน้าบทเรียน (Try it Yourself)
// ใช้ PGlite = PostgreSQL ตัวจริงที่คอมไพล์เป็น WebAssembly ทำงานในเบราว์เซอร์ ไม่ต้องมีเซิร์ฟเวอร์
// - กล่องโค้ดที่มี data-run-sql จะมีปุ่ม "▶ Run SQL" และแก้ไขโค้ดได้
// - ฐานข้อมูลตัวอย่างใช้ร่วมกันทั้งหน้า (สร้าง View / Function / Procedure ในกล่องหนึ่ง แล้วใช้ในกล่องอื่นได้)
// - ข้อความจาก RAISE NOTICE ภายใน Function / Procedure แสดงเป็นบรรทัด 📢 ก่อนผลลัพธ์ของคำสั่งนั้น
// - กรอบ "ฐานข้อมูลของคุณ" แสดงตาราง View Function Procedure และ Trigger (⚡ ชื่อ → ตารางที่ผูกไว้)
// - Transaction ที่เปิดค้าง (BEGIN ที่ยังไม่ COMMIT / ROLLBACK) คงอยู่ข้ามกล่อง และแสดงสถานะ 🔓 / ⛔ ท้ายผลลัพธ์และในกรอบฐานข้อมูล
// - ข้อมูลตั้งต้นอ่านจาก <script type="text/plain" id="sql-seed">
// - หน้าที่ต้องใช้ Extension ระบุใน data-extensions ของ sql-seed เช่น data-extensions="vector pg_trgm"
//   (vector = pgvector, ชื่ออื่นโหลดจาก contrib ของ PGlite) แล้วสั่ง CREATE EXTENSION ใน seed
(function () {
  const windows = Array.from(document.querySelectorAll(".code-window[data-run-sql]"));
  const panel = document.getElementById("sql-db-panel");
  if (windows.length === 0 && !panel) return;

  const PGLITE_BASE = "https://cdn.jsdelivr.net/npm/@electric-sql/pglite@0.5.17/dist/";
  const PGLITE_URL = PGLITE_BASE + "index.js";
  const PGVECTOR_URL = "https://cdn.jsdelivr.net/npm/@electric-sql/pglite-pgvector@0.0.18/dist/index.js";
  const MAX_ROWS = 200;
  const seedEl = document.getElementById("sql-seed");
  const SEED = seedEl ? seedEl.textContent : "";
  const EXTENSIONS = ((seedEl && seedEl.dataset.extensions) || "").split(/\s+/).filter((x) => /^[a-z_]+$/.test(x));

  const style = document.createElement("style");
  style.textContent = `
.sql-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; justify-content: flex-end; }
.sql-run-btn { background: #16a34a; color: #fff; border: 0; border-radius: 6px; padding: 5px 14px; font-size: 0.8rem; font-weight: 700; cursor: pointer; font-family: inherit; }
.sql-run-btn:hover { background: #15803d; }
.sql-run-btn:disabled { opacity: 0.6; cursor: wait; }
.sql-reset-btn { background: transparent; color: #a3a3a3; border: 1px solid #404040; border-radius: 6px; padding: 4px 10px; font-size: 0.75rem; cursor: pointer; font-family: inherit; }
.sql-reset-btn:hover { color: #fff; border-color: #737373; }
.code-window[data-run-sql] pre[contenteditable]:focus { outline: 2px solid #22c55e; outline-offset: -2px; }
.sql-output { background: #f8fafc; border-top: 3px solid #16a34a; padding: 12px 14px; font-size: 0.88rem; color: #0f172a; }
.sql-output .sql-head { font-size: 0.75rem; font-weight: 700; color: #15803d; margin-bottom: 6px; display: block; }
.sql-msg { font-family: Consolas, "Courier New", monospace; font-size: 0.82rem; margin: 4px 0; white-space: pre-wrap; word-break: break-word; }
.sql-msg.ok { color: #15803d; }
.sql-msg.err { color: #b91c1c; background: #fef2f2; border-left: 4px solid #dc2626; padding: 6px 10px; border-radius: 4px; }
.sql-msg.muted { color: #64748b; font-style: italic; }
.sql-msg.stmt { color: #475569; }
.sql-msg.notice { color: #1e40af; background: #eff6ff; border-left: 4px solid #3b82f6; padding: 4px 10px; border-radius: 4px; }
.sql-table-wrap { overflow-x: auto; margin: 6px 0 12px; max-height: 420px; overflow-y: auto; border: 1px solid #cbd5e1; border-radius: 6px; background: #fff; }
.sql-table { border-collapse: collapse; width: 100%; font-size: 0.85rem; }
.sql-table th { background: #e2e8f0; position: sticky; top: 0; text-align: left; padding: 6px 10px; border-bottom: 1px solid #cbd5e1; white-space: nowrap; }
.sql-table td { padding: 5px 10px; border-bottom: 1px solid #f1f5f9; white-space: nowrap; }
.sql-table tr:nth-child(even) td { background: #f8fafc; }
.sql-null { color: #94a3b8; font-style: italic; }
#sql-db-panel .sql-db-list { display: flex; flex-wrap: wrap; gap: 8px; margin: 10px 0; }
#sql-db-panel .sql-db-item { background: #fff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 4px 10px; font-size: 0.85rem; font-family: Consolas, monospace; }
#sql-db-panel .sql-db-item.view { border-color: #16a34a; color: #15803d; }
#sql-db-panel .sql-db-item.mview { border-color: #7c3aed; color: #6d28d9; }
#sql-db-panel .sql-db-item.func { border-color: #2563eb; color: #1d4ed8; }
#sql-db-panel .sql-db-item.proc { border-color: #ea580c; color: #c2410c; }
#sql-db-panel .sql-db-item.trig { border-color: #be123c; color: #be123c; }
#sql-db-panel .sql-db-item.tx { border-color: #b45309; background: #fef3c7; color: #92400e; font-weight: 700; }
#sql-db-panel .sql-db-item.tx.failed { border-color: #b91c1c; background: #fee2e2; color: #991b1b; }
#sql-db-panel button { background: #0f172a; color: #fff; border: 0; border-radius: 6px; padding: 6px 12px; font-family: inherit; font-size: 0.85rem; cursor: pointer; margin-right: 6px; }
`;
  document.head.appendChild(style);

  let dbPromise = null;

  async function createDb() {
    const { PGlite } = await import(PGLITE_URL);
    const extensions = {};
    for (const name of EXTENSIONS) {
      const mod = await import(name === "vector" ? PGVECTOR_URL : PGLITE_BASE + "contrib/" + name + ".js");
      extensions[name] = mod[name];
    }
    const db = new PGlite({ extensions });
    if (SEED) await db.exec(SEED);
    return db;
  }

  function getDb() {
    if (!dbPromise) {
      dbPromise = createDb();
      dbPromise.catch(() => (dbPromise = null));
    }
    return dbPromise;
  }

  // แยกคำสั่ง SQL ทีละคำสั่งด้วย ; โดยไม่ตัดภายใน '...', "...", $$...$$ และคอมเมนต์
  function splitSql(sql) {
    const out = [];
    let cur = "";
    let i = 0;
    while (i < sql.length) {
      const c = sql[i];
      const two = sql.slice(i, i + 2);
      if (two === "--") {
        const end = sql.indexOf("\n", i);
        const stop = end === -1 ? sql.length : end;
        cur += sql.slice(i, stop);
        i = stop;
      } else if (two === "/*") {
        const end = sql.indexOf("*/", i + 2);
        const stop = end === -1 ? sql.length : end + 2;
        cur += sql.slice(i, stop);
        i = stop;
      } else if (c === "'" || c === '"') {
        let j = i + 1;
        while (j < sql.length) {
          if (sql[j] === c && sql[j + 1] === c) j += 2;
          else if (sql[j] === c) break;
          else j++;
        }
        cur += sql.slice(i, j + 1);
        i = j + 1;
      } else if (c === "$") {
        const m = sql.slice(i).match(/^\$[A-Za-z_]*\$/);
        if (m) {
          const tag = m[0];
          const end = sql.indexOf(tag, i + tag.length);
          const stop = end === -1 ? sql.length : end + tag.length;
          cur += sql.slice(i, stop);
          i = stop;
        } else {
          cur += c;
          i++;
        }
      } else if (c === ";") {
        out.push(cur);
        cur = "";
        i++;
      } else {
        cur += c;
        i++;
      }
    }
    out.push(cur);
    // ตัดคำสั่งที่มีแต่คอมเมนต์หรือช่องว่างออก
    return out.filter((s) => s.replace(/--[^\n]*/g, "").replace(/\/\*[\s\S]*?\*\//g, "").trim() !== "");
  }

  function firstWords(stmt) {
    const clean = stmt.replace(/--[^\n]*/g, "").replace(/\/\*[\s\S]*?\*\//g, "").trim();
    const words = clean.split(/\s+/).slice(0, 4).join(" ").toUpperCase();
    return { clean, words };
  }

  function describe(stmt, res) {
    const { words } = firstWords(stmt);
    const n = res.affectedRows || 0;
    if (/^INSERT/.test(words)) return `INSERT สำเร็จ ${n} แถว`;
    if (/^UPDATE/.test(words)) return `UPDATE สำเร็จ ${n} แถว`;
    if (/^DELETE/.test(words)) return `DELETE สำเร็จ ${n} แถว`;
    const obj = words.match(/^(CREATE OR REPLACE|CREATE|ALTER|DROP|REFRESH)( MATERIALIZED)? (VIEW|TABLE|ROLE|INDEX|SCHEMA|EXTENSION|POLICY|FUNCTION|PROCEDURE|TRIGGER)\b/);
    if (obj) return `${obj[1]}${obj[2] || ""} ${obj[3]} สำเร็จ`;
    if (/^(BEGIN|START TRANSACTION)\b/.test(words)) return "เริ่ม Transaction แล้ว (การเปลี่ยนแปลงต่อจากนี้ยังไม่ถาวรจนกว่าจะ COMMIT)";
    if (/^(COMMIT|END|ROLLBACK|ABORT)$/.test(words) && res.txBefore === "none") return words + " (ไม่มี Transaction ที่เปิดอยู่ จึงไม่มีอะไรให้" + (/^(COMMIT|END)/.test(words) ? "บันทึก)" : "ยกเลิก)");
    if (/^(COMMIT|END)\b/.test(words)) return res.txBefore === "failed" ? "COMMIT → ฐานข้อมูลทำ ROLLBACK ให้แทน เพราะ Transaction นี้ผิดพลาดไปแล้ว (ไม่มีอะไรถูกบันทึก)" : "COMMIT สำเร็จ (บันทึกการเปลี่ยนแปลงถาวรแล้ว)";
    if (/^ROLLBACK TO\b/.test(words)) return "ROLLBACK TO SAVEPOINT สำเร็จ (ย้อนกลับถึงจุดที่บันทึกไว้ Transaction ยังเปิดอยู่)";
    if (/^(ROLLBACK|ABORT)\b/.test(words)) return "ROLLBACK สำเร็จ (ยกเลิกการเปลี่ยนแปลงทั้งหมดของ Transaction)";
    if (/^SAVEPOINT\b/.test(words)) return "SAVEPOINT สำเร็จ (บันทึกจุดย้อนกลับแล้ว)";
    if (/^RELEASE\b/.test(words)) return "RELEASE SAVEPOINT สำเร็จ";
    if (/^VACUUM( \(.*)? FULL\b/.test(words)) return "VACUUM FULL สำเร็จ (เขียนตารางใหม่และคืนพื้นที่ว่างให้ระบบแล้ว)";
    if (/^VACUUM\b/.test(words)) return "VACUUM สำเร็จ (เก็บกวาด Dead Tuple ให้นำพื้นที่กลับมาใช้ใหม่ได้แล้ว)";
    if (/^ANALYZE\b/.test(words)) return "ANALYZE สำเร็จ (ปรับสถิติของตารางให้เป็นปัจจุบันแล้ว)";
    if (/^REINDEX\b/.test(words)) return "REINDEX สำเร็จ (สร้าง Index ใหม่แล้ว)";
    if (/^CALL\b/.test(words)) return "CALL สำเร็จ (Procedure ทำงานเสร็จแล้ว)";
    if (/^DO\b/.test(words)) return "DO สำเร็จ (บล็อกคำสั่งทำงานเสร็จแล้ว)";
    const verb = words.match(/^(GRANT|REVOKE)\b/);
    if (verb) return `${verb[1]} สำเร็จ`;
    return words.split(" ").slice(0, 2).join(" ") + " สำเร็จ";
  }

  function cell(v) {
    const td = document.createElement("td");
    if (v === null || v === undefined) {
      td.innerHTML = '<span class="sql-null">NULL</span>';
    } else if (v instanceof Date) {
      td.textContent = v.toISOString().replace("T", " ").replace(/\.000Z$/, "");
    } else if (typeof v === "object") {
      td.textContent = JSON.stringify(v);
    } else {
      td.textContent = String(v);
      if (td.textContent.includes("\n")) td.style.whiteSpace = "pre"; // เช่น ซอร์สโค้ดของ Function หลายบรรทัด
    }
    return td;
  }

  function renderTable(container, res) {
    const wrap = document.createElement("div");
    wrap.className = "sql-table-wrap";
    const table = document.createElement("table");
    table.className = "sql-table";
    const head = table.createTHead().insertRow();
    res.fields.forEach((f) => {
      const th = document.createElement("th");
      th.textContent = f.name;
      head.appendChild(th);
    });
    const body = table.createTBody();
    res.rows.slice(0, MAX_ROWS).forEach((row) => {
      const tr = body.insertRow();
      row.forEach((v) => tr.appendChild(cell(v)));
    });
    wrap.appendChild(table);
    container.appendChild(wrap);
    const info = document.createElement("div");
    info.className = "sql-msg muted";
    info.textContent = `จำนวน ${res.rows.length} แถว` + (res.rows.length > MAX_ROWS ? ` (แสดง ${MAX_ROWS} แถวแรก)` : "");
    container.insertBefore(info, wrap);
  }

  function msg(container, kind, text) {
    const el = document.createElement("div");
    el.className = "sql-msg " + kind;
    el.textContent = text;
    container.appendChild(el);
  }

  // สถานะ Transaction ของการเชื่อมต่อ: "none" = ไม่มี, "open" = เปิดค้างอยู่, "failed" = ผิดพลาด รอ ROLLBACK
  // (SAVEPOINT ใช้ได้เฉพาะภายใน Transaction จึงใช้ตรวจสถานะได้โดยไม่กระทบข้อมูล)
  async function txState(db) {
    try {
      await db.query("SAVEPOINT sql_runner_probe");
      await db.query("RELEASE SAVEPOINT sql_runner_probe");
      return "open";
    } catch (e) {
      return e.code === "25P02" ? "failed" : "none";
    }
  }

  async function runSql(sql, output) {
    output.textContent = "";
    const head = document.createElement("span");
    head.className = "sql-head";
    head.textContent = "ผลลัพธ์ (PostgreSQL ในเบราว์เซอร์)";
    output.appendChild(head);
    const statements = splitSql(sql);
    if (statements.length === 0) {
      msg(output, "muted", "(ไม่มีคำสั่ง SQL ให้รัน)");
      return;
    }
    const db = await getDb();
    try {
      await db.query("RESET ROLE"); // เริ่มทุกครั้งด้วยผู้ดูแลระบบ (postgres)
    } catch (e) {
      /* Transaction ผิดพลาดค้างอยู่: ให้คำสั่งของผู้เรียนแสดง Error เอง */
    }
    const multi = statements.length > 1;
    for (let k = 0; k < statements.length; k++) {
      const stmt = statements[k];
      const label = multi ? `คำสั่งที่ ${k + 1}: ` : "";
      // ข้อความจาก RAISE NOTICE / WARNING ระหว่างที่คำสั่งนี้ทำงาน
      const notices = [];
      const showNotices = () => notices.forEach((n) => msg(output, "notice", `📢 ${n.severity || "NOTICE"}: ${n.message}`));
      try {
        const txBefore = /^(COMMIT|END|ROLLBACK|ABORT)$/.test(firstWords(stmt).words) ? await txState(db) : null;
        const res = await db.query(stmt, [], { rowMode: "array", onNotice: (n) => notices.push(n) });
        res.txBefore = txBefore;
        showNotices();
        if (res.fields && res.fields.length > 0) {
          if (multi) {
            const line = firstWords(stmt).clean.replace(/\s+/g, " ");
            msg(output, "stmt", label + (line.length > 70 ? line.slice(0, 70) + " ..." : line));
          }
          renderTable(output, res);
        } else {
          msg(output, "ok", "✔ " + label + describe(stmt, res));
        }
      } catch (e) {
        showNotices();
        let text = "✖ " + label + "ERROR: " + e.message + (e.code ? `  (SQLSTATE ${e.code})` : "");
        if (e.detail) text += "\nรายละเอียด: " + e.detail;
        if (e.hint) text += "\nคำแนะนำ: " + e.hint;
        if (e.where) text += "\nตำแหน่ง: " + e.where;
        msg(output, "err", text);
        if (k < statements.length - 1) {
          const rest = k + 2 === statements.length ? `คำสั่งที่ ${k + 2}` : `คำสั่งที่ ${k + 2} ถึง ${statements.length}`;
          msg(output, "muted", `หยุดทำงานที่คำสั่งนี้ — ${rest} ยังไม่ถูกรัน`);
        }
        break;
      }
    }
    const tx = await txState(db);
    if (tx === "failed") {
      msg(output, "err", "⛔ Transaction อยู่ในสถานะผิดพลาด: ทุกคำสั่งจะถูกปฏิเสธจนกว่าจะสั่ง ROLLBACK (หรือ ROLLBACK TO SAVEPOINT)");
      refreshPanel(tx);
      return;
    }
    if (tx === "open") msg(output, "notice", "🔓 Transaction ยังเปิดอยู่ (ยังไม่ COMMIT / ROLLBACK): การเปลี่ยนแปลงยังไม่ถาวร และคำสั่งที่รันต่อจากนี้ (ทุกกล่อง) อยู่ใน Transaction เดียวกัน");
    const who = await db.query("SELECT current_user AS u");
    if (who.rows[0].u !== "postgres") msg(output, "muted", `ผู้ใช้ปัจจุบันขณะจบการทำงาน: ${who.rows[0].u} (กด Run ครั้งถัดไปจะกลับเป็น postgres อัตโนมัติ)`);
    refreshPanel(tx);
  }

  async function refreshPanel(tx) {
    if (!panel || !dbPromise) return;
    const list = panel.querySelector(".sql-db-list");
    if (!list) return;
    try {
      const db = await dbPromise;
      if (!tx) tx = await txState(db);
      const badge = () => {
        list.querySelectorAll(".sql-db-item.tx").forEach((e) => e.remove());
        if (tx === "none") return;
        const item = document.createElement("span");
        item.className = "sql-db-item tx" + (tx === "failed" ? " failed" : "");
        item.textContent = tx === "failed" ? "⛔ Transaction ผิดพลาด — ต้อง ROLLBACK" : "🔓 Transaction เปิดอยู่ (ยังไม่ COMMIT)";
        item.title = "สถานะ Transaction ของฐานข้อมูลในหน้านี้";
        list.prepend(item);
      };
      if (tx === "failed") return badge(); // อ่านรายการวัตถุไม่ได้จนกว่าจะ ROLLBACK
      const res = await db.query(
        `SELECT CASE WHEN n.nspname = 'public' THEN c.relname ELSE n.nspname || '.' || c.relname END AS relname, c.relkind
         FROM pg_class c JOIN pg_namespace n ON n.oid = c.relnamespace
         WHERE n.nspname NOT IN ('pg_catalog', 'information_schema') AND n.nspname NOT LIKE 'pg\\_%'
           AND c.relkind IN ('r','v','m') ORDER BY n.nspname <> 'public', n.nspname, c.relkind, c.relname`
      );
      list.textContent = "";
      for (const r of res.rows) {
        const item = document.createElement("span");
        item.className = "sql-db-item" + (r.relkind === "v" ? " view" : r.relkind === "m" ? " mview" : "");
        item.textContent = (r.relkind === "v" ? "👁 " : r.relkind === "m" ? "📦 " : "▦ ") + r.relname;
        item.title = r.relkind === "v" ? "View" : r.relkind === "m" ? "Materialized View" : "ตาราง (Table)";
        list.appendChild(item);
      }
      // Function (ƒ) และ Procedure (⚙) ที่ผู้เรียนสร้าง
      const routines = await db.query(
        `SELECT p.proname, p.prokind, pg_get_function_identity_arguments(p.oid) AS args,
                (p.prorettype = 'trigger'::regtype) AS is_trig
         FROM pg_proc p JOIN pg_namespace n ON n.oid = p.pronamespace
         WHERE n.nspname = 'public' AND p.prokind IN ('f','p')
           AND NOT EXISTS (SELECT 1 FROM pg_depend d WHERE d.classid = 'pg_proc'::regclass AND d.objid = p.oid AND d.deptype = 'e') ORDER BY p.prokind, p.proname`
      );
      for (const r of routines.rows) {
        const item = document.createElement("span");
        item.className = "sql-db-item " + (r.prokind === "p" ? "proc" : "func");
        item.textContent = (r.prokind === "p" ? "⚙ " : "ƒ ") + r.proname + "()";
        item.title = r.is_trig
          ? "Trigger Function (ถูกเรียกโดย Trigger เท่านั้น)"
          : (r.prokind === "p" ? "Stored Procedure" : "Function") + (r.args ? " — พารามิเตอร์: " + r.args : " — ไม่มีพารามิเตอร์");
        list.appendChild(item);
      }
      // Trigger (⚡) ที่ผู้เรียนสร้าง พร้อมชื่อตารางที่ผูกไว้
      const triggers = await db.query(
        `SELECT t.tgname, c.relname, t.tgenabled, pg_get_triggerdef(t.oid) AS def
         FROM pg_trigger t JOIN pg_class c ON c.oid = t.tgrelid JOIN pg_namespace n ON n.oid = c.relnamespace
         WHERE n.nspname = 'public' AND NOT t.tgisinternal ORDER BY c.relname, t.tgname`
      );
      for (const r of triggers.rows) {
        const item = document.createElement("span");
        item.className = "sql-db-item trig";
        item.textContent = "⚡ " + r.tgname + " → " + r.relname + (r.tgenabled === "D" ? " (ปิดอยู่)" : "");
        item.title = r.def;
        list.appendChild(item);
      }
      badge();
    } catch (e) {
      /* ไม่ต้องทำอะไร */
    }
  }

  windows.forEach((win) => {
    const pre = win.querySelector("pre");
    const header = win.querySelector(".code-header");
    const copyBtn = header.querySelector(".copy-icon-btn");
    const original = pre.textContent;
    pre.setAttribute("contenteditable", "true");
    pre.setAttribute("spellcheck", "false");

    const actions = document.createElement("div");
    actions.className = "sql-actions";
    const resetBtn = document.createElement("button");
    resetBtn.type = "button";
    resetBtn.className = "sql-reset-btn";
    resetBtn.textContent = "↺ คืนค่าเดิม";
    const runBtn = document.createElement("button");
    runBtn.type = "button";
    runBtn.className = "sql-run-btn";
    runBtn.textContent = "▶ Run SQL";
    header.appendChild(actions);
    actions.append(resetBtn, runBtn);
    if (copyBtn) actions.appendChild(copyBtn);

    const output = document.createElement("div");
    output.className = "sql-output";
    output.hidden = true;
    win.appendChild(output);

    runBtn.addEventListener("click", async () => {
      output.hidden = false;
      runBtn.disabled = true;
      if (!dbPromise) {
        output.textContent = "";
        msg(output, "muted", "⏳ กำลังเปิดฐานข้อมูล PostgreSQL ในเบราว์เซอร์ (ครั้งแรกเท่านั้น ดาวน์โหลดประมาณ 5 MB)...");
      }
      try {
        await runSql(pre.innerText, output);
      } catch (e) {
        output.textContent = "";
        msg(output, "err", "✖ เปิดฐานข้อมูลไม่สำเร็จ: " + e.message + " (ตรวจการเชื่อมต่ออินเทอร์เน็ต แล้วลองใหม่)");
      } finally {
        runBtn.disabled = false;
        if (window.Notify) Notify.result(win, [output]);
      }
    });

    const restore = () => {
      pre.textContent = original;
      output.hidden = true;
      output.textContent = "";
    };
    resetBtn.addEventListener("click", () => {
      const changed = pre.innerText.trim() !== original.trim();
      if (window.Notify) Notify.reset(changed, restore); else restore();
    });
  });

  if (panel) {
    const resetDb = panel.querySelector("[data-sql-reset]");
    const openDb = panel.querySelector("[data-sql-open]");
    const status = panel.querySelector(".sql-db-status");
    const setStatus = (t) => status && (status.textContent = t);
    if (openDb) {
      openDb.addEventListener("click", async () => {
        setStatus("⏳ กำลังเปิดฐานข้อมูล...");
        try {
          await getDb();
          setStatus("✔ พร้อมใช้งาน");
          refreshPanel();
        } catch (e) {
          setStatus("✖ เปิดไม่สำเร็จ: " + e.message);
        }
      });
    }
    if (resetDb) {
      resetDb.addEventListener("click", async () => {
        if (dbPromise && window.Notify && !(await Notify.ask({ title: "สร้างฐานข้อมูลตัวอย่างใหม่หรือไม่", text: "ตาราง View และข้อมูลที่สร้างหรือแก้ไว้ในหน้านี้จะหายทั้งหมด", ok: "สร้างใหม่" }))) return;
        setStatus("⏳ กำลังสร้างฐานข้อมูลตัวอย่างใหม่...");
        try {
          if (dbPromise) {
            const old = await dbPromise;
            dbPromise = null;
            old.close();
          }
          await getDb();
          setStatus("✔ คืนค่าฐานข้อมูลตัวอย่างเรียบร้อย (สิ่งที่สร้างเพิ่มไว้ถูกลบหมด)");
          refreshPanel();
        } catch (e) {
          setStatus("✖ " + e.message);
        }
      });
    }
  }
})();
