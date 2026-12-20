// ตัวรันโค้ดฝั่งเซิร์ฟเวอร์ (Node.js + Express 5) ในหน้าบทเรียน ใช้กับกล่องโค้ดที่มีแอตทริบิวต์ data-run-node
// - รัน JavaScript แบบ CommonJS (require) เหมือนคำสั่ง node ไฟล์.js
// - จำลอง node:http และ Express 5 ในหน่วยความจำของหน้าเว็บ ไม่มีการเปิดพอร์ตจริง ข้อมูลเริ่มใหม่ทุกครั้งที่กดรัน
// - เมื่อโค้ดเรียก listen() จะมีช่อง "ส่งคำขอ" ให้ทดลองเรียก API แบบเดียวกับ Postman
// - บรรทัด // ===== ไฟล์: src/lib/grade.js ===== แบ่งกล่องเดียวเป็นหลายไฟล์ เรียกกันด้วย require("./lib/grade") ได้ ไฟล์สุดท้ายคือไฟล์ที่รัน
// - require("pg") ต่อกับ PGlite = PostgreSQL ตัวจริงที่คอมไพล์เป็น WebAssembly ทำงานในเบราว์เซอร์ โหลดเมื่อใช้ครั้งแรก
//   ไฟล์ db/*.sql ในกล่องถูกรันตามลำดับชื่อก่อนคำสั่งแรก ข้อมูลเริ่มใหม่ทุกครั้งที่กด Run
// - require("bcryptjs") โหลดแพ็กเกจจริงเมื่อใช้ครั้งแรก ส่วน jsonwebtoken (HS256), express-rate-limit และ crypto จำลองเฉพาะส่วนที่บทเรียนใช้
// - คำขอที่ได้ JSON มีช่อง token จะจำค่าไว้ แล้วแทน {{token}} ใน Header ของคำขอถัดไป แบบเดียวกับตัวแปรของ Postman
// - ถ้ามีไฟล์ชื่อลงท้าย .test.js จะรันเทสต์แทนการเปิดเซิร์ฟเวอร์ จำลอง describe, it, expect, vi ของ Vitest และ supertest เฉพาะส่วนที่บทเรียนใช้
// - บรรทัดคอมเมนต์ // 📮 GET /path {"json":"body"} [Header: ค่า] จะกลายเป็นปุ่มคำขอสำเร็จรูป
(function () {
  const windows = Array.from(document.querySelectorAll(".code-window[data-run-node]"));
  if (windows.length === 0) return;

  const style = document.createElement("style");
  style.textContent = `
.code-window[data-run-node] pre[contenteditable]:focus { outline: 2px solid #16a34a; outline-offset: -2px; }
.nr-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; justify-content: flex-end; }
.nr-run { background: #15803d; color: #fff; border: 0; border-radius: 6px; padding: 5px 12px; font-size: 0.8rem; font-weight: 700; cursor: pointer; font-family: inherit; }
.nr-run:hover { background: #166534; }
.nr-reset { background: transparent; color: #a3a3a3; border: 1px solid #404040; border-radius: 6px; padding: 4px 10px; font-size: 0.75rem; cursor: pointer; font-family: inherit; }
.nr-reset:hover { color: #fff; border-color: #737373; }
.nr-out { background: #0b1120; border-top: 2px solid #16a34a; padding: 12px 16px; font-family: Consolas, "Courier New", monospace; font-size: 0.85rem; color: #e2e8f0; white-space: pre-wrap; overflow-wrap: anywhere; }
.nr-title { display: block; font-family: Sarabun, sans-serif; font-size: 0.75rem; font-weight: 700; margin-bottom: 6px; color: #86efac; }
.nr-out .nr-line { font-family: Consolas, "Courier New", monospace; line-height: 1.5; }
.nr-line.err { color: #fca5a5; }
.nr-line.warn { color: #fde68a; }
.nr-line.ok { color: #86efac; }
.nr-line.muted { color: #94a3b8; font-style: italic; }
.nr-db { font-family: Sarabun, sans-serif; color: #93c5fd; }
.nr-files { background: #f8fafc; border-top: 2px solid #16a34a; padding: 10px 16px; color: #0f172a; font-size: 0.85rem; }
.nr-files .nr-h { display: block; color: #14532d; font-size: 0.82rem; margin-bottom: 4px; }
.nr-files summary { cursor: pointer; font-family: Consolas, "Courier New", monospace; padding: 6px 12px; margin-bottom: 4px; }
.nr-files .nr-file { font-family: Consolas, "Courier New", monospace; white-space: pre-wrap; overflow-wrap: anywhere; background: #fff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 8px 12px; margin: 4px 0 8px; }
.nr-client { background: #f1f5f9; border-top: 2px solid #16a34a; padding: 12px 16px; font-family: Sarabun, sans-serif; color: #0f172a; font-size: 0.9rem; }
.nr-client strong.nr-h { display: block; font-size: 0.85rem; color: #14532d; margin-bottom: 8px; }
.nr-presets { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 8px; }
.nr-presets button { background: #fff; border: 1px solid #94a3b8; border-radius: 14px; padding: 3px 12px; cursor: pointer; font-family: Consolas, monospace; font-size: 0.8rem; color: #0f172a; max-width: 100%; overflow-wrap: anywhere; text-align: left; }
.nr-presets button:hover { background: #dcfce7; border-color: #16a34a; }
.nr-form { display: flex; flex-wrap: wrap; gap: 6px; align-items: center; }
.nr-form select, .nr-form input, .nr-client textarea { font-family: Consolas, monospace; font-size: 0.88rem; border: 1px solid #94a3b8; border-radius: 6px; padding: 6px 8px; background: #fff; color: #0f172a; }
.nr-form .nr-origin { font-family: Consolas, monospace; font-size: 0.85rem; color: #475569; }
.nr-form input { flex: 1 1 180px; min-width: 0; }
.nr-form button { background: #2563eb; color: #fff; border: 0; border-radius: 6px; padding: 7px 18px; font-weight: 700; cursor: pointer; font-family: inherit; }
.nr-form button:hover { background: #1d4ed8; }
.nr-fields { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 8px; margin-top: 8px; }
.nr-fields label { display: block; font-size: 0.78rem; color: #475569; }
.nr-client textarea { width: 100%; box-sizing: border-box; min-height: 54px; resize: vertical; margin-top: 2px; }
.nr-res { margin-top: 10px; background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; overflow: hidden; }
.nr-res-status { padding: 6px 12px; font-family: Consolas, monospace; font-weight: 700; background: #dcfce7; color: #14532d; overflow-wrap: anywhere; }
.nr-res-status.bad { background: #fee2e2; color: #991b1b; }
.nr-res-status.redir { background: #fef9c3; color: #713f12; }
.nr-res-headers { padding: 6px 12px; font-family: Consolas, monospace; font-size: 0.8rem; color: #475569; border-bottom: 1px solid #e2e8f0; white-space: pre-wrap; overflow-wrap: anywhere; }
.nr-res-body { padding: 8px 12px; font-family: Consolas, monospace; font-size: 0.85rem; white-space: pre-wrap; overflow-wrap: anywhere; color: #0f172a; }
`;
  document.head.appendChild(style);

  const STATUS = {
    200: "OK", 201: "Created", 202: "Accepted", 204: "No Content", 301: "Moved Permanently", 302: "Found", 304: "Not Modified",
    400: "Bad Request", 401: "Unauthorized", 403: "Forbidden", 404: "Not Found", 405: "Method Not Allowed", 409: "Conflict",
    413: "Payload Too Large", 415: "Unsupported Media Type", 418: "I'm a Teapot", 422: "Unprocessable Entity", 429: "Too Many Requests",
    500: "Internal Server Error", 501: "Not Implemented", 502: "Bad Gateway", 503: "Service Unavailable",
  };
  const METHODS = ["GET", "POST", "PUT", "PATCH", "DELETE", "OPTIONS"];
  const byteLength = (text) => new TextEncoder().encode(text).length;
  const escapeHtml = (s) => String(s).replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#39;");

  // ---------- แสดงค่าแบบ console.log ของ Node.js (util.inspect แบบย่อ) ----------
  function quote(s) {
    const q = !s.includes("'") ? "'" : !s.includes('"') ? '"' : !s.includes("`") ? "`" : "'";
    return q + s.replace(/\\/g, "\\\\").replace(/\n/g, "\\n").replace(/\t/g, "\\t").split(q).join(q === "'" && s.includes("'") ? "\\'" : q) + q;
  }
  function inspect(v, depth, indent, seen) {
    depth = depth || 0;
    indent = indent || 0;
    seen = seen || [];
    if (typeof v === "string") return quote(v);
    if (v === null || v === undefined || typeof v === "number" || typeof v === "boolean") return Object.is(v, -0) ? "-0" : String(v);
    if (typeof v === "bigint") return v + "n";
    if (typeof v === "symbol") return v.toString();
    if (typeof v === "function") {
      const isClass = /^class\b/.test(Function.prototype.toString.call(v));
      return isClass ? "[class " + (v.name || "(anonymous)") + "]" : "[" + (v.constructor.name === "AsyncFunction" ? "AsyncFunction" : "Function") + (v.name ? ": " + v.name : " (anonymous)") + "]";
    }
    if (seen.includes(v)) return "[Circular *1]";
    if (v instanceof Error) return depth === 0 ? v.name + ": " + v.message : "[" + v.name + ": " + v.message + "]";
    if (v instanceof Date) return isNaN(v) ? "Invalid Date" : v.toISOString();
    if (v instanceof RegExp) return String(v);
    if (v instanceof Buffer) return "<Buffer" + Array.from(v.slice(0, 50), (x) => " " + x.toString(16).padStart(2, "0")).join("") + (v.length > 50 ? " ... " + (v.length - 50) + " more byte" + (v.length > 51 ? "s" : "") : "") + ">";
    if (v instanceof Promise) return "Promise { <pending> }";
    const isArr = Array.isArray(v);
    if (depth <= 2 && (Object.keys(v).length || v.size)) lastDepth = depth;
    const proto = Object.getPrototypeOf(v);
    const name = proto === null ? "[Object: null prototype] " : proto.constructor && proto.constructor.name !== "Object" && !isArr ? proto.constructor.name + " " : "";
    if (depth > 2 && (Object.keys(v).length || v.size)) return isArr ? "[Array]" : "[" + (name.trim() || "Object") + "]";
    const next = seen.concat([v]);
    const sub = (x) => inspect(x, depth + 1, indent + 2, next);
    let parts;
    let prefix = name;
    if (v instanceof Map) {
      prefix = "Map(" + v.size + ") ";
      parts = Array.from(v, ([k, x]) => sub(k) + " => " + sub(x));
    } else if (v instanceof Set) {
      prefix = "Set(" + v.size + ") ";
      parts = Array.from(v, sub);
    } else if (isArr) {
      parts = v.slice(0, 100).map(sub);
      if (v.length > 100) parts.push("... " + (v.length - 100) + " more items");
    } else {
      parts = Object.keys(v).map((k) => {
        const d = Object.getOwnPropertyDescriptor(v, k);
        return (/^[A-Za-z_$][\w$]*$/.test(k) ? k : quote(k)) + ": " + (d && d.get ? "[Getter]" : sub(v[k]));
      });
    }
    const [open, close] = isArr ? ["[", "]"] : ["{", "}"];
    if (parts.length === 0) return prefix + open + close;
    // กฎการขึ้นบรรทัดใหม่แบบเดียวกับ util.inspect ของ Node.js (ความกว้าง 80)
    const entries = parts.length;
    if (isArr && entries > 6) parts = groupItems(parts, v, indent);
    const total = parts.reduce((n, p) => n + p.length, 0) + 2 * parts.length + indent + prefix.length + 11;
    if (lastDepth - depth < 3 && entries === parts.length && total <= 80 && !parts.some((p) => p.includes("\n"))) return prefix + open + " " + parts.join(", ") + " " + close;
    const pad = " ".repeat(indent + 2);
    return prefix + open + "\n" + pad + parts.join(",\n" + pad) + "\n" + " ".repeat(indent) + close;
  }
  let lastDepth = 0;
  // จัดอาร์เรย์ที่ยาวกว่า 6 ตัวเป็นคอลัมน์
  function groupItems(parts, value, indent) {
    const count = value.length > 100 ? parts.length - 1 : parts.length;
    const lens = parts.map(textWidth);
    const total = lens.slice(0, count).reduce((n, l) => n + l + 2, 0);
    const longest = Math.max(...lens.slice(0, count));
    const cell = longest + 2;
    if (!(cell * 3 + indent < 80 && (total / cell > 5 || longest <= 6))) return parts;
    const biased = Math.max(cell - 3 - Math.sqrt(cell - total / parts.length), 1);
    const columns = Math.min(Math.round(Math.sqrt(2.5 * biased * count) / biased), Math.floor((80 - indent) / cell), 12, 15);
    if (columns <= 1) return parts;
    const widths = Array.from({ length: columns }, (_, c) => Math.max(0, ...lens.filter((_, j) => j < count && j % columns === c)) + 2);
    const right = value.every((x) => typeof x === "number" || typeof x === "bigint");
    const rows = [];
    for (let i = 0; i < count; i += columns) {
      const end = Math.min(i + columns, count);
      let row = "";
      for (let j = i; j < end; j++) {
        const last = j === end - 1;
        const text = parts[j] + (last ? "" : ", ");
        const space = " ".repeat(Math.max(0, widths[j - i] - (last ? 2 : 0) - textWidth(text)));
        row += right ? space + text : last ? text : text + space;
      }
      rows.push(row);
    }
    return count < parts.length ? rows.concat(parts[count]) : rows;
  }
  // ความกว้างบนหน้าจอ ไม่นับสระบนล่างและวรรณยุกต์ไทย
  function textWidth(s) {
    return Array.from(String(s).replace(/[\u0E31\u0E34-\u0E3A\u0E47-\u0E4E]/g, "")).length;
  }
  function formatArgs(args) {
    args = Array.from(args);
    let head = [];
    if (typeof args[0] === "string" && /%[sdifjoO]/.test(args[0]) && args.length > 1) {
      let i = 1;
      head = [args[0].replace(/%([sdifjoO%])/g, (m, c) => {
        if (c === "%") return "%";
        if (i >= args.length) return m;
        const a = args[i++];
        return c === "s" ? (typeof a === "string" ? a : inspect(a)) : c === "d" ? String(Number(a)) : c === "i" ? String(parseInt(a, 10)) : c === "f" ? String(parseFloat(a)) : c === "j" ? JSON.stringify(a) : inspect(a);
      })];
      args = args.slice(i);
    }
    return head.concat(args.map((a) => (typeof a === "string" ? a : inspect(a)))).join(" ");
  }

  // ---------- Buffer แบบย่อ ----------
  const Buffer = class Buffer extends Uint8Array {
    static from(v, enc) {
      let bytes = v;
      if (typeof v === "string") {
        if (enc === "base64" || enc === "base64url") bytes = Array.from(atob(v.replace(/-/g, "+").replace(/_/g, "/").replace(/=+$/, "")), (c) => c.charCodeAt(0));
        else if (enc === "hex") bytes = (v.match(/../g) || []).map((h) => parseInt(h, 16));
        else bytes = new TextEncoder().encode(v);
      }
      const b = new Buffer(bytes.length);
      b.set(bytes);
      return b;
    }
    static byteLength(v) { return Buffer.from(v).length; }
    static isBuffer(v) { return v instanceof Buffer; }
    static concat(list) { return Buffer.from(list.flatMap((b) => Array.from(b))); }
    toString(enc) {
      if (enc === "hex") return Array.from(this, (x) => x.toString(16).padStart(2, "0")).join("");
      const b64 = () => btoa(Array.from(this, (x) => String.fromCharCode(x)).join(""));
      if (enc === "base64") return b64();
      if (enc === "base64url") return b64().replace(/\+/g, "-").replace(/\//g, "_").replace(/=+$/, "");
      return new TextDecoder().decode(this);
    }
    toJSON() { return { type: "Buffer", data: Array.from(this) }; }
  };

  // ---------- node:path (แบบ Linux) ----------
  const path = {
    sep: "/",
    isAbsolute: (p) => p[0] === "/",
    normalize(p) {
      if (p === "") return ".";
      const abs = p[0] === "/";
      const out = [];
      p.split("/").forEach((x) => {
        if (x === "" || x === ".") return;
        if (x === ".." && out.length && out[out.length - 1] !== "..") out.pop();
        else if (x !== ".." || !abs) out.push(x);
      });
      const body = out.join("/");
      return (abs ? "/" : "") + body + (p.endsWith("/") && body ? "/" : "") || ".";
    },
    join: (...p) => path.normalize(p.filter(Boolean).join("/")),
    resolve(...p) {
      let full = "";
      for (let i = p.length - 1; i >= 0 && full[0] !== "/"; i--) if (p[i]) full = p[i] + (full ? "/" + full : "");
      if (full[0] !== "/") full = "/app" + (full ? "/" + full : "");
      return path.normalize(full).replace(/(.)\/$/, "$1");
    },
    basename(p, ext) { const b = p.replace(/\/+$/, "").split("/").pop(); return ext && b !== ext && b.endsWith(ext) ? b.slice(0, -ext.length) : b; },
    extname: (p) => (/[^/](\.[^./]*)$/.exec(p) || ["", ""])[1],
    dirname(p) { const t = p.replace(/\/+$/, ""); const i = t.lastIndexOf("/"); return i < 0 ? "." : i === 0 ? "/" : t.slice(0, i); },
    relative(a, b) {
      const x = path.resolve(a).split("/").filter(Boolean);
      const y = path.resolve(b).split("/").filter(Boolean);
      let i = 0;
      while (i < x.length && x[i] === y[i]) i++;
      return x.slice(i).map(() => "..").concat(y.slice(i)).join("/");
    },
    parse(p) { const base = path.basename(p); const ext = path.extname(p); const dir = p.includes("/") ? path.dirname(p) : ""; return { root: p[0] === "/" ? "/" : "", dir, base, ext, name: path.basename(base, ext) }; },
  };

  // ---------- node:fs ในหน่วยความจำ (files = { เส้นทางเต็ม: เนื้อหา }) ----------
  function createFs(getFiles, changed, later) {
    const dirs = new Set(["/", "/app"]);
    const MSG = { ENOENT: ["no such file or directory", -2], EISDIR: ["illegal operation on a directory", -21], EEXIST: ["file already exists", -17], ENOTEMPTY: ["directory not empty", -39] };
    const fail = (code, syscall, p, dest) => {
      const e = new Error(code + ": " + MSG[code][0] + ", " + syscall + (p === undefined ? "" : " '" + p + "'") + (dest === undefined ? "" : " -> '" + dest + "'"));
      Object.assign(e, { errno: MSG[code][1], code, syscall });
      if (p !== undefined) e.path = p;
      if (dest !== undefined) e.dest = dest;
      return e;
    };
    const isDir = (f) => dirs.has(f) || Object.keys(getFiles()).some((k) => k.startsWith(f === "/" ? "/" : f + "/"));
    const enc = (o) => (typeof o === "string" ? o : o && o.encoding);
    const text = (d) => {
      if (typeof d === "string") return d;
      if (d instanceof Uint8Array) return Buffer.from(d).toString();
      const e = new TypeError('The "data" argument must be of type string or an instance of Buffer, TypedArray, or DataView. Received ' + (d === undefined ? "undefined" : d === null ? "null" : typeof d === "object" ? "an instance of " + d.constructor.name : "type " + typeof d + " (" + inspect(d) + ")"));
      e.code = "ERR_INVALID_ARG_TYPE";
      throw e;
    };
    const put = (p, value, flag) => {
      const f = path.resolve(String(p));
      if (!isDir(path.dirname(f))) throw fail("ENOENT", "open", p);
      if (isDir(f)) throw fail("EISDIR", "open", p);
      const files = getFiles();
      if (flag === "wx" && f in files) throw fail("EEXIST", "open", p);
      files[f] = flag === "a" ? (files[f] || "") + value : value;
      changed(f, files[f]);
    };
    const stat = (p) => {
      const f = path.resolve(p);
      const file = f in getFiles();
      if (!file && !isDir(f)) throw fail("ENOENT", "stat", p);
      return { size: file ? byteLength(getFiles()[f]) : 4096, isFile: () => file, isDirectory: () => !file };
    };
    const ops = {
      readFile(p, o) {
        const f = path.resolve(String(p));
        if (f in getFiles()) return enc(o) ? getFiles()[f] : Buffer.from(getFiles()[f]);
        throw isDir(f) ? fail("EISDIR", "read") : fail("ENOENT", "open", p);
      },
      writeFile(p, d, o) { put(p, text(d), o && o.flag); },
      appendFile(p, d) { put(p, text(d), "a"); },
      mkdir(p, o) {
        const f = path.resolve(p);
        const deep = o && o.recursive;
        if (f in getFiles() || (isDir(f) && !deep)) throw fail("EEXIST", "mkdir", p);
        if (!deep && !isDir(path.dirname(f))) throw fail("ENOENT", "mkdir", p);
        let first;
        for (let d = f; !isDir(d); d = path.dirname(d)) { dirs.add(d); first = d; }
        return deep ? first : undefined;
      },
      readdir(p) {
        const f = path.resolve(p);
        if (!isDir(f)) throw fail("ENOENT", "scandir", p);
        const base = f === "/" ? "/" : f + "/";
        return Array.from(new Set(Object.keys(getFiles()).concat(Array.from(dirs)).filter((k) => k.startsWith(base) && k !== base).map((k) => k.slice(base.length).split("/")[0]))).sort();
      },
      stat,
      access(p) { const f = path.resolve(p); if (!(f in getFiles()) && !isDir(f)) throw fail("ENOENT", "access", p); },
      unlink(p) { const f = path.resolve(p); if (!(f in getFiles())) throw fail("ENOENT", "unlink", p); delete getFiles()[f]; changed(f, null); },
      rename(a, b) {
        const x = path.resolve(a);
        const y = path.resolve(b);
        const files = getFiles();
        if (!(x in files) || !isDir(path.dirname(y))) throw fail("ENOENT", "rename", a, b);
        files[y] = files[x];
        delete files[x];
        changed(x, null);
        changed(y, files[y]);
      },
      copyFile(a, b) {
        const x = path.resolve(a);
        if (!(x in getFiles())) throw fail("ENOENT", "copyfile", a, b);
        put(b, getFiles()[x]);
      },
      rm(p, o) {
        const f = path.resolve(p);
        if (!(f in getFiles()) && !isDir(f)) { if (o && o.force) return; throw fail("ENOENT", "lstat", p); }
        if (isDir(f) && !(o && o.recursive)) throw Object.assign(new Error("Path is a directory: rm returned EISDIR (is a directory) " + p), { name: "SystemError", code: "ERR_FS_EISDIR" });
        Object.keys(getFiles()).filter((k) => k === f || k.startsWith(f + "/")).forEach((k) => { delete getFiles()[k]; changed(k, null); });
        dirs.forEach((d) => (d === f || d.startsWith(f + "/")) && dirs.delete(d));
      },
    };
    const fs = { promises: {}, existsSync: (p) => { try { ops.access(p); return true; } catch (e) { return false; } } };
    Object.entries(ops).forEach(([name, op]) => {
      fs[name + "Sync"] = op;
      fs.promises[name] = (...a) => new Promise((ok, no) => later(() => { let v; try { v = op(...a); } catch (e) { return no(e); } ok(v); }));
      fs[name] = (...a) => {
        const cb = a.pop();
        if (typeof cb !== "function") throw Object.assign(new TypeError('The "cb" argument must be of type function. Received undefined'), { code: "ERR_INVALID_ARG_TYPE" });
        later(() => { let v; try { v = op(...a); } catch (e) { return cb(e); } cb(null, v); });
      };
    });
    return fs;
  }

  // ---------- EventEmitter แบบย่อ ----------
  class Emitter {
    on(name, fn) {
      Object.defineProperty(this, "_events", { value: this._events || {}, configurable: true, enumerable: false });
      (this._events[name] = this._events[name] || []).push(fn);
      return this;
    }
    once(name, fn) {
      const wrap = (...a) => {
        this._events[name] = this._events[name].filter((f) => f !== wrap);
        fn.apply(this, a);
      };
      return this.on(name, wrap);
    }
    emit(name, ...args) {
      const list = (this._events && this._events[name]) || [];
      list.slice().forEach((fn) => fn.apply(this, args));
      return list.length > 0;
    }
  }

  // ---------- node:http ----------
  class IncomingMessage extends Emitter {
    constructor(method, url, headers, rawBody) {
      super();
      this.method = method;
      this.url = url;
      this.httpVersion = "1.1";
      this.headers = headers;
      Object.defineProperty(this, "_raw", { value: rawBody, enumerable: false });
    }
    on(name, fn) {
      super.on(name, fn);
      // เริ่มส่งข้อมูล Body เมื่อมีผู้รอรับ เหมือน Stream ของ Node.js
      if ((name === "data" || name === "end") && !this._flowing) {
        Object.defineProperty(this, "_flowing", { value: true, enumerable: false });
        setTimeout(() => {
          if (this._raw) this.emit("data", this._raw);
          this.emit("end");
        }, 0);
      }
      return this;
    }
    setEncoding() {}
    async *[Symbol.asyncIterator]() {
      if (this._raw) yield this._raw;
    }
  }

  const headersSentError = () => {
    const e = new Error("Cannot set headers after they are sent to the client");
    e.code = "ERR_HTTP_HEADERS_SENT";
    return e;
  };

  class ServerResponse extends Emitter {
    constructor(method, done) {
      super();
      this.statusCode = 200;
      this.statusMessage = undefined;
      this.headersSent = false;
      this.writableEnded = false;
      const hide = (k, value) => Object.defineProperty(this, k, { value, enumerable: false, writable: true });
      hide("_h", new Map());
      hide("_chunks", []);
      hide("_done", done);
      hide("_head", method === "HEAD");
    }
    setHeader(name, value) {
      if (this.headersSent) throw headersSentError();
      this._h.set(String(name).toLowerCase(), [String(name), value]);
      return this;
    }
    getHeader(name) {
      const h = this._h.get(String(name).toLowerCase());
      return h && h[1];
    }
    hasHeader(name) {
      return this._h.has(String(name).toLowerCase());
    }
    removeHeader(name) {
      this._h.delete(String(name).toLowerCase());
    }
    writeHead(status, message, headers) {
      if (this.headersSent) throw headersSentError();
      if (typeof message === "object") headers = message;
      else if (message) this.statusMessage = message;
      this.statusCode = status;
      Object.entries(headers || {}).forEach(([k, v]) => this.setHeader(k, v));
      this.headersSent = true;
      return this;
    }
    write(chunk) {
      this.headersSent = true;
      this._chunks.push(String(chunk));
      return true;
    }
    end(chunk) {
      if (this.writableEnded) return this;
      if (chunk !== undefined && chunk !== null && typeof chunk !== "function") {
        if (typeof chunk === "object") {
          const e = new TypeError('The "chunk" argument must be of type string or an instance of Buffer, TypedArray, or DataView. Received ' + (Array.isArray(chunk) ? "an instance of Array" : "an instance of Object"));
          e.code = "ERR_INVALID_ARG_TYPE";
          throw e;
        }
        this._chunks.push(String(chunk));
      }
      const noBody = this.statusCode === 204 || this.statusCode === 304;
      const body = noBody ? "" : this._chunks.join("");
      if (!noBody && !this.hasHeader("content-length") && !this.headersSent) this._h.set("content-length", ["Content-Length", byteLength(body)]);
      this.headersSent = true;
      this.writableEnded = true;
      this._done({ status: this.statusCode, statusText: this.statusMessage || STATUS[this.statusCode] || "", headers: Array.from(this._h.values()), body: this._head ? "" : body });
      this.emit("finish");
      this.emit("close");
      return this;
    }
  }

  // ---------- Express 5 ----------
  function compilePath(path, end) {
    if (path instanceof RegExp) return { match: (p) => { const m = path.exec(p); return m && { path: m[0], params: Object.assign(Object.create(null), m.slice(1)) }; } };
    const keys = [];
    let i = 0;
    const fail = (msg, at) => {
      throw new TypeError(msg + " at index " + at + ": " + path + "; visit https://git.new/pathToRegexpError for info");
    };
    function parse(until) {
      let out = "";
      while (i < path.length) {
        const c = path[i];
        if (c === until) { i++; return out; }
        if (c === ":" || c === "*") {
          const m = /^[A-Za-z_$][\w$]*/.exec(path.slice(i + 1));
          if (!m) fail("Missing parameter name", i + 1);
          keys.push({ name: m[0], splat: c === "*" });
          out += c === ":" ? "([^/]+?)" : "(.+)";
          i += 1 + m[0].length;
        } else if (c === "{") {
          i++;
          out += "(?:" + parse("}") + ")?";
        } else if ("()[]?+!".includes(c)) {
          fail("Unexpected " + c, i);
        } else {
          out += c.replace(/[.*+?^${}()|[\]\\]/g, "\\$&");
          i++;
        }
      }
      if (until) fail("Unexpected end", i);
      return out;
    }
    const clean = end ? path : path.replace(/\/$/, "");
    const src = (path = clean, parse(null));
    const re = new RegExp("^" + src + (end ? "\\/?$" : "(?=\\/|$)"), "i");
    return {
      match(p) {
        const m = re.exec(p);
        if (!m) return null;
        const params = Object.create(null);
        keys.forEach((k, n) => {
          const raw = m[n + 1];
          if (raw === undefined) return;
          try {
            params[k.name] = k.splat ? raw.split("/").map(decodeURIComponent) : decodeURIComponent(raw);
          } catch (e) {
            throw Object.assign(new URIError("Failed to decode param '" + raw + "'"), { status: 400, statusCode: 400 });
          }
        });
        return { path: m[0], params };
      },
    };
  }

  function parseQuery(search) {
    const out = Object.create(null);
    new URLSearchParams(search).forEach((v, k) => {
      if (k in out) out[k] = [].concat(out[k], v);
      else out[k] = v;
    });
    return out;
  }

  function createExpress(env) {
    const reqProto = {
      get(name) { return this.headers[String(name).toLowerCase()]; },
      header(name) { return this.get(name); },
      // ชนิดไม่ตรงได้ false, ไม่มี Body ได้ null (แต่ POST ว่างส่ง Content-Length: 0 จึงได้ false)
      is(...types) {
        if (!this._raw) return ["POST", "PUT", "PATCH"].includes(this.method) ? false : null;
        const t = (this.headers["content-type"] || "").split(";")[0].trim();
        const full = (x) => (x === "json" ? "application/json" : x === "urlencoded" ? "application/x-www-form-urlencoded" : x === "text" ? "text/plain" : x);
        return types.flat().find((x) => full(x) === t) || false;
      },
      get path() { return this.url.split("?")[0] || "/"; },
      get query() { return parseQuery(this.url.split("?")[1] || ""); },
      get hostname() { return (this.headers.host || "").split(":")[0]; },
      get protocol() { return "http"; },
      get ip() { return "::1"; },
    };
    const CT = { json: "application/json; charset=utf-8", html: "text/html; charset=utf-8", text: "text/plain; charset=utf-8", txt: "text/plain; charset=utf-8" };
    const resProto = {
      status(code) {
        if (!Number.isInteger(code)) throw new TypeError("Invalid status code: " + JSON.stringify(code) + ". Status code must be an integer.");
        if (code < 100 || code > 999) throw new RangeError("Invalid status code: " + JSON.stringify(code) + ". Status code must be greater than 99 and less than 1000.");
        this.statusCode = code;
        return this;
      },
      set(name, value) {
        if (typeof name === "object") Object.entries(name).forEach(([k, v]) => this.setHeader(k, v));
        else this.setHeader(name, value);
        return this;
      },
      header(name, value) { return this.set(name, value); },
      get(name) { return this.getHeader(name); },
      type(t) { return this.set("Content-Type", CT[t] || t); },
      json(data) {
        const text = JSON.stringify(data);
        if (!this.hasHeader("Content-Type")) this.set("Content-Type", CT.json);
        return this.send(text === undefined ? "" : text);
      },
      send(body) {
        if (typeof body === "object" && body !== null) return this.json(body);
        if (typeof body === "number" || typeof body === "boolean") return this.json(body);
        if (body === undefined || body === null) body = "";
        if (!this.hasHeader("Content-Type") && body !== "") this.set("Content-Type", CT.html);
        if (this.headersSent) throw headersSentError();
        this.end(body);
        return this;
      },
      sendStatus(code) { this.status(code).type("txt"); return this.send(STATUS[code] || String(code)); },
      location(url) { return this.set("Location", url); },
      redirect(status, url) {
        if (url === undefined) { url = status; status = 302; }
        return this.status(status).location(url).type("txt").send((STATUS[status] || status) + ". Redirecting to " + url);
      },
    };

    const flat = (fns) => fns.flat(Infinity).map((fn) => {
      if (typeof fn !== "function") throw new TypeError("argument handler must be a function");
      return fn;
    });

    function createRouter() {
      const stack = [];
      function router(req, res, next) { run(req, res, next); }

      function run(req, res, done) {
        const baseUrl = req.baseUrl || "";
        const url = req.url;
        const parentParams = req.params;
        let index = 0;
        const restore = () => { req.baseUrl = baseUrl; req.url = url; req.params = parentParams; };

        function next(err) {
          restore();
          if (err === "router") return done();
          if (err === "route") err = undefined;
          while (index < stack.length) {
            const layer = stack[index++];
            let pathname;
            let m;
            try {
              pathname = url.split("?")[0] || "/";
              m = layer.match(pathname);
            } catch (e) {
              err = e;
              continue;
            }
            if (!m) continue;
            if (layer.method && layer.method !== "ALL" && layer.method !== req.method && !(req.method === "HEAD" && layer.method === "GET")) continue;
            req.params = m.params;
            if (!layer.end) {
              req.baseUrl = baseUrl + m.path;
              let rest = url.slice(m.path.length);
              if (rest[0] !== "/") rest = "/" + rest;
              req.url = rest;
            }
            return runHandlers(layer, err, req, res, next);
          }
          restore();
          done(err);
        }
        next();
      }

      function runHandlers(layer, layerErr, req, res, out) {
        let i = 0;
        function step(err) {
          if (err === "route") return out();
          if (err === "router") return out("router");
          while (i < layer.handlers.length) {
            const fn = layer.handlers[i++];
            const isErrorHandler = fn.length === 4;
            if (!!err !== isErrorHandler) continue;
            let called = false;
            const nextOnce = (e) => { if (!called) { called = true; step(e); } };
            try {
              const r = err ? fn(err, req, res, nextOnce) : fn(req, res, nextOnce);
              if (r && typeof r.then === "function") r.then(null, (e) => nextOnce(e || new Error("Rejected promise")));
            } catch (e) {
              nextOnce(e);
            }
            return;
          }
          out(err);
        }
        step(layerErr);
      }

      router.use = function (path, ...fns) {
        if (typeof path === "function" || Array.isArray(path)) { fns.unshift(path); path = "/"; }
        const handlers = flat(fns);
        if (handlers.length === 0) throw new TypeError("argument handler is required");
        const c = path === "/" ? { match: () => ({ path: "", params: Object.create(null) }) } : compilePath(path, false);
        stack.push({ match: c.match, handlers, end: false });
        return this;
      };
      ["get", "post", "put", "patch", "delete", "all"].forEach((verb) => {
        router[verb] = function (path, ...fns) {
          const handlers = flat(fns);
          if (handlers.length === 0) throw new TypeError("argument handler is required");
          [].concat(path).forEach((p) => stack.push({ match: compilePath(p, true).match, method: verb.toUpperCase(), handlers, end: true }));
          return this;
        };
      });
      router.route = function (path) {
        const r = {};
        ["get", "post", "put", "patch", "delete", "all"].forEach((verb) => (r[verb] = (...fns) => { router[verb](path, ...fns); return r; }));
        return r;
      };
      return router;
    }

    const errorPage = (msg) => '<!DOCTYPE html>\n<html lang="en">\n<head>\n<meta charset="utf-8">\n<title>Error</title>\n</head>\n<body>\n<pre>' + escapeHtml(msg) + "</pre>\n</body>\n</html>\n";

    function express() {
      const router = createRouter();
      const settings = { "x-powered-by": true, env: env.process.env.NODE_ENV || "development" };
      function app(req, res, next) {
        if (!Object.prototype.hasOwnProperty.call(req, "originalUrl")) {
          req.originalUrl = req.url;
          req.baseUrl = "";
          req.params = Object.create(null);
          Object.defineProperties(req, Object.getOwnPropertyDescriptors(reqProto));
          Object.keys(Object.getOwnPropertyDescriptors(reqProto)).forEach((k) => Object.defineProperty(req, k, { enumerable: false }));
          Object.entries(resProto).forEach(([k, v]) => Object.defineProperty(res, k, { value: v, enumerable: false, configurable: true, writable: true }));
          res.locals = Object.create(null);
          res.req = req;
          req.app = res.app = app;
          if (settings["x-powered-by"]) res.setHeader("X-Powered-By", "Express");
        }
        router(req, res, next || ((err) => {
          if (res.headersSent) { if (err) env.console.error(err); return; }
          let status = 404;
          let msg = "Cannot " + req.method + " " + encodeURI(decodeURISafe(req.originalUrl.split("?")[0]));
          if (err) {
            status = [err.status, err.statusCode].find((s) => s >= 400 && s < 600) || (res.statusCode >= 400 ? res.statusCode : 500);
            env.console.error(err);
            msg = settings.env === "production" ? STATUS[status] : typeof err === "object" ? err.name + ": " + err.message : String(err);
          }
          res._h.forEach((_, k) => k !== "x-powered-by" && res._h.delete(k));
          if (settings["x-powered-by"] === false) res.removeHeader("x-powered-by");
          res.statusCode = status;
          res.setHeader("Content-Security-Policy", "default-src 'none'");
          res.setHeader("X-Content-Type-Options", "nosniff");
          res.setHeader("Content-Type", "text/html; charset=utf-8");
          res.end(errorPage(msg));
        }));
      }
      ["use", "post", "put", "patch", "delete", "all", "route"].forEach((k) => (app[k] = (...a) => { const r = router[k](...a); return r === router || r === undefined ? app : r; }));
      app.get = (name, ...fns) => (fns.length === 0 ? settings[name] : (router.get(name, ...fns), app));
      app.set = (name, value) => ((settings[name] = value), app);
      app.enable = (name) => app.set(name, true);
      app.disable = (name) => app.set(name, false);
      app.locals = Object.create(null);
      app.listen = (port, ...rest) => env.listen(app, port, rest.find((x) => typeof x === "function"));
      return app;
    }
    function decodeURISafe(u) { try { return decodeURI(u); } catch (e) { return u; } }

    const toBytes = (v) => {
      if (typeof v === "number") return v;
      const m = /^([\d.]+) *(b|kb|mb)?$/i.exec(v || "100kb");
      return m ? Math.floor(m[1] * { b: 1, kb: 1024, mb: 1024 ** 2 }[(m[2] || "b").toLowerCase()]) : 102400;
    };
    const readBody = (accept, parse) => (options) => function bodyParser(req, res, next) {
      if (!("body" in req)) req.body = undefined;
      const type = (req.headers["content-type"] || "").split(";")[0].trim();
      if (req.body !== undefined || !req._raw || !accept(type)) return next();
      const limit = toBytes(options && options.limit);
      const length = byteLength(req._raw);
      if (length > limit) {
        const e = new Error("request entity too large");
        e.name = "PayloadTooLargeError";
        return next(Object.assign(e, { expected: length, length, limit, status: 413, statusCode: 413, expose: true, type: "entity.too.large" }));
      }
      try {
        req.body = parse(req._raw);
      } catch (e) {
        return next(Object.assign(e, { status: 400, statusCode: 400, expose: true, type: "entity.parse.failed", body: req._raw }));
      }
      next();
    };
    express.json = readBody((t) => t === "application/json", (raw) => {
      const first = /^\s*(\S)/.exec(raw);
      if (first && first[1] !== "{" && first[1] !== "[") throw new SyntaxError("Unexpected token '" + first[1] + "', " + JSON.stringify(raw) + " is not valid JSON");
      return JSON.parse(raw);
    });
    express.urlencoded = readBody((t) => t === "application/x-www-form-urlencoded", (raw) => Object.assign({}, parseQuery(raw)));
    express.text = readBody((t) => t === "text/plain", (raw) => raw);
    express.Router = createRouter;
    return express;
  }

  // cors แบบย่อ: ใส่ Header ให้เบราว์เซอร์อนุญาต และตอบคำขอ OPTIONS (Preflight)
  function cors(options) {
    const origin = options && "origin" in options ? options.origin : "*";
    return function corsMiddleware(req, res, next) {
      const asked = req.headers.origin;
      const list = Array.isArray(origin);
      const value = list ? (origin.includes(asked) ? asked : null) : origin === true ? asked : origin;
      if (value) res.setHeader("Access-Control-Allow-Origin", value);
      if (value && value !== "*") res.setHeader("Vary", "Origin");
      const expose = options && options.exposedHeaders;
      if (expose && req.method !== "OPTIONS") res.setHeader("Access-Control-Expose-Headers", [].concat(expose).join(","));
      if (req.method === "OPTIONS") {
        res.setHeader("Access-Control-Allow-Methods", "GET,HEAD,PUT,PATCH,POST,DELETE");
        const wanted = req.headers["access-control-request-headers"];
        if (wanted) res.setHeader("Access-Control-Allow-Headers", wanted);
        res.setHeader("Content-Length", "0");
        res.statusCode = 204;
        return res.end();
      }
      next();
    };
  }

  class ExitSignal extends Error {}

  // ---------- หนึ่งรอบการรันของกล่องหนึ่งกล่อง ----------
  // ----- crypto, JWT, bcrypt และ Rate Limit -----
  const SHA_K = [];
  const SHA_H = [];
  for (let n = 2; SHA_K.length < 64; n++) {
    let prime = true;
    for (let d = 2; d * d <= n; d++) if (n % d === 0) { prime = false; break; }
    if (!prime) continue;
    const frac = (x) => ((x - Math.floor(x)) * 4294967296) | 0;
    if (SHA_H.length < 8) SHA_H.push(frac(Math.sqrt(n)));
    SHA_K.push(frac(Math.cbrt(n)));
  }
  // SHA-256 แบบทำงานทันที เพราะ jwt.sign() ไม่ได้คืน Promise
  function sha256(data) {
    const size = (((data.length + 8) >> 6) + 1) << 6;
    const m = new Uint8Array(size);
    m.set(data);
    m[data.length] = 0x80;
    const view = new DataView(m.buffer);
    view.setUint32(size - 4, data.length * 8);
    const h = SHA_H.slice();
    const w = new Int32Array(64);
    const rot = (x, n) => (x >>> n) | (x << (32 - n));
    for (let off = 0; off < size; off += 64) {
      for (let i = 0; i < 64; i++) {
        if (i < 16) w[i] = view.getInt32(off + i * 4);
        else w[i] = (w[i - 16] + w[i - 7] + (rot(w[i - 15], 7) ^ rot(w[i - 15], 18) ^ (w[i - 15] >>> 3)) + (rot(w[i - 2], 17) ^ rot(w[i - 2], 19) ^ (w[i - 2] >>> 10))) | 0;
      }
      let [a, b, c, d, e, f, g, k] = h;
      for (let i = 0; i < 64; i++) {
        const t1 = (k + (rot(e, 6) ^ rot(e, 11) ^ rot(e, 25)) + ((e & f) ^ (~e & g)) + SHA_K[i] + w[i]) | 0;
        const t2 = ((rot(a, 2) ^ rot(a, 13) ^ rot(a, 22)) + ((a & b) ^ (a & c) ^ (b & c))) | 0;
        k = g; g = f; f = e; e = (d + t1) | 0; d = c; c = b; b = a; a = (t1 + t2) | 0;
      }
      [a, b, c, d, e, f, g, k].forEach((x, i) => (h[i] = (h[i] + x) | 0));
    }
    return Buffer.from(h.flatMap((x) => [x >>> 24, (x >>> 16) & 255, (x >>> 8) & 255, x & 255]));
  }
  function hmac256(key, data) {
    let k = Buffer.from(key);
    if (k.length > 64) k = sha256(k);
    const pad = (byte) => Array.from({ length: 64 }, (_, i) => (k[i] || 0) ^ byte);
    return sha256(Buffer.concat([Buffer.from(pad(0x5c)), sha256(Buffer.concat([Buffer.from(pad(0x36)), Buffer.from(data)]))]));
  }
  function hasher(name, finish) {
    if (String(name).toLowerCase() !== "sha256") throw new Error("หน้าเว็บนี้รองรับเฉพาะ sha256");
    const parts = [];
    const h = { update: (d) => (parts.push(Buffer.from(d)), h), digest: (enc) => { const r = finish(Buffer.concat(parts)); return enc ? r.toString(enc) : r; } };
    return h;
  }
  const crypto_ = {
    randomBytes: (n) => Buffer.from(Array.from(crypto.getRandomValues(new Uint8Array(n)))),
    randomInt: (min, max) => (max === undefined ? Math.floor(Math.random() * min) : min + Math.floor(Math.random() * (max - min))),
    randomUUID: () => "10000000-1000-4000-8000-100000000000".replace(/[018]/g, (c) => (+c ^ (crypto.getRandomValues(new Uint8Array(1))[0] & (15 >> (+c / 4)))).toString(16)),
    createHash: (name) => hasher(name, sha256),
    createHmac: (name, key) => hasher(name, (d) => hmac256(key, d)),
    timingSafeEqual(a, b) {
      if (a.length !== b.length) throw new RangeError("Input buffers must have the same byte length");
      return a.every((x, i) => x === b[i]);
    },
  };

  class JsonWebTokenError extends Error {
    constructor(message) { super(message); this.name = "JsonWebTokenError"; }
  }
  class TokenExpiredError extends JsonWebTokenError {
    constructor(message, expiredAt) { super(message); this.name = "TokenExpiredError"; this.expiredAt = expiredAt; }
  }
  function seconds(v) {
    if (typeof v === "number") return v;
    const m = /^(-?[\d.]+)\s*(ms|s|m|h|d|w)?$/.exec(v);
    if (!m) throw new Error('"expiresIn" should be a number of seconds or string representing a timespan eg: "1d", "20h", 60');
    return Math.floor(m[1] * { ms: 0.001, s: 1, m: 60, h: 3600, d: 86400, w: 604800 }[m[2] || "ms"]);
  }
  const jwt_ = {
    JsonWebTokenError,
    TokenExpiredError,
    sign(payload, secret, options = {}) {
      if (!secret) throw new Error("secretOrPrivateKey must have a value");
      const now = payload.iat ?? Math.floor(Date.now() / 1000);
      const claims = { ...payload, iat: now };
      if (options.expiresIn !== undefined) claims.exp = now + seconds(options.expiresIn);
      const part = (o) => Buffer.from(JSON.stringify(o)).toString("base64url");
      const data = part({ alg: "HS256", typ: "JWT" }) + "." + part(claims);
      return data + "." + hmac256(secret, data).toString("base64url");
    },
    decode(token) {
      try { return JSON.parse(Buffer.from(String(token).split(".")[1], "base64url").toString()); } catch (e) { return null; }
    },
    verify(token, secret, options = {}) {
      if (!token) throw new JsonWebTokenError("jwt must be provided");
      if (typeof token !== "string") throw new JsonWebTokenError("jwt must be a string");
      const parts = token.split(".");
      if (parts.length !== 3) throw new JsonWebTokenError("jwt malformed");
      let head;
      try { head = JSON.parse(Buffer.from(parts[0], "base64url").toString()); } catch (e) { throw new JsonWebTokenError("invalid token"); }
      const claims = jwt_.decode(token);
      if (!claims) throw new JsonWebTokenError("invalid token");
      if (!parts[2]) throw new JsonWebTokenError("jwt signature is required");
      if (!(options.algorithms || ["HS256"]).includes(head.alg)) throw new JsonWebTokenError("invalid algorithm");
      if (hmac256(secret, parts[0] + "." + parts[1]).toString("base64url") !== parts[2]) throw new JsonWebTokenError("invalid signature");
      if (claims.exp !== undefined && Math.floor(Date.now() / 1000) >= claims.exp) throw new TokenExpiredError("jwt expired", new Date(claims.exp * 1000));
      return claims;
    },
  };

  const BCRYPT_URL = "https://cdn.jsdelivr.net/npm/bcryptjs@3.0.3/+esm";
  let bcryptPromise = null;
  function loadBcrypt() {
    if (!bcryptPromise) {
      bcryptPromise = import(BCRYPT_URL).then((m) => m.default);
      bcryptPromise.catch(() => (bcryptPromise = null));
    }
    return bcryptPromise;
  }
  const noSync = (name) => () => { throw new Error(name + " ใช้ในหน้าเว็บนี้ไม่ได้ ให้ใช้ await bcrypt." + name.replace("Sync", "") + "(...)"); };
  const bcrypt_ = {
    genSalt: (n) => loadBcrypt().then((b) => b.genSalt(n)),
    hash: (text, salt) => loadBcrypt().then((b) => b.hash(text, salt)),
    compare: (text, hash) => loadBcrypt().then((b) => b.compare(text, hash)),
    hashSync: noSync("hashSync"),
    compareSync: noSync("compareSync"),
    genSaltSync: noSync("genSaltSync"),
    getRounds: (hash) => Number(hash.split("$")[2]),
  };

  function rateLimit(options = {}) {
    const { windowMs = 60000, limit = 5, skipSuccessfulRequests = false, message = "Too many requests, please try again later.", statusCode = 429 } = options;
    const hits = new Map();
    return (req, res, next) => {
      const key = options.keyGenerator ? options.keyGenerator(req, res) : req.ip;
      const now = Date.now();
      let hit = hits.get(key);
      if (!hit || now >= hit.reset) hits.set(key, (hit = { count: 0, reset: now + windowMs }));
      hit.count++;
      const wait = Math.ceil((hit.reset - now) / 1000);
      if (options.standardHeaders) res.set({ "RateLimit-Policy": limit + ";w=" + Math.ceil(windowMs / 1000), "RateLimit-Limit": String(limit), "RateLimit-Remaining": String(Math.max(0, limit - hit.count)), "RateLimit-Reset": String(wait) });
      if (hit.count > limit) {
        res.set("Retry-After", String(wait));
        if (options.handler) return options.handler(req, res, next, options);
        return res.status(statusCode).send(message);
      }
      // ค่าเริ่มต้นของแพ็กเกจจริง: ตอบต่ำกว่า 400 คือสำเร็จ
      if (skipSuccessfulRequests) res.on("finish", () => { if (res.statusCode < 400) hit.count--; });
      next();
    };
  }
  const rateLimit_ = Object.assign(rateLimit, { rateLimit, default: rateLimit, ipKeyGenerator: (ip) => ip });

  // ----- Vitest และ Supertest แบบย่อ -----
  function deepEqual(a, b, partial) {
    if (Object.is(a, b)) return true;
    if (typeof a !== "object" || typeof b !== "object" || a === null || b === null) return false;
    if (a instanceof Date && b instanceof Date) return a.getTime() === b.getTime();
    if (Array.isArray(a) !== Array.isArray(b)) return false;
    if (Array.isArray(a) && a.length !== b.length) return false;
    const keys = (o) => Object.keys(o).filter((k) => o[k] !== undefined);
    if (!partial && keys(a).length !== keys(b).length) return false;
    return keys(b).every((k) => deepEqual(a[k], b[k], partial));
  }

  class AssertionError extends Error {
    constructor(message, diff) {
      super(message);
      this.name = "AssertionError";
      this.diff = diff;
    }
  }

  function createVitest(write, isAlive) {
    const show = (v) => (v && v.mock ? '"vi.fn()"' : typeof v === "function" ? "[Function" + (v.name ? " " + v.name : "") + "]" : inspect(v).replace(/\s*\n\s*/g, " "));
    const spies = [];
    function makeMock(impl) {
      const queue = [];
      const fn = function (...args) {
        fn.mock.calls.push(args);
        const use = queue.length ? queue.shift() : impl;
        return use ? use.apply(this, args) : undefined;
      };
      fn.mock = { calls: [] };
      const set = (f) => ((impl = f), fn);
      const once = (f) => (queue.push(f), fn);
      return Object.assign(fn, {
        mockImplementation: set, mockImplementationOnce: once,
        mockReturnValue: (v) => set(() => v), mockReturnValueOnce: (v) => once(() => v),
        mockResolvedValue: (v) => set(async () => v), mockResolvedValueOnce: (v) => once(async () => v),
        mockRejectedValue: (e) => set(async () => { throw e; }), mockRejectedValueOnce: (e) => once(async () => { throw e; }),
      });
    }
    const vi = {
      fn: (impl) => makeMock(impl),
      spyOn(object, name) {
        const own = Object.getOwnPropertyDescriptor(object, name);
        const original = object[name];
        const mock = makeMock(original);
        object[name] = mock;
        spies.push(() => { if (own) Object.defineProperty(object, name, own); else delete object[name]; });
        return mock;
      },
      restoreAllMocks: () => spies.splice(0).reverse().forEach((restore) => restore()),
    };

    // แต่ละตัวคืน [ผ่านหรือไม่, ข้อความหลังคำว่า expected ..., ค่าที่คาดไว้]
    const MATCHERS = {
      toBe: (a, b) => [Object.is(a, b), "to be " + show(b) + " // Object.is equality", b],
      toEqual: (a, b) => [deepEqual(a, b), "to deeply equal " + show(b), b],
      toStrictEqual: (a, b) => [deepEqual(a, b), "to strictly equal " + show(b), b],
      toMatchObject: (a, b) => [deepEqual(a, b, true), "to match object " + show(b), b],
      toBeNull: (a) => [a === null, "to be null", null],
      toBeUndefined: (a) => [a === undefined, "to be undefined"],
      toBeDefined: (a) => [a !== undefined, "to be defined"],
      toBeTruthy: (a) => [Boolean(a), "to be truthy"],
      toBeFalsy: (a) => [!a, "to be falsy"],
      toBeGreaterThan: (a, b) => [a > b, "to be greater than " + b],
      toBeGreaterThanOrEqual: (a, b) => [a >= b, "to be greater than or equal to " + b],
      toBeLessThan: (a, b) => [a < b, "to be less than " + b],
      toBeLessThanOrEqual: (a, b) => [a <= b, "to be less than or equal to " + b],
      toBeCloseTo: (a, b, digits = 2) => [Math.abs(a - b) < 10 ** -digits / 2, "to be close to " + b],
      toContain: (a, b) => [a.includes(b), (typeof a === "string" ? "to contain " : "to include ") + show(b)],
      toMatch: (a, b) => [typeof b === "string" ? a.includes(b) : b.test(a), "to match " + show(b)],
      toHaveLength: (a, b) => [a.length === b, "to have a length of " + b + " but got " + a.length, b],
      toHaveProperty: (a, path) => [String(path).split(".").every((k) => (a !== null && a !== undefined && k in Object(a) ? ((a = a[k]), true) : false)), "to have property " + show(path).replace(/'/g, '"')],
      toHaveBeenCalled: (a) => [a.mock.calls.length > 0, "to be called at least once"],
      toHaveBeenCalledTimes: (a, n) => [a.mock.calls.length === n, "to be called " + n + " times, but got " + a.mock.calls.length + " times"],
      toHaveBeenCalledWith: (a, ...args) => [a.mock.calls.some((c) => deepEqual(c, args)), "to be called with arguments: " + show(args)],
    };
    function checkThrow(error, thrown, want, not, target) {
      let ok = thrown;
      if (thrown && typeof want === "string") ok = String(error.message).includes(want);
      else if (thrown && want instanceof RegExp) ok = want.test(error.message);
      else if (thrown && typeof want === "function") ok = error instanceof want || error.name === want.name;
      if (ok !== not) return;
      if (!thrown) throw new AssertionError("expected " + show(target) + " to throw an error");
      throw new AssertionError("expected error " + (not ? "not " : "") + "to match " + show(want) + ", got " + error.name + ": " + error.message);
    }
    function expect(actual) {
      const build = (not) => {
        const o = {};
        Object.entries(MATCHERS).forEach(([name, test]) => {
          o[name] = (...args) => {
            const [ok, text, want] = test(actual, ...args);
            if (ok !== not) return;
            throw new AssertionError("expected " + show(actual) + " " + (not ? "not " : "") + text, not || !/^to(Be|Equal|StrictEqual|MatchObject)$/.test(name) ? null : [want, actual]);
          };
        });
        o.toThrow = o.toThrowError = (want) => {
          let error;
          let thrown = false;
          try { actual(); } catch (e) { thrown = true; error = e; }
          checkThrow(error, thrown, want, not, actual);
        };
        return o;
      };
      const later = (pick) => new Proxy({}, { get: (_, name) => async (...args) => {
        if (pick === "resolves") return expect(await actual)[name](...args);
        let error;
        let thrown = false;
        try { await (typeof actual === "function" ? actual() : actual); } catch (e) { thrown = true; error = e; }
        if (!thrown) throw new AssertionError("promise resolved instead of rejecting");
        return /^toThrow/.test(name) ? checkThrow(error, true, args[0], false) : expect(error)[name](...args);
      } });
      return Object.assign(build(false), { not: build(true), resolves: later("resolves"), rejects: later("rejects") });
    }

    let suite = null;
    const newSuite = (name, parent) => ({ name, parent, items: [], beforeEach: [], afterEach: [], beforeAll: [], afterAll: [] });
    // %s, %i, %j ในชื่อเทสต์ถูกแทนด้วยข้อมูลของแต่ละชุด
    function title(name, args) {
      let i = 0;
      return name.replace(/%([sdifjo%])/g, (all, t) => (t === "%" ? "%" : i >= args.length ? all : t === "j" ? JSON.stringify(args[i++]) : t === "i" ? String(parseInt(args[i++], 10)) : String(args[i++])));
    }
    const withEach = (add) => Object.assign(add, {
      each: (rows) => (name, fn) => rows.forEach((row) => { const args = Array.isArray(row) ? row : [row]; add(title(name, args), () => fn(...args)); }),
    });
    const it = withEach((name, fn) => { suite.items.push({ name, fn }); });
    it.skip = (name) => { suite.items.push({ name, skip: true }); };
    const describe = withEach((name, fn) => {
      const child = newSuite(name, suite);
      suite.items.push(child);
      suite = child;
      try { fn(); } finally { suite = child.parent; }
    });
    const hook = (kind) => (fn) => { suite[kind].push(fn); };
    const globals = { describe, it, test: it, expect, vi, beforeEach: hook("beforeEach"), afterEach: hook("afterEach"), beforeAll: hook("beforeAll"), afterAll: hook("afterAll") };

    const ms = (t) => Math.max(1, Math.round(performance.now() - t)) + "ms";
    const limit = (value) => {
      let timer;
      const late = new Promise((_, fail) => { timer = setTimeout(() => fail(new Error("Test timed out in 5000ms.")), 5000); });
      return Promise.race([value, late]).finally(() => clearTimeout(timer));
    };
    async function runTest(test, chain) {
      const t0 = performance.now();
      try {
        for (const s of chain) for (const fn of s.beforeEach) await fn();
        await limit(Promise.resolve().then(() => test.fn()));
      } catch (e) {
        test.error = e;
      }
      try {
        for (const s of chain.slice().reverse()) for (const fn of s.afterEach) await fn();
      } catch (e) {
        test.error = test.error || e;
      }
      test.time = ms(t0);
    }
    async function runSuite(s, chain) {
      chain = chain.concat(s);
      for (const fn of s.beforeAll) await fn();
      for (const item of s.items) {
        if (!isAlive()) return;
        if (item.items) await runSuite(item, chain);
        else if (!item.skip) await runTest(item, chain);
      }
      for (const fn of s.afterAll) await fn();
    }
    const leaves = (s) => s.items.flatMap((i) => (i.items ? leaves(i) : [i]));
    function print(s, indent) {
      s.items.forEach((i) => {
        const list = i.items ? leaves(i) : [i];
        const bad = list.some((t) => t.error);
        if (i.items) {
          write(bad ? "warn" : "ok", indent + (bad ? "❯ " : "✓ ") + i.name + " (" + list.length + ")");
          print(i, indent + "  ");
        } else {
          write(bad ? "err" : i.skip ? "muted" : "ok", indent + (bad ? "× " : i.skip ? "↓ " : "✓ ") + i.name + (i.skip ? "" : " " + i.time));
        }
      });
    }
    async function runFiles(files, load) {
      const t0 = performance.now();
      const failed = [];
      const total = { files: 0, badFiles: 0, tests: 0, skipped: 0 };
      for (const file of files) {
        const t1 = performance.now();
        const root = (suite = newSuite("", null));
        const name = file.replace(/^\/app\//, "");
        let broken = null;
        try {
          load(file);
          await runSuite(root, []);
        } catch (e) {
          broken = e;   // ไฟล์โหลดไม่ได้ หรือ beforeAll/afterAll ผิดพลาด
        }
        if (!isAlive()) return;
        const list = leaves(root);
        const bad = list.filter((t) => t.error);
        total.files++;
        total.tests += list.length;
        total.skipped += list.filter((t) => t.skip).length;
        if (bad.length || broken) total.badFiles++;
        write(bad.length || broken ? "err" : "ok", (bad.length || broken ? "❯ " : "✓ ") + name + " (" + list.length + (list.length === 1 ? " test" : " tests") + (bad.length ? " | " + bad.length + " failed" : "") + (list.some((t) => t.skip) ? " | " + list.filter((t) => t.skip).length + " skipped" : "") + ") " + ms(t1));
        print(root, "  ");
        const path = (s, names) => s.items.forEach((i) => (i.items ? path(i, names.concat(i.name)) : i.error && failed.push([names.concat(i.name).join(" > "), i.error])));
        path(root, [name]);
        if (broken) failed.push([name, broken]);
      }
      failed.forEach(([name, e]) => {
        write("err", "\n FAIL  " + name + "\n" + (e instanceof Error ? e.name + ": " + e.message : "Unknown Error: " + inspect(e)));
        if (e && e.diff) write("log", "- Expected  " + show(e.diff[0]) + "\n+ Received  " + show(e.diff[1]));
      });
      const badTests = failed.filter(([, e]) => e).length;
      const count = (bad, all, skipped) => [bad && bad + " failed", all - bad - skipped && all - bad - skipped + " passed", skipped && skipped + " skipped"].filter(Boolean).join(" | ") + " (" + all + ")";
      write(total.badFiles ? "err" : "ok", "\nTest Files  " + count(total.badFiles, total.files, 0) + "\n     Tests  " + count(Math.min(badTests, total.tests), total.tests, total.skipped) + "\n  Duration  " + ms(t0));
    }
    return { globals, runFiles };
  }

  // request(app).get("/path").set(...).send(...) ส่งเข้า Express โดยตรง ไม่ต้องเปิดพอร์ต
  function createSupertest(dispatch) {
    class Test {
      constructor(app, method, url) {
        Object.assign(this, { app, method, url, headers: {}, body: "", checks: [] });
      }
      set(name, value) {
        if (typeof name === "object") Object.entries(name).forEach(([k, v]) => this.set(k, v));
        else this.headers[name.toLowerCase()] = String(value);
        return this;
      }
      type(t) { return this.set("Content-Type", { json: "application/json", text: "text/plain", form: "application/x-www-form-urlencoded" }[t] || t); }
      query(q) {
        const text = typeof q === "string" ? q : new URLSearchParams(q).toString();
        this.url += (this.url.includes("?") ? "&" : "?") + text;
        return this;
      }
      send(body) {
        if (typeof body === "string") {
          this.body = body;
          if (!this.headers["content-type"]) this.type("form");
        } else {
          this.body = JSON.stringify(body);
          if (!this.headers["content-type"]) this.type("json");
        }
        return this;
      }
      expect(a, b) {
        this.checks.push((res) => {
          if (typeof a === "function") return a(res);
          if (typeof a === "number") {
            if (res.status !== a) throw new Error("expected " + a + ' "' + (STATUS[a] || "") + '", got ' + res.status + ' "' + (STATUS[res.status] || "") + '"');
            if (b !== undefined && !deepEqual(res.body, b)) throw new Error("expected " + inspect(b) + " response body, got " + inspect(res.body));
          } else if (b !== undefined) {
            const got = res.headers[String(a).toLowerCase()];
            if (b instanceof RegExp ? !b.test(got) : got !== String(b)) throw new Error('expected "' + a + '" of "' + b + '", got "' + got + '"');
          } else if (!deepEqual(res.body, a)) throw new Error("expected " + inspect(a) + " response body, got " + inspect(res.body));
        });
        return this;
      }
      async run() {
        const url = new URL("http://127.0.0.1" + this.url);
        const r = await dispatch(this.app, this.method, url.pathname + url.search, { host: "127.0.0.1", ...this.headers }, this.body);
        if (!r) throw new Error("เซิร์ฟเวอร์ไม่ตอบกลับภายใน 5 วินาที");
        const headers = Object.fromEntries(r.headers.map(([k, v]) => [k.toLowerCase(), String(v)]));
        let body = {};
        if ((headers["content-type"] || "").includes("json")) body = JSON.parse(r.body);
        const res = { status: r.status, statusCode: r.status, ok: r.status < 300, headers, text: r.body, body, get: (n) => headers[n.toLowerCase()] };
        this.checks.forEach((check) => check(res));
        return res;
      }
      then(ok, fail) { return this.run().then(ok, fail); }
      catch(fail) { return this.run().catch(fail); }
    }
    return (app) => Object.fromEntries(METHODS.map((m) => [m.toLowerCase(), (url) => new Test(app, m, url)]));
  }

  // ----- PostgreSQL ในเบราว์เซอร์ (ใช้ร่วมกันทั้งหน้า แยก Schema ตามการกด Run แต่ละครั้ง) -----
  const PGLITE_URL = "https://cdn.jsdelivr.net/npm/@electric-sql/pglite@0.5.17/dist/index.js";
  let pgPromise = null;
  let pgSchema = "";      // Schema ที่ใช้อยู่ขณะนี้
  let pgRuns = 0;
  function loadPg() {
    if (!pgPromise) {
      pgPromise = import(PGLITE_URL).then(({ PGlite }) => PGlite.create());
      pgPromise.catch(() => (pgPromise = null));
    }
    return pgPromise;
  }

  // ให้ทำทีละงาน เพราะ PGlite มีการเชื่อมต่อเดียว Transaction ที่เปิดอยู่จึงถือสิทธิ์ไว้จนจบ
  let pgLock = Promise.resolve();
  function lockPg() {
    let release;
    const before = pgLock;
    pgLock = new Promise((ok) => (release = ok));
    return before.then(() => release);
  }

  // แปลงค่าให้ตรงกับที่แพ็กเกจ pg คืน: BIGINT และ NUMERIC เป็นข้อความ, วันที่และเวลาเป็น Date
  const asText = (v) => v;
  const asDate = (v) => new Date(v.replace(" ", "T").replace(/([+-]\d\d)$/, "$1:00"));
  const PG_PARSERS = { 20: asText, 1700: asText, 1114: asDate, 1184: asDate, 1082: (v) => { const [y, m, d] = v.split("-").map(Number); return new Date(y, m - 1, d); } };
  const PG_SERIALIZERS = Object.fromEntries([16, 17, 20, 21, 23, 25, 114, 700, 701, 1042, 1043, 1082, 1114, 1184, 1700, 2950, 3802].map((oid) => [oid, asText]));
  function pgParam(v) {
    if (v === null || v === undefined) return null;
    if (v instanceof Date) return v.toISOString();
    if (Array.isArray(v)) return "{" + v.map((x) => (x === null || x === undefined ? "NULL" : Array.isArray(x) ? pgParam(x) : '"' + String(pgParam(x)).replace(/[\\"]/g, "\\$&") + '"')).join(",") + "}";
    return typeof v === "object" ? JSON.stringify(v) : String(v);
  }

  function createPg(env) {
    const schema = "run_" + ++pgRuns;
    let ready = null;

    async function prepare(db) {
      // ล้างของการรันครั้งก่อน แล้วรันไฟล์ db/*.sql แบบเดียวกับ Image ของ PostgreSQL
      await db.exec("DROP SCHEMA IF EXISTS " + schema + " CASCADE; CREATE SCHEMA " + schema + "; SET search_path TO " + schema);
      pgSchema = schema;
      for (const [file, sql] of env.sqlFiles()) {
        try {
          await db.exec(sql);
        } catch (e) {
          env.warn("❌ " + file.replace("/app/", "") + ": " + e.message);
          break;
        }
      }
    }

    async function execute(text, values) {
      const db = await loadPg();
      if (!ready) ready = prepare(db);
      await ready;
      if (pgSchema !== schema) {
        await db.exec("SET search_path TO " + schema);
        pgSchema = schema;
      }
      const toResult = (r) => ({ command: r.command, rowCount: r.rowCount ?? null, rows: r.rows, fields: r.fields.map((f) => ({ name: f.name, dataTypeID: f.dataTypeID })) });
      try {
        if (values && values.length) return toResult(await db.query(text, values.map(pgParam), { parsers: PG_PARSERS, serializers: PG_SERIALIZERS }));
        const list = await db.exec(text, { parsers: PG_PARSERS });
        return list.length > 1 ? list.map(toResult) : toResult(list[0] || { rows: [], fields: [] });
      } catch (e) {
        // เหลือเฉพาะข้อมูลที่แพ็กเกจ pg มีให้
        const err = new Error(e.message);
        err.name = "error";
        ["severity", "code", "detail", "hint", "position", "schema", "table", "column", "constraint"].forEach((k) => { if (e[k] !== undefined) err[k] = e[k]; });
        if (err.schema === schema) err.schema = "public";
        throw err;
      }
    }

    const callArgs = (text, values) => (typeof text === "object" ? [text.text, text.values] : [text, values]);

    function createClient(onRelease) {
      let unlock = null;   // ไม่เป็น null เมื่อ Transaction เปิดอยู่
      let queue = Promise.resolve();
      let released = false;
      const client = new Emitter();
      const run = async (text, values) => {
        if (released) throw new Error("Client was closed and is not queryable");
        const free = unlock ? null : await lockPg();
        try {
          const result = await execute(text, values);
          const last = (Array.isArray(result) ? result[result.length - 1] : result).command;
          if (free && /^(BEGIN|START)$/.test(last)) unlock = free;
          if (unlock && /^(COMMIT|ROLLBACK|END|ABORT)$/.test(last) && !/^\s*ROLLBACK\s+TO\b/i.test(text)) { const u = unlock; unlock = null; u(); }
          return result;
        } finally {
          if (free && unlock !== free) free();
        }
      };
      client.query = (text, values) => {
        const [t, v] = callArgs(text, values);
        const result = queue.then(() => run(t, v));
        queue = result.catch(() => {});
        return result;
      };
      // ปล่อยสิทธิ์ที่ค้างอยู่ ถ้าโค้ดลืม COMMIT หรือถูกหยุดกลางทาง
      client.abandon = () => {
        if (!unlock) return;
        const u = unlock;
        unlock = null;
        loadPg().then((db) => db.exec("ROLLBACK")).catch(() => {}).then(u);
      };
      client.release = () => {
        if (released) throw new Error("Release called on client which has already been released to the pool.");
        released = true;
        client.abandon();
        if (onRelease) onRelease(client);
      };
      return client;
    }

    class Pool extends Emitter {
      constructor(options) {
        super();
        this.options = { max: 10, ...options };
        this.clients = new Set();
        this.waiting = [];
        this.ended = false;
        env.onStop(() => this.clients.forEach((c) => c.abandon()));
      }
      get totalCount() { return this.clients.size; }
      get idleCount() { return 0; }
      get waitingCount() { return this.waiting.length; }
      connect() {
        if (this.ended) return Promise.reject(new Error("Cannot use a pool after calling end on the pool"));
        return new Promise((resolve) => {
          const give = () => {
            const client = createClient(() => {
              this.clients.delete(client);
              if (this.waiting.length) this.waiting.shift()();
            });
            this.clients.add(client);
            resolve(client);
          };
          if (this.clients.size < this.options.max) give();
          else this.waiting.push(give);   // เส้นเต็มแล้ว ต้องรอเส้นที่ถูก release
        });
      }
      async query(text, values) {
        const client = await this.connect();
        try {
          return await client.query(text, values);
        } finally {
          client.release();
        }
      }
      async end() { this.ended = true; }
    }

    class Client extends Emitter {
      constructor() {
        super();
        this.inner = createClient();
        env.onStop(() => this.inner.abandon());
      }
      async connect() {}
      query(text, values) { return this.inner.query(text, values); }
      async end() { this.inner.abandon(); }
    }
    return { Pool, Client };
  }

  function createRuntime(ui) {
    const timers = new Set();
    const servers = new Map();
    const active = new Map();   // จำนวนคำขอที่ยังไม่ตอบของแต่ละเซิร์ฟเวอร์
    const stopHooks = [];
    let alive = true;

    // process.nextTick ทำงานหลังโค้ดปัจจุบันจบ และก่อน Promise เหมือน Node.js
    let ticks = [];
    let inSync = false;
    function drainTicks() {
      while (alive && ticks.length) ticks.shift()();
    }
    const guard = (fn) => (...args) => {
      if (!alive) return;
      const outer = inSync;
      inSync = true;
      try {
        const r = fn(...args);
        if (!outer) drainTicks();
        return r;
      } catch (e) {
        crash(e);
      } finally {
        inSync = outer;
      }
    };
    function stop() {
      alive = false;
      timers.forEach((t) => { clearTimeout(t); clearInterval(t); });
      servers.clear();
      stopHooks.splice(0).forEach((fn) => fn());
    }
    function crash(e) {
      if (!alive) return;
      if (e instanceof ExitSignal) {
        ui.write("muted", "(โปรแกรมจบการทำงานด้วย process.exit รหัส " + e.message + ")");
      } else {
        ui.write("err", "❌ " + (e instanceof Error ? e.name + ": " + e.message : "Uncaught " + inspect(e)) + (e && e.code ? " (" + e.code + ")" : ""));
        ui.write("muted", "(โปรแกรมหยุดทำงาน เพราะไม่มีโค้ดส่วนใดจัดการ Error นี้)");
      }
      stop();
      ui.serverStopped();
    }

    const console_ = {};
    [["log", "log"], ["info", "log"], ["debug", "log"], ["warn", "warn"], ["error", "err"]].forEach(([name, kind]) => {
      console_[name] = (...args) => { if (alive) ui.write(kind, formatArgs(args)); };
    });
    console_.table = (rows) => { if (alive) ui.write("log", table(rows)); };
    const marks = {};
    console_.time = (label = "default") => { marks[label] = performance.now(); };
    console_.timeEnd = (label = "default") => { if (marks[label] !== undefined) console_.log(label + ": " + (performance.now() - marks[label]).toFixed(3) + "ms"); };

    const started = performance.now();
    const signals = new Emitter();
    const process_ = {
      // ค่าใน process.env เป็นข้อความเสมอ
      env: new Proxy({ PATH: "/usr/local/sbin:/usr/local/bin:/usr/sbin:/usr/bin:/sbin:/bin" }, { set: (o, k, v) => ((o[k] = String(v)), true) }),
      exitCode: undefined,
      memoryUsage: () => ({ rss: 48e6, heapTotal: 6e6, heapUsed: 4e6, external: 1e6, arrayBuffers: 1e4 }),
      stdout: { write: (t) => { if (alive) ui.write("log", String(t).replace(/\n$/, "")); return true; } },
      // อ่านไฟล์ .env โดยไม่ทับค่าที่มีอยู่แล้ว
      loadEnvFile(file = ".env") {
        let text;
        try { text = fs.readFileSync(file, "utf8"); } catch (e) { e.message = "ENOENT: no such file or directory, open '" + file + "'"; throw e; }
        text.split("\n").forEach((line) => {
          const m = /^\s*(?:export\s+)?([\w.]+)\s*=\s*(?:"([^"]*)"|'([^']*)'|([^#]*))/.exec(line);
          if (m && !(m[1] in process_.env)) process_.env[m[1]] = m[2] ?? m[3] ?? m[4].trim();
        });
      },
      argv: ["/usr/local/bin/node", "/app/server.js"],
      version: "v22.24.0",
      versions: { node: "22.24.0" },
      platform: "linux",
      pid: 1,
      cwd: () => "/app",
      uptime: () => (performance.now() - started) / 1000,
      exit: (code) => { throw new ExitSignal(String(code || 0)); },
      nextTick: (fn, ...a) => {
        if (inSync) ticks.push(() => fn(...a));
        else queueMicrotask(guard(() => fn(...a)));
      },
      on: (name, fn) => (signals.on(name, fn), process_),
      once: (name, fn) => (signals.once(name, fn), process_),
      // ส่งสัญญาณให้โปรแกรมเอง เช่น SIGTERM แบบที่ docker stop ส่งมา
      kill: (pid, signal = "SIGTERM") => {
        timers.add(setTimeout(guard(() => {
          if (signals.emit(signal, signal)) return;
          ui.write("muted", "(โปรแกรมถูกหยุดด้วย " + signal + " เพราะไม่มีโค้ดรับสัญญาณนี้)");
          stop();
          ui.serverStopped();
        }), 0));
        return true;
      },
    };

    function listen(handler, port, cb) {
      port = Number(port) || 3000;
      const server = new Emitter();
      // ไม่รับคำขอใหม่ แล้วรอคำขอที่ค้างอยู่ให้เสร็จก่อน
      server.close = (done) => {
        servers.delete(port);
        ui.serverStopped();
        const check = () => (active.get(handler) ? timers.add(setTimeout(check, 10)) : done && guard(done)());
        timers.add(setTimeout(check, 0));
        return server;
      };
      server.address = () => ({ address: "::", family: "IPv6", port });
      if (servers.has(port)) {
        timers.add(setTimeout(guard(() => { throw Object.assign(new Error("listen EADDRINUSE: address already in use :::" + port), { code: "EADDRINUSE" }); }), 0));
        return server;
      }
      servers.set(port, handler);
      timers.add(setTimeout(guard(() => { ui.serverStarted(port); if (cb) cb(); server.emit("listening"); }), 0));
      return server;
    }

    function request(port, method, path, headers, body) {
      return new Promise((resolve, reject) => {
        const handler = servers.get(port);
        if (!alive || !handler) return reject(Object.assign(new TypeError("fetch failed"), { code: "ECONNREFUSED" }));
        active.set(handler, (active.get(handler) || 0) + 1);
        dispatch(handler, method, path, { host: "localhost:" + port, ...headers }, body).finally(() => active.set(handler, active.get(handler) - 1)).then(resolve, reject);
      });
    }

    // ส่งคำขอเข้าฟังก์ชัน (req, res) โดยตรง
    function dispatch(handler, method, path, headers, body) {
      return new Promise((resolve, reject) => {
        const h = {};
        Object.entries(headers || {}).forEach(([k, v]) => (h[k.toLowerCase()] = String(v)));
        if (body) h["content-length"] = String(byteLength(body));
        const timeout = setTimeout(() => resolve(null), 5000);
        const req = new IncomingMessage(method, path, h, body || "");
        const res = new ServerResponse(method, (result) => { clearTimeout(timeout); resolve(result); });
        try {
          const r = handler(req, res);
          if (r && typeof r.then === "function") r.then(null, crash);
        } catch (e) {
          clearTimeout(timeout);
          crash(e);
          reject(Object.assign(new TypeError("fetch failed"), { code: "ECONNRESET" }));
        }
      });
    }

    async function fetch_(input, init) {
      init = init || {};
      const url = new URL(String(input));
      if (url.hostname !== "localhost" && url.hostname !== "127.0.0.1") throw new TypeError("fetch failed (กล่องนี้เรียกได้เฉพาะเซิร์ฟเวอร์ที่เปิดในกล่องเดียวกัน)");
      const headers = Object.fromEntries(new Headers(init.headers || {}).entries());
      if (typeof init.body === "string" && !headers["content-type"]) headers["content-type"] = "text/plain;charset=UTF-8";
      const r = await request(Number(url.port || 80), String(init.method || "GET").toUpperCase(), url.pathname + url.search, headers, init.body);
      if (!r) throw new TypeError("fetch failed (เซิร์ฟเวอร์ไม่ตอบกลับภายใน 5 วินาที)");
      return new Response(r.status === 204 || r.status === 304 ? null : r.body, { status: r.status, statusText: r.statusText, headers: r.headers.map(([k, v]) => [k, String(v)]) });
    }

    const env = { process: process_, console: console_, listen };
    const http = {
      STATUS_CODES: STATUS,
      createServer: (handler) => ({ listen: (port, ...rest) => listen((req, res) => handler(req, res), port, rest.find((x) => typeof x === "function")) }),
    };
    const fs = createFs(() => files, (f, text) => ui.fileChanged(f.replace(/^\/app\//, ""), text), (fn) => timers.add(setTimeout(guard(fn), 2)));
    const os = {
      EOL: "\n", platform: () => "linux", type: () => "Linux", arch: () => "x64", hostname: () => "score-api", release: () => "6.6.0", homedir: () => "/root", tmpdir: () => "/tmp",
      cpus: () => Array.from({ length: navigator.hardwareConcurrency || 4 }, () => ({ model: "cpu", speed: 0 })),
      totalmem: () => 8 * 1024 ** 3, freemem: () => 4 * 1024 ** 3, uptime: () => process_.uptime() + 3600,
    };
    const modules = { http: () => http, path: () => path, fs: () => fs, "fs/promises": () => fs.promises, os: () => os, buffer: () => ({ Buffer }), events: () => Object.assign(Emitter, { EventEmitter: Emitter }), express: () => createExpress(env), cors: () => cors, process: () => process_, crypto: () => crypto_, supertest: () => createSupertest(dispatch), jsonwebtoken: () => jwt_, "express-rate-limit": () => rateLimit_, bcryptjs: () => (loadBcrypt().catch(() => { if (alive) ui.write("err", "❌ โหลด bcryptjs ไม่สำเร็จ ตรวจการเชื่อมต่ออินเทอร์เน็ตแล้วกด Run ใหม่"); }), bcrypt_), pg: () => {
      ui.loadingDb();
      loadPg().then(() => ui.dbReady(), () => { if (alive) ui.write("err", "❌ โหลด PostgreSQL สำหรับหน้าเว็บไม่สำเร็จ ตรวจการเชื่อมต่ออินเทอร์เน็ตแล้วกด Run ใหม่"); });
      return createPg({
        sqlFiles: () => Object.entries(files).filter(([f]) => /^\/app\/db\/[^/]+\.sql$/.test(f)).sort(([a], [b]) => (a < b ? -1 : 1)),
        warn: (text) => { if (alive) ui.write("err", text); },
        onStop: (fn) => stopHooks.push(fn),
      });
    } };
    const cache = {};
    const paramNames = ["require", "module", "exports", "console", "process", "setTimeout", "setInterval", "setImmediate", "fetch", "Buffer", "__filename", "__dirname", "window", "document"];
    let testGlobals = {};   // describe, it, expect, vi เมื่อรันเทสต์
    const fileCache = {};
    let files = {};
    function notFound(name, hint) {
      return Object.assign(new Error("Cannot find module '" + name + "'" + (hint || "")), { code: "MODULE_NOT_FOUND" });
    }
    // โหลดไฟล์ในกล่องเดียวกันแบบ CommonJS (ทำงานครั้งเดียวแล้วจำผลไว้)
    function loadFile(file) {
      if (fileCache[file]) return fileCache[file].exports;
      const mod = (fileCache[file] = { exports: {}, id: file });
      if (file.endsWith(".json")) return (mod.exports = JSON.parse(files[file]));
      const dir = file.replace(/\/[^/]*$/, "");
      const req = (name) => {
        if (!/^\.{1,2}(\/|$)/.test(name)) return require_(name);
        const target = new URL(name, "file://" + dir + "/").pathname.replace(/\/$/, "");
        const hit = [target, target + ".js", target + ".json", target + "/index.js"].find((f) => f in files);
        if (!hit) throw notFound(name);
        return loadFile(hit);
      };
      const setT = (make) => (fn, ms, ...a) => { const id = make(guard(() => fn(...a)), ms); timers.add(id); return id; };
      const fn = new Function(...paramNames, ...Object.keys(testGlobals), files[file] + "\n"); // Syntax Error จะเกิดที่บรรทัดนี้ ก่อนเริ่มทำงาน
      fn(req, mod, mod.exports, console_, process_, setT((f, ms) => setTimeout(f, ms)), setT((f, ms) => setInterval(f, ms)), (f, ...a) => setT((g) => setTimeout(g, 0))(f, 0, ...a), fetch_, Buffer, file, dir, undefined, undefined, ...Object.values(testGlobals));
      return mod.exports;
    }

    function require_(name) {
      const key = String(name).replace(/^node:/, "");
      if (!modules[key]) throw notFound(name, " — หน้าเว็บนี้จำลองเฉพาะ express, cors, pg, bcryptjs, jsonwebtoken, express-rate-limit, supertest และโมดูล http, path, fs, os, events, crypto ของ Node.js โมดูลอื่นให้ทดลองในโปรเจกต์จริง");
      return cache[key] || (cache[key] = modules[key]());
    }

    return {
      stop,
      crash,
      request,
      isAlive: () => alive,
      run(code) {
        const list = splitFiles(code);
        files = Object.fromEntries(list);
        const tests = list.map(([f]) => f).filter((f) => f.endsWith(".test.js")).sort();
        if (tests.length) {
          const vitest = createVitest((kind, text) => { if (alive) ui.write(kind, text); }, () => alive);
          testGlobals = vitest.globals;
          process_.env.NODE_ENV = "test";
          // แต่ละไฟล์โหลดโมดูลใหม่ทั้งหมด แบบเดียวกับ Vitest
          vitest.runFiles(tests, (f) => { Object.keys(fileCache).forEach((k) => delete fileCache[k]); loadFile(f); }).catch(crash);
          return;
        }
        const main = list[list.length - 1][0];
        process_.argv[1] = main;
        guard(() => loadFile(main))();
      },
    };
  }

  // แบ่งโค้ดในกล่องเป็น [เส้นทางไฟล์, เนื้อหา] ตามบรรทัด // ===== ไฟล์: ชื่อไฟล์ =====
  function splitFiles(code) {
    const parts = code.split(/^\/\/ =+ ไฟล์: (\S+) =+[ \t]*$/m);
    if (parts.length === 1) return [["/app/server.js", code]];
    const list = [];
    for (let i = 1; i < parts.length; i += 2) list.push(["/app/" + parts[i], parts[i + 1].replace(/^\n/, "").replace(/\n*$/, "\n")]);
    return list;
  }

  function table(rows) {
    if (rows === null || typeof rows !== "object") return inspect(rows);
    const entries = Object.entries(rows);
    const cols = [];
    entries.forEach(([, r]) => r && typeof r === "object" ? Object.keys(r).forEach((k) => cols.includes(k) || cols.push(k)) : cols.includes("Values") || cols.push("Values"));
    const grid = [["(index)"].concat(cols)].concat(entries.map(([i, r]) => [i].concat(cols.map((c) => (r && typeof r === "object" ? (c in r ? inspect(r[c]) : "") : c === "Values" ? inspect(r) : "")))));
    const width = textWidth;
    const w = grid[0].map((_, c) => Math.max(...grid.map((r) => width(r[c]))) + 2);
    const line = (l, m, r) => l + w.map((n) => "─".repeat(n)).join(m) + r;
    const row = (r) => "│" + r.map((x, c) => " " + x + " ".repeat(w[c] - width(x) - 1)).join("│") + "│";
    return [line("┌", "┬", "┐"), row(grid[0]), line("├", "┼", "┤")].concat(grid.slice(1).map(row), [line("└", "┴", "┘")]).join("\n");
  }

  // // 📮 POST /api/students {"name":"มานี"} [Authorization: Bearer abc]
  function parsePresets(code) {
    const out = [];
    const re = /^\s*\/\/\s*📮\s*(GET|POST|PUT|PATCH|DELETE|OPTIONS)\s+(\S+)[ \t]*(.*)$/gm;
    let m;
    while ((m = re.exec(code))) {
      const headers = [];
      const body = m[3].replace(/\[([\w-]+:\s*[^\]]*)\]\s*$/, (_, h) => (headers.push(h), "")).trim();
      out.push({ method: m[1], path: m[2], body, headers: headers.join("\n") });
    }
    return out;
  }

  let active = null; // รอบการรันล่าสุดของทั้งหน้า ใช้รับ Error ของ Promise ที่ไม่มีใครจัดการ
  window.addEventListener("unhandledrejection", (ev) => {
    if (!active || !active.isAlive()) return;
    ev.preventDefault();
    active.crash(ev.reason);
  });

  windows.forEach((win) => {
    const pre = win.querySelector("pre");
    const header = win.querySelector(".code-header");
    const copyBtn = header.querySelector(".copy-icon-btn");
    const original = pre.textContent;
    pre.setAttribute("contenteditable", "true");
    pre.setAttribute("spellcheck", "false");

    const el = (tag, cls, text) => {
      const n = document.createElement(tag);
      if (cls) n.className = cls;
      if (text !== undefined) n.textContent = text;
      if (tag === "button") n.type = "button";
      return n;
    };
    const actions = el("div", "nr-actions");
    const resetBtn = el("button", "nr-reset", "↺ คืนค่าเดิม");
    const runBtn = el("button", "nr-run", "▶ Try it Yourself");
    runBtn.title = "รันโค้ดนี้แบบ Node.js ในหน้าเว็บ (แก้โค้ดก่อนแล้วรันได้)";
    header.appendChild(actions);
    actions.append(resetBtn, runBtn);
    if (copyBtn) actions.appendChild(copyBtn);

    const out = el("div", "nr-out");
    out.hidden = true;
    const client = el("div", "nr-client");
    client.hidden = true;
    const filesBox = el("div", "nr-files");
    filesBox.hidden = true;
    win.append(out, filesBox, client);

    let runtime = null;
    let port = 4000;

    let waiting = null; // ข้อความระหว่างรอผลแรก
    function write(kind, text) {
      out.hidden = false;
      if (waiting) waiting.remove();
      waiting = null;
      out.appendChild(el("div", "nr-line " + kind, text));
    }

    // ---------- ช่องส่งคำขอ ----------
    const presetsBox = el("div", "nr-presets");
    const form = el("form", "nr-form");
    const method = el("select");
    method.setAttribute("aria-label", "HTTP Method");
    METHODS.forEach((m) => method.appendChild(el("option", "", m)));
    const origin = el("span", "nr-origin");
    const pathInput = el("input");
    pathInput.setAttribute("aria-label", "เส้นทาง (Path)");
    const sendBtn = el("button", "", "Send");
    sendBtn.type = "submit";
    form.append(method, origin, pathInput, sendBtn);
    const fields = el("div", "nr-fields");
    const bodyLabel = el("label", "", "Body (JSON)");
    const bodyInput = el("textarea");
    bodyLabel.appendChild(bodyInput);
    const headLabel = el("label", "", "Headers (บรรทัดละหนึ่งรายการ เช่น Authorization: Bearer ...)");
    const headInput = el("textarea");
    headLabel.appendChild(headInput);
    [bodyInput, headInput].forEach((t) => (t.spellcheck = false));
    fields.append(bodyLabel, headLabel);
    const resBox = el("div", "nr-res");
    resBox.hidden = true;
    client.append(el("strong", "nr-h", "📮 ส่งคำขอไปยังเซิร์ฟเวอร์ (ใช้แบบเดียวกับ Postman)"), presetsBox, form, fields, resBox);

    let token = "";   // Token ล่าสุดที่เซิร์ฟเวอร์ออกให้ ใช้แทน {{token}}
    async function send() {
      const rt = runtime;
      if (!rt) return;
      const headers = {};
      headInput.value.split("\n").forEach((line) => {
        const i = line.indexOf(":");
        if (i > 0) headers[line.slice(0, i).trim()] = line.slice(i + 1).trim().replace(/\{\{token\}\}/g, (all) => token || all);
      });
      const hasBody = method.value !== "GET" && bodyInput.value.trim() !== "";
      if (hasBody && !Object.keys(headers).some((k) => k.toLowerCase() === "content-type")) headers["Content-Type"] = "application/json";
      let path = pathInput.value.trim() || "/";
      if (path[0] !== "/") path = "/" + path;
      const u = new URL("http://localhost:" + port + path);
      resBox.hidden = false;
      resBox.textContent = "";
      const t0 = performance.now();
      let r = null;
      let failed = "";
      try {
        r = await rt.request(port, method.value, u.pathname + u.search, headers, hasBody ? bodyInput.value : "");
        if (!r) failed = "⏳ เซิร์ฟเวอร์ไม่ตอบกลับภายใน 5 วินาที (ลืมเรียก res.json(), res.send() หรือ next() หรือไม่)";
      } catch (e) {
        failed = "❌ เชื่อมต่อไม่ได้: เซิร์ฟเวอร์ไม่ได้ทำงานแล้ว แก้โค้ดแล้วกดรันใหม่";
      }
      if (rt !== runtime) return;
      resBox.textContent = "";
      if (failed) return void resBox.appendChild(el("div", "nr-res-status bad", failed));
      const cls = r.status >= 400 ? " bad" : r.status >= 300 ? " redir" : "";
      resBox.appendChild(el("div", "nr-res-status" + cls, method.value + " " + path + "  →  " + r.status + " " + r.statusText + "   (" + Math.max(1, Math.round(performance.now() - t0)) + " ms)"));
      resBox.appendChild(el("div", "nr-res-headers", r.headers.map(([k, v]) => k + ": " + v).join("\n") || "(ไม่มี Header)"));
      let text = r.body;
      if (r.headers.some(([k, v]) => k.toLowerCase() === "content-type" && String(v).includes("json"))) {
        try {
          const data = JSON.parse(text);
          if (data && typeof data.token === "string") token = data.token;
          text = JSON.stringify(data, null, 2);
        } catch (e) { /* แสดงตามที่ได้รับ */ }
      }
      resBox.appendChild(el("div", "nr-res-body", text || "(ไม่มี Body)"));
    }
    form.addEventListener("submit", (ev) => { ev.preventDefault(); send(); });

    function fill(p) {
      method.value = p.method;
      pathInput.value = p.path;
      bodyInput.value = p.body;
      headInput.value = p.headers;
    }

    const ui = {
      write,
      serverStarted(p) {
        port = p;
        origin.textContent = "http://localhost:" + p;
        const list = parsePresets(pre.innerText);
        presetsBox.textContent = "";
        list.forEach((item) => {
          const b = el("button", "", item.method + " " + item.path + (item.body ? " " + item.body : "") + (item.headers ? " [" + item.headers + "]" : ""));
          b.addEventListener("click", () => { fill(item); send(); });
          presetsBox.appendChild(b);
        });
        fill(list[0] || { method: "GET", path: "/", body: "", headers: "" });
        client.hidden = false;
        if (list[0]) setTimeout(send, 0);
      },
      serverStopped() {},
      // ครั้งแรกต้องดาวน์โหลด PostgreSQL จึงบอกผู้เรียนว่ากำลังรอ
      loadingDb() {
        const line = el("div", "nr-db", "🐘 กำลังเปิด PostgreSQL ในหน้าเว็บ (ครั้งแรกใช้เวลาสักครู่)…");
        out.appendChild(line);
        this.dbReady = () => line.remove();
      },
      dbReady() {},
      // แสดงไฟล์ที่โปรแกรมเขียน คลิกเพื่อดูเนื้อหา
      fileChanged(name, text) {
        filesBox.hidden = false;
        if (!filesBox.firstChild) filesBox.appendChild(el("strong", "nr-h", "📁 ไฟล์ที่โปรแกรมเขียน (อยู่ในหน้านี้เท่านั้น หายเมื่อรันใหม่)"));
        let item = Array.from(filesBox.querySelectorAll("details")).find((d) => d.dataset.name === name);
        if (text === null) return void (item && item.remove());
        if (!item) {
          item = el("details");
          item.dataset.name = name;
          item.append(el("summary", "", name), el("div", "nr-file"));
          filesBox.appendChild(item);
        }
        item.lastChild.textContent = text;
      },
    };

    function stop() {
      if (runtime) runtime.stop();
      runtime = null;
      token = "";
      client.hidden = true;
      resBox.hidden = true;
      filesBox.hidden = true;
      filesBox.textContent = "";
    }

    runBtn.addEventListener("click", () => {
      stop();
      out.textContent = "";
      out.hidden = false;
      out.appendChild(el("span", "nr-title", "Terminal — จำลอง Node.js 22 ในหน้าเว็บ"));
      const rt = (runtime = active = createRuntime(ui));
      try {
        rt.run(pre.innerText);
      } catch (e) {
        rt.crash(e);
      }
      setTimeout(() => {
        if (rt === runtime && rt.isAlive() && client.hidden && out.querySelectorAll(".nr-line, .nr-db").length === 0) {
          write("muted", "(โค้ดทำงานแล้ว แต่ยังไม่มีข้อความจาก console.log)");
          waiting = out.lastChild;
        }
        if (rt === runtime && window.Notify) Notify.result(win, [out, filesBox, client]);
      }, 100);
    });
    const restore = () => {
      stop();
      pre.textContent = original;
      out.hidden = true;
      out.textContent = "";
    };
    resetBtn.addEventListener("click", () => {
      const changed = pre.innerText.trim() !== original.trim();
      if (window.Notify) Notify.reset(changed, restore); else restore();
    });
  });
})();
