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

  // โหมด React: โหลดนิยาม Type ของ DOM/React และตัว React เพิ่ม (ครั้งแรกเท่านั้น)
  function loadReact() {
    if (reactLoading) return reactLoading;
    reactLoading = Promise.all([
      fetchJson(REACT_TYPES_URL, "ไฟล์นิยาม Type ของ React "),
      window.LessonReact ? Promise.resolve() : loadScript(REACT_URL),
    ]).then(([types]) => types.files);
    reactLoading.catch(() => (reactLoading = null));
    return reactLoading;
  }

  function check(ts, libFiles, code, reactFiles) {
    const isReact = !!reactFiles;
    const FILE = isReact ? "lesson.tsx" : "lesson.ts";
    const options = {
      target: ts.ScriptTarget.ES2020,
      module: ts.ModuleKind.ESNext,
      moduleDetection: ts.ModuleDetectionKind.Force,
      strict: true,
      noEmit: true,
      lib: isReact ? ["lib.es2020.d.ts", "lib.dom.d.ts", "lib.dom.iterable.d.ts"] : ["lib.es2020.d.ts"],
      types: [],
    };
    if (isReact) {
      options.jsx = ts.JsxEmit.ReactJSX;
      options.moduleResolution = ts.ModuleResolutionKind.Bundler;
      options.esModuleInterop = true;
    }
    const allLibs = isReact ? Object.assign({}, libFiles, reactFiles) : libFiles;
    const norm = (name) => name.replace(/^\/(?=lesson\.|globals\.)/, "");
    const textOf = (name) => {
      const n = norm(name);
      if (n === FILE) return code;
      if (n === "globals.d.ts" && !isReact) return GLOBALS;
      if (isReact && reactFiles[name] !== undefined) return reactFiles[name];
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
        if (!isReact) return true;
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
    const roots = isReact ? [FILE] : [FILE, "globals.d.ts"];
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
        const [libFiles, reactFiles] = await Promise.all([loadTypeScript(), isReact ? loadReact() : Promise.resolve(null)]);
        output.textContent = "";
        const ts = window.ts;

        if (withTypeCheck) {
          const errors = check(ts, libFiles, code, reactFiles);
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
          new Function("require", "exports", "module", "console", transpile(ts, code, true))(requireFn, exportsObj, moduleObj, fakeConsole);
          mount(moduleObj.exports);
          setTimeout(() => {
            if (output.querySelectorAll(".run-line").length === 0) write("muted", "(ยังไม่มีข้อความใน Console — ลองคลิกหรือพิมพ์ในกรอบหน้าจอด้านบน)");
          }, 300);
        } else {
          await new AsyncFunction("console", transpile(ts, code, false))(fakeConsole);
          if (output.querySelectorAll(".run-line").length === 0) write("muted", "(โค้ดทำงานแล้ว แต่ไม่มีคำสั่ง console.log)");
        }
      } catch (error) {
        write("err", "❌ " + error.name + ": " + error.message);
      } finally {
        runBtn.disabled = fastBtn.disabled = false;
      }
    }

    runBtn.addEventListener("click", () => run(true));
    fastBtn.addEventListener("click", () => run(false));
    resetBtn.addEventListener("click", () => {
      unmount();
      pre.textContent = original;
      output.hidden = true;
      output.textContent = "";
    });
  });
})();
