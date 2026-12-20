// ตัวรันโค้ด TypeScript ในหน้าบทเรียน ใช้กับกล่องโค้ดที่มีแอตทริบิวต์ data-run-ts
// - "▶ ตรวจ Type แล้วรัน" ตรวจชนิดข้อมูลด้วย TypeScript จริงก่อน ถ้ามี Error จะไม่รัน (คล้าย tsc)
// - "⚡ รันแบบ tsx" ตัด Type ทิ้งแล้วรันทันทีโดยไม่ตรวจ (คล้าย tsx และ node)
// - data-run-ts="react" = โค้ด React (TSX): ตรวจ Type ด้วย @types/react และ lib.dom แล้วแสดงคอมโพเนนต์ที่ export default
//   ในกรอบ "หน้าจอ" ด้วย React 19 ตัวจริง (โหมดพัฒนา + StrictMode เหมือน next dev)
(function () {
  const windows = Array.from(document.querySelectorAll(".code-window[data-run-ts]"));
  if (windows.length === 0) return;

  // TypeScript 7 ไม่มี JavaScript API แล้ว จึงใช้ 6.0.3 (เวอร์ชันสุดท้ายที่ทำงานในเบราว์เซอร์ได้ กฎการตรวจ Type เหมือนกัน)
  const TS_URL = "https://cdn.jsdelivr.net/npm/typescript@6.0.3/lib/typescript.js";
  const TS_INTEGRITY = "sha384-hLq9xq2/tlk0vqCTYY2KECZxYi9UuHw/GLg6biud4KQQhLlq4x/OouQB+CusnUN3";
  const VENDOR = new URL("../vendor/", document.currentScript.src).href;
  const LIB_URL = VENDOR + "typescript-6.0.3-lib-es2020.json";
  // ไฟล์ของโหมด React: นิยาม Type (lib.dom + @types/react + csstype) และ React 19 แบบรวมไฟล์ (react + react-dom/client)
  const REACT_TYPES_URL = VENDOR + "react-19.3-types.json";
  const REACT_URL = VENDOR + "react-19.3.0.development.js";

  const GLOBALS =
    "interface Console { log(...data: any[]): void; info(...data: any[]): void; warn(...data: any[]): void; error(...data: any[]): void; table(data?: any): void; }\n" +
    "declare var console: Console;\n" +
    "declare function setTimeout(handler: (...args: any[]) => void, timeout?: number, ...args: any[]): number;\n" +
    "declare function clearTimeout(id: number | undefined): void;\n";

  const style = document.createElement("style");
  style.textContent = `
.run-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; justify-content: flex-end; }
.run-btn, .run-fast-btn { color: #fff; border: 0; border-radius: 6px; padding: 5px 12px; font-size: 0.8rem; font-weight: 700; cursor: pointer; font-family: inherit; }
.run-btn { background: #2563eb; }
.run-btn:hover { background: #1d4ed8; }
.run-fast-btn { background: #7c3aed; }
.run-fast-btn:hover { background: #6d28d9; }
.run-btn:disabled, .run-fast-btn:disabled { opacity: 0.6; cursor: wait; }
.reset-btn { background: transparent; color: #a3a3a3; border: 1px solid #404040; border-radius: 6px; padding: 4px 10px; font-size: 0.75rem; cursor: pointer; font-family: inherit; }
.reset-btn:hover { color: #fff; border-color: #737373; }
.code-window[data-run-ts] pre[contenteditable]:focus { outline: 2px solid #3b82f6; outline-offset: -2px; }
.run-output { background: #0b1120; border-top: 2px solid #2563eb; padding: 12px 16px; font-family: Consolas, "Courier New", monospace; font-size: 0.85rem; color: #e2e8f0; white-space: pre-wrap; word-break: break-word; }
.run-output .run-title { display: block; font-family: Sarabun, sans-serif; font-size: 0.75rem; font-weight: 700; margin-bottom: 6px; color: #93c5fd; }
.run-line::before { content: "› "; color: #64748b; }
.run-line.err { color: #fca5a5; }
.run-line.warn { color: #fde68a; }
.run-line.ok { color: #86efac; }
.run-line.net { color: #67e8f9; }
.run-line.net::before, .run-line.net-err::before { content: ""; }
.run-line.net-err { color: #fda4af; }
.run-line.muted { color: #94a3b8; font-style: italic; }
.run-line.type-err { color: #fca5a5; }
.run-line.type-err::before { content: "✖ "; color: #f87171; }
.run-preview-wrap { background: #e2e8f0; border-top: 2px solid #2563eb; padding: 10px 14px 14px; }
.run-preview-label { font-family: Sarabun, sans-serif; font-size: 0.75rem; font-weight: 700; color: #1e3a8a; margin-bottom: 6px; display: flex; justify-content: space-between; gap: 8px; flex-wrap: wrap; }
.run-preview-label span:last-child { font-weight: 400; color: #475569; }
.run-preview { background: #fff; color: #0f172a; border: 1px solid #cbd5e1; border-radius: 8px; padding: 14px; font-family: Sarabun, sans-serif; font-size: 1rem; line-height: 1.6; white-space: normal; overflow-x: auto; }
.run-preview button { font-family: inherit; font-size: 0.95rem; padding: 4px 12px; border: 1px solid #94a3b8; border-radius: 6px; background: #f8fafc; color: #0f172a; cursor: pointer; margin: 2px 4px 2px 0; }
.run-preview button:hover { background: #e2e8f0; }
.run-preview button:disabled { opacity: 0.5; cursor: not-allowed; }
.run-preview input, .run-preview select, .run-preview textarea { font-family: inherit; font-size: 0.95rem; padding: 4px 8px; border: 1px solid #94a3b8; border-radius: 6px; margin: 2px 4px 2px 0; }
.run-preview input[type=range], .run-preview input[type=checkbox] { padding: 0; }
.run-preview ul, .run-preview ol { margin: 6px 0 6px 22px; }
.run-preview h1, .run-preview h2, .run-preview h3 { margin: 4px 0 8px; line-height: 1.3; }
.run-preview p { margin: 4px 0; }
`;
  document.head.appendChild(style);

  let loading = null;
  let reactLoading = null;
  const libCache = {};

  function loadScript(src, integrity) {
    return new Promise((resolve, reject) => {
      const script = document.createElement("script");
      script.src = src;
      if (integrity) {
        script.integrity = integrity;
        script.crossOrigin = "anonymous";
      }
      script.onload = resolve;
      script.onerror = () => reject(new Error("โหลดไฟล์ " + src.split("/").pop() + " ไม่สำเร็จ (ตรวจการเชื่อมต่ออินเทอร์เน็ต)"));
      document.head.appendChild(script);
    });
  }

  function fetchJson(url, label) {
    return fetch(url).then((res) => {
      if (!res.ok) throw new Error("โหลด" + label + "ไม่สำเร็จ");
      return res.json();
    });
  }

  function loadTypeScript() {
    if (loading) return loading;
    loading = Promise.all([
      window.ts ? Promise.resolve() : loadScript(TS_URL, TS_INTEGRITY),
      fetchJson(LIB_URL, "ไฟล์นิยาม Type มาตรฐาน (lib)"),
    ]).then(([, lib]) => lib.files);
    loading.catch(() => (loading = null));
    return loading;
  }

  // นิยาม Type ของ DOM (fetch, Response, localStorage) และ React โหลดครั้งแรกเท่านั้น
  let typesLoading = null;
  function loadTypes() {
    if (typesLoading) return typesLoading;
    typesLoading = fetchJson(REACT_TYPES_URL, "ไฟล์นิยาม Type ของ DOM และ React ").then((types) => types.files);
    typesLoading.catch(() => (typesLoading = null));
    return typesLoading;
  }

  // โหมด React: โหลดนิยาม Type และตัว React เพิ่ม (ครั้งแรกเท่านั้น)
  function loadReact() {
    if (reactLoading) return reactLoading;
    reactLoading = Promise.all([loadTypes(), window.LessonReact ? Promise.resolve() : loadScript(REACT_URL)]).then(([files]) => files);
    reactLoading.catch(() => (reactLoading = null));
    return reactLoading;
  }

  // reactFiles = นิยาม Type เพิ่มเติม (DOM + React) ส่งมาเมื่อเป็นโหมด React หรือกล่องที่ใช้ API จำลอง
  function check(ts, libFiles, code, reactFiles, isReact) {
    const withDom = !!reactFiles;
    const FILE = isReact ? "lesson.tsx" : "lesson.ts";
    const options = {
      target: ts.ScriptTarget.ES2020,
      module: ts.ModuleKind.ESNext,
      moduleDetection: ts.ModuleDetectionKind.Force,
      strict: true,
      noEmit: true,
      lib: withDom ? ["lib.es2020.d.ts", "lib.dom.d.ts", "lib.dom.iterable.d.ts"] : ["lib.es2020.d.ts"],
      types: [],
    };
    if (isReact) {
      options.jsx = ts.JsxEmit.ReactJSX;
      options.moduleResolution = ts.ModuleResolutionKind.Bundler;
      options.esModuleInterop = true;
    }
    const allLibs = withDom ? Object.assign({}, libFiles, reactFiles) : libFiles;
    const norm = (name) => name.replace(/^\/(?=lesson\.|globals\.)/, "");
    const textOf = (name) => {
      const n = norm(name);
      if (n === FILE) return code;
      if (n === "globals.d.ts" && !withDom) return GLOBALS;
      if (withDom && reactFiles[name] !== undefined) return reactFiles[name];
      if (name.indexOf("/node_modules/") !== -1) return undefined;
      return allLibs[name.split("/").pop()];
    };
    const host = {
      getSourceFile: (name, languageVersion) => {
        const n = norm(name);
        if (n !== FILE && n !== "globals.d.ts") {
          const text = textOf(name);
          if (text === undefined) return undefined;
          const key = name.indexOf("/node_modules/") !== -1 ? name : name.split("/").pop();
          if (!libCache[key]) libCache[key] = ts.createSourceFile(key, text, languageVersion);
          return libCache[key];
        }
        const text = textOf(name);
        return text === undefined ? undefined : ts.createSourceFile(n, text, languageVersion);
      },
      getDefaultLibFileName: () => "lib.es2020.d.ts",
      getDefaultLibLocation: () => "/",
      writeFile: () => {},
      getCurrentDirectory: () => "/",
      getDirectories: () => [],
      directoryExists: (dir) => {
        if (!withDom) return true;
        const d = dir.replace(/\/$/, "") + "/";
        if (d === "/" ) return true;
        return Object.keys(reactFiles).some((k) => k.indexOf(d) === 0);
      },
      fileExists: (name) => textOf(name) !== undefined,
      readFile: (name) => textOf(name),
      realpath: (name) => name,
      getCanonicalFileName: (name) => name,
      useCaseSensitiveFileNames: () => true,
      getNewLine: () => "\n",
    };
    const roots = withDom ? [FILE] : [FILE, "globals.d.ts"];
    const program = ts.createProgram(roots, options, host);
    return ts.getPreEmitDiagnostics(program).map((d) => ({
      line: d.file && d.start !== undefined ? d.file.getLineAndCharacterOfPosition(d.start).line + 1 : null,
      code: d.code,
      message: ts.flattenDiagnosticMessageText(d.messageText, " "),
    }));
  }

  function transpile(ts, code, isReact) {
    if (isReact) {
      return ts.transpileModule(code, {
        fileName: "lesson.tsx",
        compilerOptions: {
          target: ts.ScriptTarget.ES2020,
          module: ts.ModuleKind.CommonJS,
          jsx: ts.JsxEmit.ReactJSX,
          esModuleInterop: true,
        },
      }).outputText;
    }
    return ts
      .transpileModule(code, {
        compilerOptions: { target: ts.ScriptTarget.ES2020, module: ts.ModuleKind.ESNext, moduleDetection: ts.ModuleDetectionKind.Force },
      })
      .outputText.replace(/^export \{\};?\s*$/m, "");
  }

  function format(value) {
    if (typeof value === "string") return value;
    if (value === undefined) return "undefined";
    if (value instanceof Error) return value.name + ": " + value.message;
    if (typeof value === "function") return "ƒ " + (value.name || "anonymous") + "()";
    if (typeof Response !== "undefined" && value instanceof Response) return "Response { status: " + value.status + ", ok: " + value.ok + ', statusText: "' + value.statusText + '" }';
    if (typeof Headers !== "undefined" && value instanceof Headers) return "Headers " + JSON.stringify(Object.fromEntries(value.entries()));
    if (value && typeof value === "object" && value.$$typeof) return "<" + ((value.type && (value.type.name || value.type)) || "element") + " /> (React Element)";
    try {
      return JSON.stringify(value);
    } catch (e) {
      return String(value);
    }
  }

  // รองรับรูปแบบ console.log("ค่า %s", x) ที่ React ใช้ในข้อความเตือน
  function formatArgs(args) {
    if (typeof args[0] === "string" && /%[sdioOfc]/.test(args[0])) {
      let i = 1;
      const first = args[0].replace(/%[sdioOfc]/g, (m) => {
        if (i >= args.length) return m;
        const v = args[i++];
        return m === "%c" ? "" : format(v);
      });
      return [first].concat(args.slice(i).map(format)).join(" ").trim();
    }
    return args.map(format).join(" ");
  }


  // ===== API จำลอง (กล่องที่มีแอตทริบิวต์ data-mock-api) =====
  // ทำงานเหมือน Score API ในปฏิบัติการหน่วยที่ 6 (Express + MySQL + JWT) ทุกเส้นทางและทุกข้อความ
  // แต่เก็บข้อมูลในหน่วยความจำของหน้าเว็บ และเริ่มข้อมูลใหม่ทุกครั้งที่กดรัน
  const API_ORIGIN = "http://localhost:4000";
  const STATUS_TEXT = { 200: "OK", 201: "Created", 204: "No Content", 400: "Bad Request", 401: "Unauthorized", 403: "Forbidden", 404: "Not Found", 409: "Conflict" };

  function b64url(text) {
    const bytes = new TextEncoder().encode(text);
    let bin = "";
    bytes.forEach((b) => (bin += String.fromCharCode(b)));
    return btoa(bin).replace(/=+$/, "").replace(/\+/g, "-").replace(/\//g, "_");
  }
  function fromB64url(part) {
    const bin = atob(part.replace(/-/g, "+").replace(/_/g, "/"));
    return new TextDecoder().decode(Uint8Array.from(bin, (c) => c.charCodeAt(0)));
  }
  // ลายเซ็นจำลอง (เซิร์ฟเวอร์จริงใช้ HMAC-SHA256 กับ JWT_SECRET) แก้ Payload แล้วลายเซ็นจะไม่ตรง
  function fakeSign(data) {
    let h1 = 0x811c9dc5, h2 = 0x01000193;
    for (let i = 0; i < data.length; i++) {
      h1 = Math.imul(h1 ^ data.charCodeAt(i), 16777619) >>> 0;
      h2 = Math.imul(h2 + data.charCodeAt(i), 2246822519) >>> 0;
    }
    return b64url(h1.toString(16).padStart(8, "0") + h2.toString(16).padStart(8, "0") + "lesson-secret");
  }

  function createMockApi(log) {
    const users = [{ id: 1, username: "teacher", password: "password123", name: "ครูสมศรี สอนดี", role: "teacher" }];
    const students = [
      { id: 1, name: "สมชาย ใจดี", score: 85 },
      { id: 2, name: "สมหญิง รักเรียน", score: 92 },
      { id: 3, name: "สมศักดิ์ ตั้งใจ", score: 47 },
      { id: 4, name: "มานี มีนา", score: 68 },
      { id: 5, name: "ปิติ ชูใจ", score: 76 },
      { id: 6, name: "วีระ กล้าหาญ", score: 58 },
    ];
    let nextStudentId = 7;
    const publicUser = (u) => ({ id: u.id, username: u.username, name: u.name, role: u.role });

    function signToken(u) {
      const now = Math.floor(Date.now() / 1000);
      const head = b64url(JSON.stringify({ alg: "HS256", typ: "JWT" }));
      const body = b64url(JSON.stringify({ sub: u.id, username: u.username, name: u.name, role: u.role, iat: now, exp: now + 3600 }));
      return head + "." + body + "." + fakeSign(head + "." + body);
    }
    function verify(token) {
      const parts = String(token).split(".");
      if (parts.length !== 3 || fakeSign(parts[0] + "." + parts[1]) !== parts[2]) return null;
      try {
        const payload = JSON.parse(fromB64url(parts[1]));
        return payload.exp * 1000 > Date.now() ? payload : null;
      } catch (e) {
        return null;
      }
    }
    function validateStudent(body) {
      const errors = {};
      if (typeof body.name !== "string" || body.name.trim() === "") errors.name = "กรุณากรอกชื่อ";
      if (typeof body.score !== "number" || !Number.isInteger(body.score) || body.score < 0 || body.score > 100) errors.score = "คะแนนต้องเป็นจำนวนเต็ม 0–100";
      return errors;
    }

    function handle(method, url, headers, rawBody) {
      const path = url.pathname;
      const json = (status, data) => ({ status, data });
      let body;
      const type = headers.get("content-type") || "";
      if (rawBody != null && rawBody !== "" && type.indexOf("application/json") !== -1) {
        try {
          body = JSON.parse(rawBody);
        } catch (e) {
          return json(400, { message: "รูปแบบ JSON ไม่ถูกต้อง" });
        }
      }
      body = body && typeof body === "object" ? body : {};
      const auth = () => {
        const h = headers.get("authorization") || "";
        if (h.indexOf("Bearer ") !== 0) return json(401, { message: "กรุณาเข้าสู่ระบบ (ไม่พบ Token)" });
        const user = verify(h.slice(7));
        if (!user) return json(401, { message: "Token ไม่ถูกต้องหรือหมดอายุ กรุณาเข้าสู่ระบบใหม่" });
        return user;
      };

      if (method === "GET" && path === "/api/health") return json(200, { status: "ok" });
      if (method === "POST" && path === "/api/login") {
        const u = users.find((x) => x.username === body.username);
        if (!u || u.password !== body.password) return json(401, { message: "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง" });
        return json(200, { token: signToken(u), user: publicUser(u) });
      }
      if (method === "POST" && path === "/api/register") {
        const errors = {};
        if (typeof body.username !== "string" || !/^[a-z0-9_]{4,20}$/.test(body.username)) errors.username = "ใช้ a-z, 0-9 หรือ _ ยาว 4–20 ตัว";
        if (typeof body.password !== "string" || body.password.length < 8) errors.password = "อย่างน้อย 8 ตัวอักษร";
        if (typeof body.name !== "string" || body.name.trim() === "") errors.name = "กรุณากรอกชื่อ";
        if (Object.keys(errors).length > 0) return json(400, { message: "ข้อมูลไม่ถูกต้อง", errors });
        if (users.some((x) => x.username === body.username)) return json(409, { message: "ชื่อผู้ใช้นี้ถูกใช้แล้ว" });
        const u = { id: users.length + 1, username: body.username, password: body.password, name: body.name.trim(), role: "student" };
        users.push(u);
        return json(201, { user: publicUser(u) });
      }
      if (method === "GET" && path === "/api/profile") {
        const who = auth();
        if (who.status) return who;
        const u = users.find((x) => x.id === who.sub);
        return u ? json(200, { user: publicUser(u) }) : json(404, { message: "ไม่พบผู้ใช้" });
      }
      const m = path.match(/^\/api\/students(?:\/([^/]+))?\/?$/);
      if (m) {
        const id = m[1];
        if (method === "GET" && id === undefined) {
          const q = (url.searchParams.get("q") || "").trim();
          return json(200, students.filter((x) => x.name.indexOf(q) !== -1).map((x) => Object.assign({}, x)));
        }
        if (method === "GET") {
          const found = students.find((x) => String(x.id) === id);
          return found ? json(200, Object.assign({}, found)) : json(404, { message: "ไม่พบนักศึกษารหัส " + id });
        }
        if (["POST", "PUT", "DELETE"].indexOf(method) !== -1) {
          const who = auth();
          if (who.status) return who;
          if (who.role !== "teacher") return json(403, { message: "สิทธิ์ไม่เพียงพอ (เฉพาะครูเท่านั้น)" });
          if (method === "POST" && id === undefined) {
            const errors = validateStudent(body);
            if (Object.keys(errors).length > 0) return json(400, { message: "ข้อมูลไม่ถูกต้อง", errors });
            const created = { id: nextStudentId++, name: body.name.trim(), score: body.score };
            students.push(created);
            return json(201, Object.assign({}, created));
          }
          if (id !== undefined) {
            const index = students.findIndex((x) => String(x.id) === id);
            if (method === "PUT") {
              const errors = validateStudent(body);
              if (Object.keys(errors).length > 0) return json(400, { message: "ข้อมูลไม่ถูกต้อง", errors });
              if (index === -1) return json(404, { message: "ไม่พบนักศึกษารหัส " + id });
              students[index] = { id: Number(id), name: body.name.trim(), score: body.score };
              return json(200, Object.assign({}, students[index]));
            }
            if (method === "DELETE") {
              if (index === -1) return json(404, { message: "ไม่พบนักศึกษารหัส " + id });
              students.splice(index, 1);
              return json(204, null);
            }
          }
        }
      }
      return json(404, { message: "ไม่พบเส้นทาง " + method + " " + path });
    }

    // fetch จำลอง: รับพารามิเตอร์แบบเดียวกับ fetch จริง และคืน Response จริงของเบราว์เซอร์
    return function fetch(input, init) {
      init = init || {};
      const req = typeof input === "object" && input !== null && "url" in input && !(input instanceof URL) ? input : null;
      const method = String(init.method || (req && req.method) || "GET").toUpperCase();
      const signal = init.signal || (req && req.signal);
      let url;
      try {
        url = new URL(req ? req.url : String(input), API_ORIGIN + "/");
      } catch (e) {
        return Promise.reject(new TypeError("Failed to fetch"));
      }
      const headers = new Headers((req && req.headers) || undefined);
      new Headers(init.headers || undefined).forEach((v, k) => headers.set(k, v));
      const bodyPromise = init.body != null ? Promise.resolve(String(init.body)) : req ? req.text() : Promise.resolve(null);
      const started = Date.now();
      return new Promise((resolve, reject) => {
        const abortError = () => new DOMException("signal is aborted without reason", "AbortError");
        if (signal && signal.aborted) return reject(abortError());
        const timer = setTimeout(async () => {
          if (signal) signal.removeEventListener("abort", onAbort);
          if (url.origin !== API_ORIGIN) {
            log("net-err", "🌐 " + method + " " + url.href + " → เชื่อมต่อไม่ได้ (API จำลองอยู่ที่ " + API_ORIGIN + " เท่านั้น)");
            return reject(new TypeError("Failed to fetch"));
          }
          const result = handle(method, url, headers, await bodyPromise);
          log(result.status < 400 ? "net" : "net-err", "🌐 " + method + " " + url.pathname + url.search + " → " + result.status + " " + STATUS_TEXT[result.status] + " (" + (Date.now() - started) + " ms)");
          const init2 = { status: result.status, statusText: STATUS_TEXT[result.status] };
          if (result.status === 204) return resolve(new Response(null, init2));
          init2.headers = { "Content-Type": "application/json; charset=utf-8" };
          resolve(new Response(JSON.stringify(result.data), init2));
        }, 300);
        function onAbort() {
          clearTimeout(timer);
          log("net-err", "🌐 " + method + " " + url.pathname + url.search + " → ยกเลิกแล้ว (AbortController)");
          reject(abortError());
        }
        if (signal) signal.addEventListener("abort", onAbort, { once: true });
      });
    };
  }

  const AsyncFunction = Object.getPrototypeOf(async function () {}).constructor;

  // ข้อความเตือนของ React (console.error/warn ของจริง) ส่งไปแสดงในกล่องที่ใช้งานล่าสุดด้วย
  let activeWrite = null;
  const stoppers = new Map(); // write ของแต่ละกล่อง → ฟังก์ชันหยุดแสดงผลของกล่องนั้น
  let lastWarning = "";
  ["error", "warn"].forEach((level) => {
    const original = console[level].bind(console);
    console[level] = (...args) => {
      original(...args);
      const text = formatArgs(args);
      // Effect ที่เรียก setState วนไม่รู้จบ: หยุดคอมโพเนนต์ของกล่องที่กำลัง Render ถี่ผิดปกติ ไม่ให้เบราว์เซอร์ค้าง
      if (/Maximum update depth exceeded/.test(text)) {
        let stopped = false;
        stoppers.forEach((stop) => (stopped = stop(text) || stopped));
        if (stopped) return;
      }
      if (!activeWrite || !/react|key|hook|render|component|update|act\(|Maximum/i.test(text)) return;
      if (text === lastWarning) return; // ไม่แสดงข้อความเดิมซ้ำติดกัน
      lastWarning = text;
      activeWrite(level === "error" ? "err" : "warn", "⚠ React: " + text);
    };
  });

  windows.forEach((win) => {
    const isReact = win.getAttribute("data-run-ts") === "react";
    const useApi = win.hasAttribute("data-mock-api");
    const pre = win.querySelector("pre");
    const header = win.querySelector(".code-header");
    const copyBtn = header.querySelector(".copy-icon-btn");
    const original = pre.textContent;
    pre.setAttribute("contenteditable", "true");
    pre.setAttribute("spellcheck", "false");

    const actions = document.createElement("div");
    actions.className = "run-actions";
    const resetBtn = document.createElement("button");
    resetBtn.type = "button";
    resetBtn.className = "reset-btn";
    resetBtn.textContent = "↺ คืนค่าเดิม";
    const fastBtn = document.createElement("button");
    fastBtn.type = "button";
    fastBtn.className = "run-fast-btn";
    fastBtn.textContent = "⚡ รันแบบ tsx";
    fastBtn.title = "ตัด Type ทิ้งแล้วรันทันที ไม่ตรวจ Type (เหมือน tsx และ node)";
    const runBtn = document.createElement("button");
    runBtn.type = "button";
    runBtn.className = "run-btn";
    runBtn.textContent = "▶ ตรวจ Type แล้วรัน";
    runBtn.title = isReact ? "ตรวจ Type ก่อน ถ้ามี Error จะไม่แสดงผล (เหมือน tsc และ next build)" : "ตรวจ Type ก่อน ถ้ามี Error จะไม่รัน (เหมือน tsc)";
    header.appendChild(actions);
    actions.append(resetBtn, fastBtn, runBtn);
    if (copyBtn) actions.appendChild(copyBtn);

    let previewWrap = null;
    let preview = null;
    let root = null;
    let commits = []; // เวลาที่ React Commit ล่าสุดของกล่องนี้ (ใช้ตรวจการ Render วนไม่รู้จบ)
    if (isReact) {
      previewWrap = document.createElement("div");
      previewWrap.className = "run-preview-wrap";
      previewWrap.hidden = true;
      const label = document.createElement("div");
      label.className = "run-preview-label";
      const l1 = document.createElement("span");
      l1.textContent = "🖥 หน้าจอ (Preview) — คลิกและพิมพ์ได้จริง";
      const l2 = document.createElement("span");
      l2.textContent = "React 19 โหมดพัฒนา + StrictMode";
      label.append(l1, l2);
      preview = document.createElement("div");
      preview.className = "run-preview";
      previewWrap.append(label, preview);
      win.appendChild(previewWrap);
    }

    const output = document.createElement("div");
    output.className = "run-output";
    output.hidden = true;
    win.appendChild(output);

    function write(kind, text) {
      output.hidden = false;
      // ข้อความแรกที่เกิดขึ้นจริง (เช่น หลังคลิกในหน้าจอ) แทนที่ข้อความ "ยังไม่มีข้อความ"
      const placeholder = output.querySelector(".run-line.placeholder");
      if (placeholder && !kind.includes("placeholder")) placeholder.remove();
      const line = document.createElement("div");
      line.className = "run-line " + kind;
      line.textContent = text;
      output.appendChild(line);
    }

    function title(text) {
      const el = document.createElement("span");
      el.className = "run-title";
      el.textContent = text;
      output.appendChild(el);
    }

    const fakeConsole = {
      log: (...args) => write("log", formatArgs(args)),
      info: (...args) => write("log", formatArgs(args)),
      warn: (...args) => write("warn", formatArgs(args)),
      error: (...args) => write("err", formatArgs(args)),
      table: (data) => write("log", format(data)),
    };

    if (isReact) {
      // ข้อความเตือนของ React ที่เกิดภายหลัง (เช่น ตอนคลิกปุ่ม) ให้แสดงในกล่องที่ผู้เรียนกำลังใช้
      ["pointerdown", "focusin", "keydown"].forEach((ev) => previewWrap.addEventListener(ev, () => (activeWrite = write)));
      stoppers.set(write, (text) => {
        const now = Date.now();
        if (!root || commits.length < 50 || now - commits[0] > 15000) return false; // 50 Commit ภายใน 15 วินาที = วนไม่รู้จบ
        write("err", "⚠ React: " + text);
        const r = root;
        root = null;
        setTimeout(() => {
          try {
            r.unmount();
          } catch (e) {
            /* ไม่มีอะไรต้องทำ */
          }
          preview.textContent = "";
          write("muted", "⏹ หยุดแสดงผลคอมโพเนนต์นี้อัตโนมัติ เพราะ State ถูกเปลี่ยนวนไม่รู้จบ — แก้โค้ดแล้วกดรันใหม่");
        }, 0);
        return true;
      });
    }

    function unmount() {
      if (root) {
        const r = root;
        root = null;
        try {
          r.unmount();
        } catch (e) {
          /* ไม่มีอะไรต้องทำ */
        }
      }
      if (previewWrap) previewWrap.hidden = true;
    }

    function mount(exportsObj) {
      const lib = window.LessonReact;
      const Component = exportsObj.default || exportsObj.App;
      if (typeof Component !== "function") {
        write("err", "❌ ไม่พบคอมโพเนนต์ที่จะแสดง: ให้มี export default function ชื่อคอมโพเนนต์() { ... }");
        return;
      }
      previewWrap.hidden = false;
      preview.textContent = "";
      root = lib.ReactDOMClient.createRoot(preview, {
        onUncaughtError: (error) => write("err", "❌ " + format(error) + " (คอมโพเนนต์หยุดแสดงผล)"),
        onCaughtError: (error) => write("err", "❌ " + format(error)),
        onRecoverableError: (error) => write("warn", "⚠ " + format(error)),
      });
      commits = [];
      const onRender = () => {
        commits.push(Date.now());
        if (commits.length > 50) commits.shift();
      };
      root.render(lib.React.createElement(lib.React.StrictMode, null, lib.React.createElement(lib.React.Profiler, { id: "lesson", onRender }, lib.React.createElement(Component))));
    }

    async function run(withTypeCheck) {
      unmount();
      output.hidden = false;
      output.textContent = "";
      runBtn.disabled = fastBtn.disabled = true;
      activeWrite = write;
      lastWarning = "";
      const code = pre.innerText;
      try {
        if (!window.ts || (isReact && !window.LessonReact)) {
          write("muted", isReact ? "⏳ กำลังโหลดตัวตรวจ TypeScript และ React (ครั้งแรกเท่านั้น ประมาณ 4 MB)..." : "⏳ กำลังโหลดตัวตรวจ TypeScript (ครั้งแรกเท่านั้น ประมาณ 2 MB)...");
        }
        const [libFiles, reactFiles] = await Promise.all([loadTypeScript(), isReact ? loadReact() : useApi ? loadTypes() : Promise.resolve(null)]);
        output.textContent = "";
        const ts = window.ts;

        if (withTypeCheck) {
          const errors = check(ts, libFiles, code, reactFiles, isReact);
          if (errors.length > 0) {
            title("ผลการตรวจ Type (TypeScript " + ts.version + ")");
            errors.forEach((e) => write("type-err", (e.line ? "บรรทัด " + e.line + ": " : "") + e.message + " (TS" + e.code + ")"));
            write("muted", "พบ Type Error " + errors.length + " จุด — โค้ดยังไม่ถูกรัน แก้ให้ถูกแล้วลองใหม่ หรือกด ⚡ รันแบบ tsx เพื่อดูว่าถ้าไม่ตรวจจะเกิดอะไรขึ้น");
            return;
          }
          title(isReact ? "✔ ไม่พบ Type Error — Console (ข้อความจาก console.log และคำเตือนของ React)" : "✔ ไม่พบ Type Error — ผลลัพธ์ (Console)");
        } else {
          title(isReact ? "⚡ รันแบบ tsx: ตัด Type ทิ้งแล้วแสดงผลทันที (ไม่ตรวจ Type) — Console" : "⚡ รันแบบ tsx: ตัด Type ทิ้งแล้วรันทันที (ไม่ตรวจ Type) — ผลลัพธ์ (Console)");
        }

        if (isReact) {
          const lib = window.LessonReact;
          const modules = { react: lib.React, "react/jsx-runtime": lib.jsxRuntime, "react/jsx-dev-runtime": lib.jsxRuntime, "react-dom/client": lib.ReactDOMClient };
          const requireFn = (name) => {
            if (modules[name]) return modules[name];
            throw new Error('ไม่พบโมดูล "' + name + '" ในหน้าเว็บนี้ (ใช้ได้เฉพาะ "react") — โมดูลอื่น เช่น next/link ให้ทดลองในโปรเจกต์จริง');
          };
          const exportsObj = {};
          const moduleObj = { exports: exportsObj };
          if (useApi) {
            new Function("require", "exports", "module", "console", "fetch", transpile(ts, code, true))(requireFn, exportsObj, moduleObj, fakeConsole, createMockApi(write));
          } else {
            new Function("require", "exports", "module", "console", transpile(ts, code, true))(requireFn, exportsObj, moduleObj, fakeConsole);
          }
          mount(moduleObj.exports);
          setTimeout(() => {
            if (output.querySelectorAll(".run-line").length === 0) write("muted placeholder", "(ยังไม่มีข้อความใน Console — ลองคลิกหรือพิมพ์ในกรอบหน้าจอด้านบน)");
          }, 300);
        } else {
          if (useApi) {
            await new AsyncFunction("console", "fetch", transpile(ts, code, false))(fakeConsole, createMockApi(write));
          } else {
            await new AsyncFunction("console", transpile(ts, code, false))(fakeConsole);
          }
          if (output.querySelectorAll(".run-line").length === 0) write("muted", "(โค้ดทำงานแล้ว แต่ไม่มีคำสั่ง console.log)");
        }
      } catch (error) {
        write("err", "❌ " + error.name + ": " + error.message);
      } finally {
        runBtn.disabled = fastBtn.disabled = false;
        if (window.Notify) Notify.result(win, [previewWrap, output]);
      }
    }

    runBtn.addEventListener("click", () => run(true));
    fastBtn.addEventListener("click", () => run(false));
    const restore = () => {
      unmount();
      pre.textContent = original;
      output.hidden = true;
      output.textContent = "";
    };
    resetBtn.addEventListener("click", () => {
      const changed = pre.innerText.trim() !== original.trim();
      if (window.Notify) Notify.reset(changed, restore); else restore();
    });
  });
})();
