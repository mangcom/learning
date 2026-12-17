// ตัวรันโค้ดฝั่งเซิร์ฟเวอร์ (Node.js + Express 5) ในหน้าบทเรียน ใช้กับกล่องโค้ดที่มีแอตทริบิวต์ data-run-node
// - รัน JavaScript แบบ CommonJS (require) เหมือนคำสั่ง node ไฟล์.js
// - จำลอง node:http และ Express 5 ในหน่วยความจำของหน้าเว็บ ไม่มีการเปิดพอร์ตจริง ข้อมูลเริ่มใหม่ทุกครั้งที่กดรัน
// - เมื่อโค้ดเรียก listen() จะมีช่อง "ส่งคำขอ" ให้ทดลองเรียก API แบบเดียวกับ Postman
// - บรรทัด // ===== ไฟล์: src/lib/grade.js ===== แบ่งกล่องเดียวเป็นหลายไฟล์ เรียกกันด้วย require("./lib/grade") ได้ ไฟล์สุดท้ายคือไฟล์ที่รัน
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
.nr-line.muted { color: #94a3b8; font-style: italic; }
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
  const METHODS = ["GET", "POST", "PUT", "PATCH", "DELETE"];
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
      is(type) { const t = this.headers["content-type"] || ""; return t.includes(type) ? type : false; },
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

    const readBody = (accept, parse) => () => function bodyParser(req, res, next) {
      if (!("body" in req)) req.body = undefined;
      const type = (req.headers["content-type"] || "").split(";")[0].trim();
      if (req.body !== undefined || !req._raw || !accept(type)) return next();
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
      if (req.method === "OPTIONS") {
        res.setHeader("Access-Control-Allow-Methods", "GET,HEAD,PUT,PATCH,POST,DELETE");
        res.statusCode = 204;
        return res.end();
      }
      next();
    };
  }

  class ExitSignal extends Error {}

  // ---------- หนึ่งรอบการรันของกล่องหนึ่งกล่อง ----------
  function createRuntime(ui) {
    const timers = new Set();
    const servers = new Map();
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
    const process_ = {
      env: { NODE_ENV: undefined },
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
      on: () => process_,
    };
    delete process_.env.NODE_ENV;

    function listen(handler, port, cb) {
      port = Number(port) || 3000;
      const server = new Emitter();
      server.close = (done) => { servers.delete(port); ui.serverStopped(); if (done) done(); };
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
        const h = { host: "localhost:" + port };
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
    const path = {
      sep: "/",
      join: (...p) => new URL("file:///" + p.join("/")).pathname.replace(/^\/(?=.)/, p[0] && p[0][0] === "/" ? "/" : "").replace(/\/{2,}/g, "/"),
      basename: (p, ext) => { const b = p.split("/").pop(); return ext && b.endsWith(ext) ? b.slice(0, -ext.length) : b; },
      extname: (p) => (/(?:[^/])(\.[^./]*)$/.exec(p) || ["", ""])[1],
      dirname: (p) => p.replace(/\/[^/]*$/, "") || "/",
    };
    const modules = { http: () => http, path: () => path, express: () => createExpress(env), cors: () => cors, process: () => process_ };
    const cache = {};
    const paramNames = ["require", "module", "exports", "console", "process", "setTimeout", "setInterval", "setImmediate", "fetch", "__filename", "__dirname", "window", "document"];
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
      const fn = new Function(...paramNames, files[file] + "\n"); // Syntax Error จะเกิดที่บรรทัดนี้ ก่อนเริ่มทำงาน
      fn(req, mod, mod.exports, console_, process_, setT((f, ms) => setTimeout(f, ms)), setT((f, ms) => setInterval(f, ms)), (f, ...a) => setT((g) => setTimeout(g, 0))(f, 0, ...a), fetch_, file, dir, undefined, undefined);
      return mod.exports;
    }

    function require_(name) {
      const key = String(name).replace(/^node:/, "");
      if (!modules[key]) throw notFound(name, " — หน้าเว็บนี้จำลองเฉพาะ express, cors, node:http และ node:path โมดูลอื่นให้ทดลองในโปรเจกต์จริง");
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
    for (let i = 1; i < parts.length; i += 2) list.push(["/app/" + parts[i], parts[i + 1]]);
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
    const re = /^\s*\/\/\s*📮\s*(GET|POST|PUT|PATCH|DELETE)\s+(\S+)[ \t]*(.*)$/gm;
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
    win.append(out, client);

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

    async function send() {
      const rt = runtime;
      if (!rt) return;
      const headers = {};
      headInput.value.split("\n").forEach((line) => {
        const i = line.indexOf(":");
        if (i > 0) headers[line.slice(0, i).trim()] = line.slice(i + 1).trim();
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
        try { text = JSON.stringify(JSON.parse(text), null, 2); } catch (e) { /* แสดงตามที่ได้รับ */ }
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
          const b = el("button", "", item.method + " " + item.path + (item.body ? " " + item.body : ""));
          b.addEventListener("click", () => { fill(item); send(); });
          presetsBox.appendChild(b);
        });
        fill(list[0] || { method: "GET", path: "/", body: "", headers: "" });
        client.hidden = false;
        if (list[0]) setTimeout(send, 0);
      },
      serverStopped() {},
    };

    function stop() {
      if (runtime) runtime.stop();
      runtime = null;
      client.hidden = true;
      resBox.hidden = true;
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
        if (rt === runtime && rt.isAlive() && client.hidden && out.querySelectorAll(".nr-line").length === 0) {
          write("muted", "(โค้ดทำงานแล้ว แต่ยังไม่มีข้อความจาก console.log)");
          waiting = out.lastChild;
        }
      }, 100);
    });
    resetBtn.addEventListener("click", () => {
      stop();
      pre.textContent = original;
      out.hidden = true;
      out.textContent = "";
    });
  });
})();
