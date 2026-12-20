/* หน่วยเสริม คำสั่ง: ตัวค้นคำสั่ง, vim จำลอง, sed จำลอง, แบบเลือกคำสั่งและสัญญาณ
   ตัวจำลองทำเฉพาะความสามารถที่สอนในหน้า ผลตรวจเทียบกับ vim 9.1 และ GNU sed 4.9 */
(function () {
  "use strict";

  /* ---------- sed จำลอง ---------- */
  // แปลง Regex ของ sed เป็นของ JavaScript : แบบปกติ (BRE) ต้องมี \ นำหน้า ( ) { } + ? | จึงมีความหมายพิเศษ
  const toRe = (s, ext, icase) => {
    let o = "";
    for (let i = 0; i < s.length; i++) {
      const c = s[i];
      if (c === "[") {
        let j = i + 1; if (s[j] === "^") j++; if (s[j] === "]") j++;
        while (j < s.length && s[j] !== "]") { if (s[j] === "[" && s[j + 1] === ":") j = s.indexOf(":]", j) + 1; j++; }
        if (j >= s.length) throw new Error("วงเล็บ [ ไม่มีตัวปิด");
        o += s.slice(i, j + 1).replace(/\\/g, "\\\\").replace("[:space:]", "\\s").replace("[:digit:]", "0-9").replace("[:alpha:]", "A-Za-z").replace("[:alnum:]", "A-Za-z0-9").replace("[:upper:]", "A-Z").replace("[:lower:]", "a-z");
        i = j;
      } else if (c === "\\" && i + 1 < s.length) {
        const n = s[++i]; o += "(){}+?|".includes(n) ? (ext ? "\\" + n : n) : n === "/" ? "\\/" : "\\" + n;
      } else if ("(){}+?|".includes(c)) o += ext ? c : "\\" + c;
      else if (c === "*" && (o === "" || o === "^")) o += "\\*";
      else o += c === "/" ? "\\/" : c;
    }
    try { return new RegExp(o, icase ? "i" : ""); } catch (e) { throw new Error("Regex ไม่ถูกต้อง ตรวจวงเล็บและเครื่องหมาย \\"); }
  };
  // อ่านข้อความจนถึงตัวคั่นที่ไม่มี \ นำหน้า
  const until = (s, i, d) => {
    let o = "";
    for (; i < s.length; i++) {
      if (s[i] === "\\" && s[i + 1] === d) { o += d === "/" || d === "|" || d === "#" || d === "," ? d : "\\" + d; i++; }
      else if (s[i] === "\\") { o += s[i] + (s[i + 1] || ""); i++; }
      else if (s[i] === d) return [o, i + 1];
      else o += s[i];
    }
    return null;
  };
  const parseSed = (s, ext) => {
    const cmds = []; let i = 0;
    const skip = () => { while (/[ \t]/.test(s[i] || "")) i++; };
    const addr = () => {
      if (/\d/.test(s[i] || "")) { let n = ""; while (/\d/.test(s[i] || "")) n += s[i++]; return { n: +n }; }
      if (s[i] === "$") { i++; return { last: true }; }
      if (s[i] === "/") { const r = until(s, i + 1, "/"); if (!r) throw new Error("ที่อยู่แบบ /คำ/ ไม่มี / ปิดท้าย"); i = r[1]; const ic = s[i] === "I"; if (ic) i++; return { re: toRe(r[0], ext, ic) }; }
      return null;
    };
    while (i < s.length) {
      while (/[\s;]/.test(s[i] || "")) i++;
      if (i >= s.length) break;
      const c = { a1: addr(), active: false }; skip();
      if (c.a1 && s[i] === ",") { i++; skip(); c.a2 = addr(); if (!c.a2) throw new Error("หลัง , ต้องมีที่อยู่ปลายทาง"); skip(); }
      if (s[i] === "!") { c.not = true; i++; skip(); }
      c.op = s[i++];
      if (c.op === "s") {
        const d = s[i++]; if (!d) throw new Error("คำสั่ง s ต้องเป็น s/ของเดิม/ของใหม่/");
        const a = until(s, i, d), b = a && until(s, a[1], d);
        if (!b) throw new Error(`unterminated 's' command: ต้องมีตัวคั่น ${d} ครบ 3 ตัว`);
        i = b[1]; let f = ""; while (/[gpiI0-9]/.test(s[i] || "")) f += s[i++];
        c.g = f.includes("g"); c.p = f.includes("p"); c.nth = +(f.match(/\d+/) || [1])[0]; c.re = toRe(a[0], ext, /i/i.test(f)); c.to = b[0];
      } else if ("aic".includes(c.op)) {
        c.text = s.slice(i).replace(/^\s*\\?\n?/, "").split("\n")[0]; i = s.indexOf("\n", i) < 0 ? s.length : s.indexOf("\n", i);
        if (!c.text) throw new Error(`คำสั่ง ${c.op} ต้องมีข้อความตามหลัง`);
      } else if (!"dpq=".includes(c.op || "x")) throw new Error(c.op ? `unknown command: '${c.op}'` : "มีแต่ที่อยู่ ยังไม่มีคำสั่ง เช่น p หรือ d");
      skip();
      if (i < s.length && !/[;\n]/.test(s[i])) throw new Error(`มีข้อความเกินมาตรง “${s.slice(i, i + 8)}”`);
      cmds.push(c);
    }
    return cmds;
  };
  const fill = (to, m) => to.replace(/\\([0-9n&\\/|])|&/g, (w, x) => w === "&" ? m[0] : x === "n" ? "\n" : /\d/.test(x) ? (m[+x] || "") : x);
  const runSed = (script, lines, quiet, ext) => {
    const cmds = parseSed(script, ext), out = []; let stop = false;
    for (let k = 0; k < lines.length && !stop; k++) {
      let L = lines[k], del = false; const after = [], hit = (a) => a.n !== undefined ? a.n === k + 1 : a.last ? k === lines.length - 1 : a.re.test(L);
      for (const c of cmds) {
        let on = true;
        if (c.a1 && c.a2) { if (!c.active) { on = hit(c.a1); if (on) c.active = !(c.a2.n !== undefined && c.a2.n <= k + 1); } else if (hit(c.a2)) c.active = false; }
        else if (c.a1) on = hit(c.a1);
        if (c.not) on = !on;
        if (!on) continue;
        if (c.op === "d") { del = true; break; }
        if (c.op === "p") out.push(L);
        if (c.op === "=") out.push(String(k + 1));
        if (c.op === "q") { stop = true; break; }
        if (c.op === "a") after.push(c.text);
        if (c.op === "i") out.push(c.text);
        if (c.op === "c") { if (!c.a2 || !c.active) out.push(c.text); del = true; break; }
        if (c.op === "s") {
          let rest = L, res = "", n = 0, did = false, m, guard = 0, prev = false;
          while ((m = c.re.exec(rest)) && guard++ < 500) {
            const skipIt = !m[0] && m.index === 0 && prev; if (!skipIt) n++; const use = !skipIt && (n === c.nth || (c.g && n > c.nth)); prev = !!m[0];
            res += rest.slice(0, m.index) + (use ? fill(c.to, m) : m[0]); did = did || use;
            let e = m.index + m[0].length; if (!m[0]) { res += rest[e] || ""; e++; }
            const end = e > rest.length; rest = rest.slice(e);
            if (end || c.re.source.startsWith("^") || (use && !c.g)) break;
          }
          if (did) { L = res + rest; if (c.p) out.push(L); }
        }
      }
      if (!del && !quiet) out.push(L);
      out.push(...after);
    }
    return out.join("\n").split("\n").filter((x, i, a) => a.length > 1 || x !== "" || out.length);
  };
  // อ่านทั้งบรรทัดคำสั่ง เช่น sed -n '2,4p' app.conf
  const sedLine = (line, lines) => {
    const tok = []; let t = null, i = 0;
    while (i < line.length) {
      const c = line[i];
      if (c === "'" || c === '"') { const j = line.indexOf(c, i + 1); if (j < 0) return { err: `ยังไม่ปิดเครื่องหมาย ${c}` }; t = (t || "") + line.slice(i + 1, j); i = j + 1; }
      else if (/\s/.test(c)) { if (t !== null) tok.push(t); t = null; i++; }
      else { if ("|>;&".includes(c)) return { err: "ตัวจำลองนี้รับเฉพาะ sed คำสั่งเดียว ถ้า ; หรือ | เป็นส่วนของ sed ต้องอยู่ในเครื่องหมายคำพูด" }; t = (t || "") + c; i++; }
    }
    if (t !== null) tok.push(t);
    if (tok.shift() !== "sed") return { err: "เริ่มด้วยคำว่า sed" };
    let quiet = false, ext = false, edit = false, script = null; const files = [], es = [];
    while (tok.length) {
      const a = tok.shift();
      if (a === "-e") es.push(tok.shift() || "");
      else if (/^-i/.test(a)) edit = a.slice(2) || true;
      else if (/^-[nEr]+i?$/.test(a)) { quiet = quiet || a.includes("n"); ext = ext || /[Er]/.test(a); if (a.endsWith("i")) edit = true; }
      else if (a[0] === "-" && a.length > 1) return { err: `ตัวจำลองไม่รู้จักตัวเลือก ${a}` };
      else if (script === null && !es.length) script = a;
      else files.push(a);
    }
    if (es.length) script = es.join("\n");
    if (!script) return { err: "ยังไม่มีคำสั่งของ sed เช่น 's/เดิม/ใหม่/'" };
    if (!files.length) return { err: "ยังไม่ระบุไฟล์ ของจริงจะรอรับข้อมูลจากแป้นพิมพ์ ให้เติม app.conf ท้ายคำสั่ง" };
    if (files[0] !== "app.conf") return { err: `sed: can't read ${files[0]}: No such file or directory` };
    try { return { out: runSed(script, lines, quiet, ext), edit, quiet }; } catch (e) { return { err: "sed: " + e.message }; }
  };

  /* ---------- vim จำลอง ---------- */
  const Vim = (text, name) => {
    const v = { L: text.split("\n"), r: 0, c: 0, mode: "N", pend: "", cmd: "", msg: "", nu: false, saved: text, closed: null, reg: null, find: "" };
    let undo = [], redo = [], last = null, now2 = "";
    const now = () => JSON.stringify([v.L, v.r, v.c]);
    const snap = () => { undo.push(now()); redo = []; };
    const load = (s) => { [v.L, v.r, v.c] = JSON.parse(s); };
    const clip = () => { v.r = Math.max(0, Math.min(v.r, v.L.length - 1)); const n = v.L[v.r].length; v.c = Math.max(0, Math.min(v.c, v.mode === "I" ? n : n - 1)); };
    const kind = (ch) => ch === undefined ? "end" : /\s/.test(ch) ? "sp" : /[\w\u0E00-\u0E7F]/.test(ch) ? "w" : "p";
    const wordNext = (s, c) => { const k = kind(s[c]); while (c < s.length && kind(s[c]) === k && k !== "sp") c++; while (c < s.length && kind(s[c]) === "sp") c++; return c; };
    const wordEnd = (s, c) => { const k = kind(s[c]); while (c < s.length && kind(s[c]) === k) c++; return c; };
    const endOf = (s, c) => { c++; while (c < s.length && kind(s[c]) === "sp") c++; return Math.min(s.length, wordEnd(s, c)) - 1; };
    const wordBack = (s, c) => { c--; while (c > 0 && kind(s[c]) === "sp") c--; const k = kind(s[c]); while (c > 0 && kind(s[c - 1]) === k) c--; return Math.max(0, c); };
    const goFind = (dir, from) => {
      if (!v.find) return; let re; try { re = new RegExp(v.find); } catch (e) { v.msg = "E486: Pattern not found: " + v.find; return; }
      const hits = []; v.L.forEach((s, r) => { const g = new RegExp(re.source, "g"); let m; while ((m = g.exec(s))) { hits.push([r, m.index]); if (!m[0]) g.lastIndex++; } });
      if (!hits.length) { v.msg = "E486: Pattern not found: " + v.find; return; }
      const after = (h) => h[0] > from[0] || (h[0] === from[0] && h[1] > from[1]), before = (h) => h[0] < from[0] || (h[0] === from[0] && h[1] < from[1]);
      const t = dir > 0 ? hits.find(after) || hits[0] : [...hits].reverse().find(before) || hits[hits.length - 1];
      [v.r, v.c] = t; v.msg = "/" + v.find;
    };
    let typed = null;
    const insert = () => { v.mode = "I"; v.msg = ""; typed = [...now2]; };
    const change = (f, key) => { snap(); f(); last = [...key]; clip(); };
    const ex = (s) => {
      const q = s.trim(); let m;
      const dirty = () => v.L.join("\n") !== v.saved, write = () => { v.saved = v.L.join("\n"); v.msg = `"${name}" ${v.L.length}L, ${new Blob([v.saved + "\n"]).size}B written`; };
      if (q === "") return;
      if (q === "w" || q === "w!") return write();
      if (q === "q") { if (dirty()) v.msg = "E37: No write since last change (add ! to override)"; else v.closed = "q"; return; }
      if (q === "q!") { v.closed = "q!"; return; }
      if (q === "wq" || q === "x" || q === "wq!") { write(); v.closed = "wq"; return; }
      if (q === "set nu" || q === "set number") { v.nu = true; return; }
      if (q === "set nonu" || q === "set nonumber") { v.nu = false; return; }
      if (q === "noh" || q === "nohlsearch") return;
      if (/^\d+$/.test(q) || q === "$") { v.r = (q === "$" ? v.L.length : +q) - 1; v.c = 0; clip(); return; }
      const range = (t) => t === "%" ? [0, v.L.length - 1] : t === "" ? [v.r, v.r] : t.split(",").map((x) => x === "$" ? v.L.length - 1 : x === "." ? v.r : +x - 1).concat([0]).slice(0, 2).map((x, i, a) => t.includes(",") ? x : a[0]);
      if ((m = /^(%|(?:\d+|\.|\$)(?:,(?:\d+|\$|\.))?)?d$/.exec(q))) { const [a, b] = range(m[1] || ""); snap(); v.reg = { line: true, t: v.L.splice(a, b - a + 1) }; if (!v.L.length) v.L = [""]; v.r = a; v.c = 0; clip(); v.msg = `${b - a + 1} fewer lines`; return; }
      if ((m = /^(g|v)\/((?:\\.|[^/])*)\/d$/.exec(q))) { const re = toRe(m[2], false), n = v.L.length; snap(); v.L = v.L.filter((x) => re.test(x) === (m[1] === "v")); const d = n - v.L.length; if (!v.L.length) v.L = [""]; clip(); v.msg = `${d} fewer lines`; return; }
      if ((m = /^(%|(?:\d+|\.|\$)(?:,(?:\d+|\$|\.))?)?s(.)(.*)$/.exec(q)) && /[^\w\s]/.test(m[2])) {
        const a = until(m[3], 0, m[2]); if (!a) { v.msg = "รูปแบบคือ :%s/เดิม/ใหม่/g"; return; }
        const b = until(m[3], a[1], m[2]) || [m[3].slice(a[1]), m[3].length], flags = m[3].slice(b[1]), [x, y] = range(m[1] || "");
        let re; try { re = toRe(a[0], false, flags.includes("i")); } catch (e) { v.msg = e.message; return; }
        const g = new RegExp(re.source, re.flags + (flags.includes("g") ? "g" : "")); let n = 0, ln = 0; const before = now();
        for (let r = x; r <= y && r < v.L.length; r++) { let k = 0; v.L[r] = v.L[r].replace(g, (...w) => { k++; return fill(b[0], w); }); if (k) { n += k; ln++; v.r = r; } }
        if (!n) { v.msg = "E486: Pattern not found: " + a[0]; return; }
        undo.push(before); redo = []; v.c = 0; clip(); v.msg = `${n} substitution${n > 1 ? "s" : ""} on ${ln} line${ln > 1 ? "s" : ""}`; return;
      }
      v.msg = `E492: Not an editor command: ${q}`;
    };
    const normal = (k) => {
      const s = v.L[v.r];
      if (k === "Escape") { v.pend = ""; return; }
      if (k === "Enter") { v.r++; v.c = 0; clip(); return; }
      const arrow = { ArrowLeft: "h", ArrowRight: "l", ArrowUp: "k", ArrowDown: "j", Home: "0", End: "$", Delete: "x" }[k]; if (arrow) k = arrow;
      if (k === "Ctrl+r") { if (redo.length) { undo.push(now()); load(redo.pop()); } else v.msg = "Already at newest change"; clip(); return; }
      if (k.length !== 1) return;
      if (/[\u0E00-\u0E7F]/.test(k)) { v.msg = "แป้นพิมพ์เป็นภาษาไทย สลับเป็นอังกฤษก่อน vim จึงรู้จักคำสั่ง"; v.pend = ""; return; }
      const p = v.pend + k;
      if (k === ":" && !v.pend) { v.mode = "C"; v.cmd = ":"; return; }
      if (k === "/" && !v.pend) { v.mode = "C"; v.cmd = "/"; return; }
      const m = /^([1-9]\d*)?(dd|yy|dw|de|d\$|cw|cc|ci[w"']|di[w"']|gg|r.|[hjklwbe0$^GnNpPuxDCiIaAoOJ.~])$/.exec(p);
      if (!m) { v.pend = /^([1-9]\d*)?(d|y|c|g|r|ci|di)?$/.test(p) ? p : ""; return; }
      v.pend = ""; v.msg = ""; now2 = p; const n = +(m[1] || 1), o = m[2];
      const cut = (a, b) => { v.reg = { line: false, t: s.slice(a, b) }; v.L[v.r] = s.slice(0, a) + s.slice(b); v.c = a; };
      const inner = (q) => { if (q === "w") { let a = v.c; const k0 = kind(s[a]); while (a > 0 && kind(s[a - 1]) === k0) a--; return [a, wordEnd(s, v.c)]; } const a = s.lastIndexOf(q, v.c), b = s.indexOf(q, Math.max(v.c, a + 1)); return a >= 0 && b > a ? [a + 1, b] : null; };
      if (o === "h") v.c -= n; else if (o === "l") v.c += n; else if (o === "j") v.r += n; else if (o === "k") v.r -= n;
      else if (o === "0") v.c = 0; else if (o === "$") v.c = s.length; else if (o === "^") v.c = s.search(/\S|$/);
      else if (o === "w") for (let i = 0; i < n; i++) { const c = wordNext(v.L[v.r], v.c); if (c >= v.L[v.r].length && v.r < v.L.length - 1) { v.r++; v.c = v.L[v.r].search(/\S|$/); } else v.c = c; }
      else if (o === "e") v.c = endOf(s, v.c);
      else if (o === "b") for (let i = 0; i < n; i++) { if (v.c === 0 && v.r > 0) { v.r--; v.c = v.L[v.r].length; } v.c = wordBack(v.L[v.r], v.c); }
      else if (o === "gg") { v.r = m[1] ? n - 1 : 0; v.c = 0; } else if (o === "G") { v.r = m[1] ? n - 1 : v.L.length - 1; v.c = 0; }
      else if (o === "n") goFind(1, [v.r, v.c]); else if (o === "N") goFind(-1, [v.r, v.c]);
      else if (o === "u") { if (undo.length) { redo.push(now()); load(undo.pop()); } else v.msg = "Already at oldest change"; }
      else if (o === "yy") { v.reg = { line: true, t: v.L.slice(v.r, v.r + n) }; if (n > 2) v.msg = `${n} lines yanked`; }
      else if (o === "i") { snap(); insert(); } else if (o === "a") { snap(); insert(); v.c++; } else if (o === "I") { snap(); insert(); v.c = s.search(/\S|$/); } else if (o === "A") { snap(); insert(); v.c = s.length; }
      else if (o === "o" || o === "O") { snap(); v.r += o === "o" ? 1 : 0; v.L.splice(v.r, 0, ""); v.c = 0; insert(); }
      else if (o === "C") { snap(); cut(v.c, s.length); insert(); v.c = v.L[v.r].length; } else if (o === "cc") { snap(); v.reg = { line: true, t: [s] }; v.L[v.r] = ""; v.c = 0; insert(); }
      else if (o === "cw") { snap(); cut(v.c, wordEnd(s, v.c)); insert(); }
      else if (/^ci/.test(o)) { const z = inner(o[2]); if (z) { snap(); cut(z[0], z[1]); insert(); } }
      else if (o === ".") { if (last) { const keep = last; keep.forEach(v.key); last = keep; } return; }
      else change(() => {
        if (o === "dd") { v.reg = { line: true, t: v.L.splice(v.r, n) }; if (!v.L.length) v.L = [""]; v.c = 0; if (n > 2) v.msg = `${v.reg.t.length} fewer lines`; }
        else if (o === "dw") { let c = v.c; for (let i = 0; i < n; i++) c = wordNext(s, c); cut(v.c, c); }
        else if (o === "de") cut(v.c, endOf(s, v.c) + 1);
        else if (o === "d$" || o === "D") cut(v.c, s.length);
        else if (/^di/.test(o)) { const z = inner(o[2]); if (z) cut(z[0], z[1]); }
        else if (o === "x") cut(v.c, v.c + n);
        else if (o[0] === "r") v.L[v.r] = s.slice(0, v.c) + o[1] + s.slice(v.c + 1);
        else if (o === "~") { const ch = s[v.c] || ""; v.L[v.r] = s.slice(0, v.c) + (ch === ch.toUpperCase() ? ch.toLowerCase() : ch.toUpperCase()) + s.slice(v.c + 1); v.c++; }
        else if (o === "J") { if (v.r < v.L.length - 1) { v.c = s.length; v.L.splice(v.r, 2, s + " " + v.L[v.r + 1].trimStart()); } }
        else if (o === "p" || o === "P") {
          if (!v.reg) return;
          if (v.reg.line) { const at = v.r + (o === "p" ? 1 : 0); for (let i = 0; i < n; i++) v.L.splice(at, 0, ...v.reg.t); v.r = at; v.c = 0; }
          else { const at = Math.min(s.length, v.c + (o === "p" ? 1 : 0)); v.L[v.r] = s.slice(0, at) + v.reg.t + s.slice(at); v.c = at + v.reg.t.length - 1; }
        }
      }, p);
      clip();
    };
    v.key = (k) => {
      if (v.closed) return v;
      if (v.mode === "N") normal(k);
      else if (v.mode === "I") {
        const s = v.L[v.r]; typed.push(k);
        if (k === "Escape") { v.mode = "N"; v.c--; last = typed; clip(); }
        else if (k === "Enter") { v.L.splice(v.r, 1, s.slice(0, v.c), s.slice(v.c)); v.r++; v.c = 0; }
        else if (k === "Backspace") { if (v.c) { v.L[v.r] = s.slice(0, v.c - 1) + s.slice(v.c); v.c--; } else if (v.r) { v.c = v.L[v.r - 1].length; v.L.splice(v.r - 1, 2, v.L[v.r - 1] + s); v.r--; } }
        else if (k === "Delete") v.L[v.r] = s.slice(0, v.c) + s.slice(v.c + 1);
        else if (k === "ArrowLeft") v.c--; else if (k === "ArrowRight") v.c++; else if (k === "ArrowUp") v.r--; else if (k === "ArrowDown") v.r++; else if (k === "Home") v.c = 0; else if (k === "End") v.c = s.length;
        else if (k.length === 1) { v.L[v.r] = s.slice(0, v.c) + k + s.slice(v.c); v.c++; }
        clip();
      } else {
        if (k === "Escape") { v.mode = "N"; v.cmd = ""; }
        else if (k === "Backspace") { v.cmd = v.cmd.slice(0, -1); if (!v.cmd) v.mode = "N"; }
        else if (k === "Enter") { const c = v.cmd; v.mode = "N"; v.cmd = ""; v.msg = ""; if (c[0] === "/") { v.find = c.slice(1) || v.find; goFind(1, [v.r, v.c]); } else ex(c.slice(1)); clip(); }
        else if (k.length === 1) v.cmd += k;
      }
      return v;
    };
    return v;
  };

  const CONF = "# Company web app\nserver_name = old.vecskill.ovec\nport = 80\ndebug = true\n# max_users = 80\nmail = admin@old.ovec, root@old.ovec\nroot_dir = /var/www/old\n\nlog_level = info";
  const rep = (...p) => p.reduce((t, [a, b]) => t.replace(a, b), CONF);
  const SED = [
    ["แสดงเฉพาะบรรทัดที่ 2 ถึง 4", "sed -n '2,4p' app.conf", CONF.split("\n").slice(1, 4).join("\n"), "-n ปิดการแสดงอัตโนมัติ แล้ว p สั่งพิมพ์เฉพาะบรรทัดที่เลือก ถ้าลืม -n บรรทัดนั้นจะขึ้นสองครั้ง"],
    ["เปลี่ยน port จาก 80 เป็น 8080 โดย max_users ต้องยังเป็น 80", "sed '/^port/s/80/8080/' app.conf", rep(["port = 80", "port = 8080"]), "ใส่ที่อยู่ /^port/ หน้า s เพื่อทำเฉพาะบรรทัดที่ขึ้นต้นด้วย port"],
    ["เปลี่ยน old เป็น www ทุกแห่งในไฟล์", "sed 's/old/www/g' app.conf", rep([/old/g, "www"]), "บรรทัด mail มี old สองแห่ง ถ้าไม่มี g จะเปลี่ยนเฉพาะแห่งแรกของแต่ละบรรทัด"],
    ["ลบบรรทัดหมายเหตุ (#) และบรรทัดว่าง", "sed '/^#/d; /^$/d' app.conf", CONF.split("\n").filter((x) => x && x[0] !== "#").join("\n"), "สองคำสั่งคั่นด้วย ; และ ^$ หมายถึงบรรทัดที่ไม่มีอะไรเลย"],
    ["เปิดใช้ max_users โดยเอา # กับช่องว่างข้างหน้าออก หมายเหตุบรรทัดแรกต้องอยู่", "sed 's/^# *max_users/max_users/' app.conf", rep(["# max_users", "max_users"]), "ระบุชื่อต่อท้าย # จึงไม่กระทบหมายเหตุบรรทัดอื่น ส่วน ' *' คือช่องว่างกี่ตัวก็ได้"],
    ["เปลี่ยน root_dir เป็น /srv/www", "sed 's|/var/www/old|/srv/www|' app.conf", rep(["/var/www/old", "/srv/www"]), "ใช้ | เป็นตัวคั่นแทน / จึงไม่ต้องใส่ \\ หน้า / ทุกตัว"]
  ];
  const VIM = [
    ["เปลี่ยน port จาก 80 เป็น 8080 แล้วบันทึกและออก", [..."/port", "Enter", ..."wwcw8080", "Escape", ...":wq", "Enter"], "/port Enter → w w ไปที่ 80 → cw พิมพ์ 8080 → Esc → :wq Enter", rep(["port = 80", "port = 8080"]), "wq"],
    ["ลบบรรทัด debug = true ทั้งบรรทัด แล้วบันทึกและออก", [..."/debug", "Enter", ..."dd:wq", "Enter"], "/debug Enter → dd → :wq Enter", rep(["debug = true\n", ""]), "wq"],
    ["เพิ่มบรรทัด tls = on ใต้บรรทัด port แล้วบันทึกและออก", [..."3Go", ..."tls = on", "Escape", ...":wq", "Enter"], "3G ไปบรรทัดที่ 3 → o เปิดบรรทัดใหม่ → พิมพ์ → Esc → :wq Enter", rep(["port = 80", "port = 80\ntls = on"]), "wq"],
    ["เปลี่ยน old เป็น www ทุกแห่งด้วยคำสั่งเดียว แล้วบันทึกและออก", [...":%s/old/www/g", "Enter", ...":wq", "Enter"], ":%s/old/www/g Enter → :wq Enter (รูปแบบเดียวกับ sed)", rep([/old/g, "www"]), "wq"],
    ["ลองลบ 3 บรรทัดแรก ย้อนกลับ แล้วออกโดยไม่บันทึก", [..."3ddu:q!", "Enter"], "3dd → u → :q! Enter", CONF, "q!"]
  ];

  // ให้ชุดทดสอบเรียกใช้ได้โดยไม่ต้องมีหน้าเว็บ
  if (typeof window !== "undefined") window.CommandLab = { sedLine, Vim, SED, VIM, CONF };
  if (typeof document === "undefined" || !window.PracticeKit) return;
  const { el, frame, bar, button, say, quizBox } = window.PracticeKit;
  const DARK = "margin:0; padding:12px 14px; background:#0f172a; color:#e2e8f0; font-family:Consolas,Menlo,monospace; font-size:0.85rem; line-height:1.6; white-space:pre-wrap; overflow-wrap:anywhere;";

  /* ---------- ตัวค้นคำสั่ง ---------- */
  const finder = document.getElementById("cmd-finder");
  if (finder) {
    const cats = [...document.querySelectorAll("details.cmd-cat")], rows = [...document.querySelectorAll(".cmd-row")];
    rows.forEach((r) => { r.dataset.t = r.textContent.toLowerCase(); r.dataset.c = r.closest(".cmd-cat").dataset.k.toLowerCase(); });
    let show = "all";
    const input = el("input", "flex:1 1 220px; min-width:0; padding:9px 12px; border:1px solid #94a3b8; border-radius:6px; font:inherit;"), note = el("span", "font-size:0.88rem; color:#475569;");
    input.type = "search"; input.placeholder = "พิมพ์ชื่อคำสั่งหรืองาน เช่น พอร์ต, ลบ, tar"; input.setAttribute("aria-label", "ค้นหาคำสั่ง");
    const kinds = el("div", "display:flex; flex-wrap:wrap; gap:8px;");
    const apply = () => {
      const q = input.value.trim().toLowerCase().split(/\s+/).filter(Boolean); let n = 0;
      // ดูจากเนื้อหาของแต่ละแถวก่อน ถ้าไม่พบเลยจึงใช้คำค้นของหมวด
      const own = rows.some((r) => q.every((w) => r.dataset.t.includes(w)));
      rows.forEach((r) => { const ok = q.every((w) => r.dataset.t.includes(w) || (!own && r.dataset.c.includes(w))) && (show === "all" || r.classList.contains("cmd-" + show)); r.hidden = !ok; if (ok) n++; });
      cats.forEach((c) => {
        c.querySelectorAll("table").forEach((t) => { const off = ![...t.querySelectorAll(".cmd-row")].some((r) => !r.hidden); t.hidden = off; if (t.previousElementSibling && t.previousElementSibling.classList.contains("cmd-sub")) t.previousElementSibling.hidden = off; });
        const any = [...c.querySelectorAll(".cmd-row")].some((r) => !r.hidden); c.hidden = !any; if (q.length) c.open = any;
      });
      note.textContent = n ? `พบ ${n} รายการ` : "ไม่พบ ลองคำที่สั้นลง หรือใช้ apropos บนเครื่อง";
      kinds.replaceChildren(...[["all", "ทั้งหมด"], ["star", "⭐ ต้องจำได้"], ["basic", "พื้นฐาน"], ["adv", "⚙️ ขั้นสูง"]].map(([k, t]) => button(t, () => { show = k; apply(); }, show === k)));
    };
    input.oninput = apply;
    const top = bar("ค้นหา"), mid = bar(""), open = button("เปิดทุกหมวด", () => { const o = cats.some((c) => !c.open); cats.forEach((c) => { c.open = o; }); sync(); });
    const sync = () => { open.textContent = cats.every((c) => c.open) ? "ปิดทุกหมวด" : "เปิดทุกหมวด"; };
    cats.forEach((c) => c.addEventListener("toggle", sync));
    top.append(input, note); mid.append(kinds, open); mid.style.borderBottom = "0";
    frame(finder); finder.replaceChildren(top, mid); apply(); sync();
  }

  /* ---------- หน้าจอ sed ---------- */
  const sb = document.getElementById("sed-lab");
  if (sb) {
    let g = 0, line = ""; const done = new Set(), SRC = CONF.split("\n");
    const draw = (focus) => {
      const top = bar("โจทย์"); SED.forEach((_, i) => top.append(button((done.has(i) ? "✓ " : "") + (i + 1), () => { g = i; line = ""; draw(); }, i === g)));
      const ask = el("div", "padding:12px 14px 8px; font-weight:700;", SED[g][0]), form = el("form", "display:flex; flex-wrap:wrap; gap:8px; padding:0 14px 12px;");
      const inp = el("input", "flex:1 1 260px; min-width:0; padding:9px 12px; border:1px solid #94a3b8; border-radius:6px; font-family:Consolas,Menlo,monospace; font-size:0.9rem;"); inp.value = line || "sed "; inp.spellcheck = false; inp.autocapitalize = "off"; inp.autocomplete = "off"; inp.setAttribute("aria-label", "คำสั่ง sed");
      const go = button("▶ รัน", () => {}); go.type = "submit"; form.append(inp, go, button("ดูเฉลย", () => { line = SED[g][1]; draw(); }), button("↺", () => { line = ""; draw(); }));
      form.onsubmit = (e) => { e.preventDefault(); line = inp.value.trim(); draw(true); };
      const two = el("div", "display:grid; grid-template-columns:repeat(auto-fit,minmax(min(100%,300px),1fr)); gap:1px; background:#334155;");
      const pane = (h, t) => { const d = el("div", "background:#0f172a; min-width:0;"); d.append(el("div", "padding:6px 14px; background:#1e293b; color:#94a3b8; font-size:0.8rem;", h), el("pre", DARK, t)); return d; };
      const res = line && line !== "sed" ? sedLine(line, SRC) : null, out = res && !res.err ? res.out.join("\n") : "", ok = res && !res.err && out === SED[g][2];
      if (ok) done.add(g);
      two.append(pane("app.conf", SRC.join("\n")), pane(res && res.edit ? "app.conf หลังแก้ (-i)" : "ผลลัพธ์", !res ? "กด ▶ รัน เพื่อดูผล" : res.err ? res.err : out || "(ไม่มีผลลัพธ์)"));
      const m = !res ? ["info", "พิมพ์คำสั่งแล้วกด Enter ไฟล์ต้นฉบับไม่เปลี่ยน ลองกี่ครั้งก็ได้"] : res.err ? ["bad", res.err] : ok ? ["ok", "✓ ถูกต้อง " + SED[g][3] + (done.size === SED.length ? " — ครบทุกข้อแล้ว" : "")] : ["bad", "ยังไม่ตรงโจทย์ เทียบผลลัพธ์กับไฟล์เดิมทีละบรรทัด" + (res.quiet && !out ? " มี -n แต่ยังไม่ได้สั่ง p จึงไม่แสดงอะไร" : "")];
      sb.replaceChildren(top, ask, form, two, say(m[1], m[0]));
      if (done.size && ok) top.children[g + 1].textContent = "✓ " + (g + 1);
      if (focus) sb.querySelector("input").focus();
    };
    frame(sb); draw();
  }

  /* ---------- หน้าจอ vim ---------- */
  const vb = document.getElementById("vim-lab");
  if (vb) {
    let g = 0, v = Vim(CONF, "app.conf"), hint = false, log = []; const done = new Set(), NAME = { N: "NORMAL", I: "INSERT", C: "COMMAND" };
    const screen = el("div", DARK + " min-height:290px; outline-offset:-3px; cursor:text; font-family:Consolas,Menlo,monospace;"); 
    // ช่องรับแป้นพิมพ์ที่มองไม่เห็น ทำให้แป้นพิมพ์ของมือถือเปิดขึ้นมาได้
    const kb = el("textarea", "position:absolute; left:8px; top:8px; width:40px; height:24px; opacity:0; border:0; padding:0; resize:none; font-size:16px; pointer-events:none;"), wrap = el("div", "position:relative;");
    kb.autocapitalize = "off"; kb.autocomplete = "off"; kb.spellcheck = false; kb.setAttribute("autocorrect", "off"); kb.setAttribute("aria-label", "หน้าจอ vim จำลอง"); kb.value = " ";
    wrap.append(screen, kb);
    const focus = () => kb.focus({ preventScroll: true });
    screen.addEventListener("mousedown", (e) => { e.preventDefault(); focus(); });
    kb.addEventListener("focus", () => { screen.style.outline = "3px solid #f59e0b"; }); kb.addEventListener("blur", () => { screen.style.outline = ""; });
    const top = el("div"), ask = el("div", "padding:12px 14px 8px; font-weight:700;"), keys = el("div", "display:flex; flex-wrap:wrap; gap:6px; padding:10px 14px; border-top:1px solid #cbd5e1;"), foot = el("div");
    const send = (k) => { if (v.closed) return; v.key(k); log.push({ Escape: "Esc", Enter: "⏎", Backspace: "⌫", " ": "␣" }[k] || k); if (v.closed && v.saved === VIM[g][3] && v.closed === VIM[g][4]) done.add(g); draw(); };
    const reset = (i) => { g = i; v = Vim(CONF, "app.conf"); hint = false; log = []; draw(); focus(); };
    const draw = () => {
      const b = bar("ภารกิจ"); VIM.forEach((_, i) => b.append(button((done.has(i) ? "✓ " : "") + (i + 1), () => reset(i), i === g))); b.append(button("↺ เริ่มใหม่", () => reset(g)), button("💡 ดูปุ่มที่ใช้", () => { hint = !hint; draw(); })); top.replaceChildren(b);
      ask.textContent = VIM[g][0];
      screen.replaceChildren();
      if (v.closed) screen.append(el("div", "", `$ vim app.conf\n`), el("div", "", "$ cat app.conf"), el("div", "white-space:pre-wrap;", v.saved), el("div", "color:#94a3b8; margin-top:8px;", "ออกจาก vim แล้ว"));
      else {
        v.L.forEach((s, r) => {
          const d = el("div", "min-height:1.6em;"); if (v.nu) d.append(el("span", "color:#facc15;", String(r + 1).padStart(3) + " "));
          if (r === v.r && v.mode !== "C") { d.append(s.slice(0, v.c), el("span", v.mode === "I" ? "border-left:2px solid #4ade80;" : "background:#e2e8f0; color:#0f172a;", s[v.c] || " "), s.slice(v.c + 1)); } else d.append(s || " ");
          screen.append(d);
        });
        for (let i = v.L.length; i < 10; i++) screen.append(el("div", "color:#60a5fa;", "~"));
        const st = el("div", "display:flex; justify-content:space-between; gap:10px; margin-top:6px; padding-top:6px; border-top:1px solid #334155;");
        st.append(el("strong", "", v.mode === "C" ? v.cmd + "▏" : v.mode === "I" ? "-- INSERT --" : v.msg || " "), el("span", "color:#94a3b8;", v.pend || `${v.r + 1},${v.c + 1}`)); screen.append(st);
      }
      const ok = v.closed && done.has(g) && v.saved === VIM[g][3] && v.closed === VIM[g][4];
      const m = ok ? ["ok", "✓ สำเร็จ" + (done.size === VIM.length ? " ครบทุกภารกิจแล้ว" : " เลือกภารกิจต่อไปได้")] : v.closed ? ["bad", "ออกแล้วแต่ไฟล์ยังไม่ตรงโจทย์ กด ↺ เริ่มใหม่"] : v.msg.startsWith("E37") ? ["bad", "มีการแก้ที่ยังไม่บันทึก ใช้ :wq เพื่อบันทึก หรือ :q! เพื่อทิ้ง"] : v.msg.startsWith("แป้น") ? ["bad", v.msg] : hint ? ["info", "ปุ่ม: " + VIM[g][2]] : ["info", `โหมด ${NAME[v.mode]}` + (log.length ? ` — กดไปแล้ว: ${log.slice(-24).join(" ")}` : " — คลิกที่จอดำแล้วพิมพ์ได้เลย")];
      foot.replaceChildren(say(m[1], m[0]));
    };
    kb.addEventListener("keydown", (e) => {
      if (e.key === "Tab" || e.altKey || e.metaKey) return;
      if (e.ctrlKey) { if (e.key === "r" && v.mode === "N") { e.preventDefault(); send("Ctrl+r"); } return; }
      if (e.key.length > 1 && !/^(Escape|Enter|Backspace|Delete|Home|End|Arrow.+)$/.test(e.key)) return;
      e.preventDefault(); e.stopPropagation(); send(e.key);
    });
    // แป้นพิมพ์มือถือไม่บอกปุ่มใน keydown จึงดูจากข้อความที่เปลี่ยนไป
    let old = " ";
    const clear = () => { kb.value = old = " "; kb.setSelectionRange(1, 1); };
    kb.addEventListener("input", (e) => {
      const now = kb.value; let same = 0; while (same < old.length && old[same] === now[same]) same++;
      for (let i = same; i < old.length; i++) send("Backspace");
      for (const ch of now.slice(same)) send(ch === "\n" ? "Enter" : ch);
      old = now; if (!e.isComposing) clear();
    });
    kb.addEventListener("compositionend", clear);
    ["Escape", "Enter", "Backspace", ":", "/", "i", "o", "w", "d", "u", "q", "!", "x"].forEach((k) => keys.append(button({ Escape: "Esc", Enter: "⏎ Enter", Backspace: "⌫" }[k] || k, () => { send(k); focus(); })));
    frame(vb); vb.replaceChildren(top, ask, wrap, keys, foot); draw();
  }

  /* ---------- เลือกคำสั่ง ---------- */
  const pick = document.getElementById("pick-command");
  if (pick) quizBox(pick, [], [
    ["nginx แจ้ง Address already in use จะหาว่าโปรแกรมใดใช้พอร์ต 80 อยู่", 1, "ss -tlnp แสดงพอร์ตที่รอรับพร้อมชื่อโปรแกรม", ["ping -c 4 127.0.0.1", "sudo ss -tlnp 'sport = :80'", "df -h", "dig +short www.vecskill.ovec"]],
    ["หาไฟล์ใหญ่กว่า 100 MB ใน /var โดยไม่ข้ามไประบบไฟล์อื่น", 2, "-size +100M กำหนดขนาด และ -xdev อยู่ในระบบไฟล์เดิม", ["grep -r 100M /var", "ls -lhS /var", "sudo find /var -xdev -type f -size +100M", "df -i /var"]],
    ["ดูว่าไฟล์ site.tar.gz มีอะไรบ้าง โดยยังไม่แตก", 0, "t คือแสดงรายการ ส่วน x คือแตกไฟล์ทันที", ["tar -tzf site.tar.gz", "tar -xzf site.tar.gz", "tar -czf site.tar.gz", "cat site.tar.gz"]],
    ["ดู Log ของ nginx ต่อเนื่องขณะที่ให้เพื่อนลองเปิดเว็บ", 3, "-f แสดงบรรทัดใหม่ทันทีที่เกิด", ["journalctl -b -1", "cat /var/log/syslog", "systemctl status nginx", "journalctl -fu nginx"]],
    ["ต้องสั่งงานที่ใช้เวลา 2 ชั่วโมงผ่าน SSH และ Wi-Fi ไม่ค่อยดี", 1, "งานใน tmux อยู่บนเครื่องแม่ข่าย SSH หลุดแล้วกลับมา attach ได้", ["เปิดสองหน้าต่าง", "สั่งใน tmux", "ใส่ nice -n 10", "ใช้ watch"]],
    ["เว็บเปิดด้วย IP ได้ แต่เปิดด้วยชื่อไม่ได้", 2, "ถ้า IP ใช้ได้ เครือข่ายและเว็บปกติ ปัญหาอยู่ที่การแปลงชื่อ", ["sudo ufw status", "ip route get 172.16.3.10", "dig +short www.vecskill.ovec", "systemctl restart nginx"]],
    ["นับว่าแต่ละ IP เข้าเว็บกี่ครั้ง เรียงจากมากไปน้อย", 0, "uniq นับเฉพาะบรรทัดที่ติดกัน จึงต้อง sort ก่อน แล้ว sort -rn เรียงจำนวน", ["awk '{print $1}' access.log | sort | uniq -c | sort -rn", "awk '{print $1}' access.log | uniq -c", "grep -c IP access.log", "wc -l access.log"]],
    ["ให้โฟลเดอร์สำรองเหมือนต้นทางทุกไฟล์ และอยากเห็นก่อนว่าจะลบอะไร", 3, "-n ซ้อมก่อน เห็นรายการที่จะถูกลบจาก --delete แล้วค่อยเอา -n ออก", ["cp -r conf/ backup/", "rsync -a --delete conf/ backup/", "rm -r backup; cp -r conf backup", "rsync -avn --delete conf/ backup/"]]
  ]);
  const sig = document.getElementById("signal-practice");
  if (sig) quizBox(sig, ["Ctrl+C", "Ctrl+Z", "kill PID", "kill -9 PID", "sudo systemctl stop"], [
    ["ping ทำงานอยู่บนหน้าจอ ต้องการหยุด", 0, "Ctrl+C ส่ง SIGINT ถึงงานที่อยู่หน้าจอ"],
    ["แก้ไฟล์ใน vim ค้างไว้ อยากออกไปสั่ง ls แล้วกลับมาทำต่อ", 1, "Ctrl+Z พักงานไว้ แล้วใช้ fg กลับเข้ามา"],
    ["สคริปต์ของเราทำงานเบื้องหลัง รู้ PID แล้ว ต้องการหยุดครั้งแรก", 2, "SIGTERM ให้โอกาสเก็บงานและปิดไฟล์ก่อน จึงใช้เป็นวิธีแรก"],
    ["สั่ง kill แล้วรอ 10 วินาที โปรแกรมยังอยู่และไม่ตอบสนอง", 3, "SIGKILL โปรแกรมปฏิเสธไม่ได้ แต่ไม่ได้เก็บงาน จึงใช้เป็นวิธีสุดท้าย"],
    ["ต้องการหยุด MariaDB เพื่อย้ายข้อมูล", 4, "เป็นบริการของ systemd ให้ systemd หยุด จะได้ปิดครบทุกขั้นและไม่ถูกเปิดขึ้นใหม่"]
  ]);
})();
