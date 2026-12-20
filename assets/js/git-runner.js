/*
 * git-runner.js — Terminal จำลองสำหรับฝึก Git ในหน้าเว็บ (วิชา 21901-2012)
 * ใช้กับ <div class="code-window" data-run-git> ซึ่งใน <pre> มีคำสั่งบรรทัดละ 1 คำสั่ง
 * data-setup = คำสั่งที่รันเตรียมไว้ก่อนโดยไม่แสดงผล
 * ทุกอย่างอยู่ในหน่วยความจำของหน้าเว็บ ไม่แตะไฟล์ในเครื่องผู้เรียน
 * ค่า hash คำนวณแบบเดียวกับ Git จริง จึงเทียบผลกับ Git จริงได้ทุกตัวอักษร
 */
(function () {
  "use strict";

  // ---------- SHA-1 ----------
  const utf8 = (s) => new TextEncoder().encode(s);
  function sha1(bytes) {
    const n = bytes.length;
    const words = new Uint32Array((((n + 8) >> 6) + 1) * 16);
    for (let i = 0; i < n; i++) words[i >> 2] |= bytes[i] << (24 - (i % 4) * 8);
    words[n >> 2] |= 0x80 << (24 - (n % 4) * 8);
    words[words.length - 1] = n * 8;
    const h = [0x67452301, 0xefcdab89, 0x98badcfe, 0x10325476, 0xc3d2e1f0];
    const w = new Uint32Array(80);
    const rot = (x, k) => (x << k) | (x >>> (32 - k));
    for (let o = 0; o < words.length; o += 16) {
      for (let i = 0; i < 80; i++) w[i] = i < 16 ? words[o + i] : rot(w[i - 3] ^ w[i - 8] ^ w[i - 14] ^ w[i - 16], 1);
      let [a, b, c, d, e] = h;
      for (let i = 0; i < 80; i++) {
        const [f, k] = i < 20 ? [(b & c) | (~b & d), 0x5a827999] : i < 40 ? [b ^ c ^ d, 0x6ed9eba1]
          : i < 60 ? [(b & c) | (b & d) | (c & d), 0x8f1bbcdc] : [b ^ c ^ d, 0xca62c1d6];
        const t = (rot(a, 5) + f + e + k + w[i]) | 0;
        e = d; d = c; c = rot(b, 30); b = a; a = t;
      }
      [a, b, c, d, e].forEach((v, i) => { h[i] = (h[i] + v) | 0; });
    }
    return h.map((v) => (v >>> 0).toString(16).padStart(8, "0")).join("");
  }
  const concat = (parts) => {
    const out = new Uint8Array(parts.reduce((n, p) => n + p.length, 0));
    let at = 0;
    for (const p of parts) { out.set(p, at); at += p.length; }
    return out;
  };
  const objectHash = (type, body) => sha1(concat([utf8(type + " " + body.length + "\0"), body]));
  const blobCache = new Map();
  function blobHash(text) {
    if (!blobCache.has(text)) blobCache.set(text, objectHash("blob", utf8(text)));
    return blobCache.get(text);
  }
  const unhex = (hex) => Uint8Array.from(hex.match(/../g), (x) => parseInt(x, 16));
  function treeHash(files) {
    const entries = new Map();
    for (const [path, text] of files) {
      const cut = path.indexOf("/");
      if (cut < 0) entries.set(path, text);
      else {
        const dir = path.slice(0, cut) + "/";
        if (!entries.has(dir)) entries.set(dir, new Map());
        entries.get(dir).set(path.slice(cut + 1), text);
      }
    }
    const names = [...entries.keys()].sort(byBytes);
    return objectHash("tree", concat(names.flatMap((name) => {
      const v = entries.get(name);
      return v instanceof Map ? [utf8("40000 " + name.slice(0, -1) + "\0"), unhex(treeHash(v))]
        : [utf8("100644 " + name + "\0"), unhex(blobHash(v))];
    })));
  }
  function byBytes(a, b) {
    const x = utf8(a), y = utf8(b);
    for (let i = 0; i < Math.min(x.length, y.length); i++) if (x[i] !== y[i]) return x[i] - y[i];
    return x.length - y.length;
  }

  // ---------- เปรียบเทียบข้อความ ----------
  const toLines = (text) => (text === "" ? [] : text.match(/[^\n]*\n|[^\n]+$/g));

  // คืนรายการช่วงที่ต่างกัน [{a, an, b, bn}] (a/b = ตำแหน่งเริ่ม, an/bn = จำนวนบรรทัด)
  function changes(a, b) {
    const n = a.length, m = b.length;
    const L = Array.from({ length: n + 1 }, () => new Uint32Array(m + 1));
    for (let i = n - 1; i >= 0; i--) for (let j = m - 1; j >= 0; j--) L[i][j] = a[i] === b[j] ? L[i + 1][j + 1] + 1 : Math.max(L[i + 1][j], L[i][j + 1]);
    const out = [];
    let i = 0, j = 0;
    while (i < n || j < m) {
      if (i < n && j < m && a[i] === b[j]) { i++; j++; continue; }
      const h = { a: i, an: 0, b: j, bn: 0 };
      while (i < n || j < m) {
        if (i < n && j < m && a[i] === b[j]) break;
        if (j >= m || (i < n && L[i + 1][j] >= L[i][j + 1])) { i++; h.an++; } else { j++; h.bn++; }
      }
      out.push(h);
    }
    // เลื่อนกลุ่มที่เพิ่ม/ลบอย่างเดียวลงล่างสุด เหมือนที่ Git จัดให้อ่านง่าย
    for (let k = 0; k < out.length; k++) {
      const h = out[k], limit = k + 1 < out.length ? out[k + 1] : { a: n, b: m };
      if (h.an && h.bn) continue;
      const lines = h.an ? a : b, at = h.an ? "a" : "b", len = h.an || h.bn;
      while (h[at] + len < lines.length && h[at] + len < limit[at] && lines[h[at]] === lines[h[at] + len]) { h.a++; h.b++; }
    }
    return out;
  }

  function unified(oldText, newText, context = 3) {
    const a = toLines(oldText), b = toLines(newText), list = changes(a, b);
    const out = [];
    const put = (mark, line) => {
      out.push(mark + line.replace(/\n$/, ""));
      if (!line.endsWith("\n")) out.push("\\ No newline at end of file");
    };
    for (let k = 0; k < list.length;) {
      let end = k;
      while (end + 1 < list.length && list[end + 1].a - (list[end].a + list[end].an) <= context * 2) end++;
      const a0 = Math.max(0, list[k].a - context), b0 = list[k].b - (list[k].a - a0);
      const last = list[end], a1 = Math.min(a.length, last.a + last.an + context), b1 = last.b + last.bn + (a1 - last.a - last.an);
      const range = (from, count) => (count === 0 ? from : from + 1) + (count === 1 ? "" : "," + count);
      let title = "";
      for (let i = a0 - 1; i >= 0; i--) if (/^[A-Za-z_$]/.test(a[i])) { title = " " + a[i].trimEnd().slice(0, 80); break; }
      out.push(`@@ -${range(a0, a1 - a0)} +${range(b0, b1 - b0)} @@${title}`);
      let at = a0;
      for (let x = k; x <= end; x++) {
        const h = list[x];
        while (at < h.a) put(" ", a[at++]);
        for (let y = 0; y < h.an; y++) put("-", a[at++]);
        for (let y = 0; y < h.bn; y++) put("+", b[h.b + y]);
      }
      while (at < a1) put(" ", a[at++]);
      k = end + 1;
    }
    return out;
  }

  // รวมไฟล์ 3 ทาง คืน {text, conflict}
  function merge3(base, ours, theirs, label) {
    const o = toLines(base), a = toLines(ours), b = toLines(theirs);
    const ca = changes(o, a), cb = changes(o, b), out = [];
    let i = 0, j = 0, at = 0, conflict = false;
    const copy = (to) => { while (at < to) out.push({ same: [o[at++]] }); };
    const side = (list, lines, from, to) => {      // เนื้อหาฝั่งนั้นที่ตรงกับช่วง [from,to) ของต้นฉบับ
      const first = list[0], last = list[list.length - 1];
      return lines.slice(first.b - (first.a - from), last.b + last.bn + (to - last.a - last.an));
    };
    while (i < ca.length || j < cb.length) {
      const x = ca[i], y = cb[j];
      if (!y || (x && x.a + x.an < y.a)) { copy(x.a); out.push({ same: a.slice(x.b, x.b + x.bn) }); at = x.a + x.an; i++; continue; }
      if (!x || y.a + y.an < x.a) { copy(y.a); out.push({ same: b.slice(y.b, y.b + y.bn) }); at = y.a + y.an; j++; continue; }
      const from = Math.min(x.a, y.a), la = [x], lb = [y];
      let to = Math.max(x.a + x.an, y.a + y.an);
      i++; j++;
      for (;;) {
        if (ca[i] && ca[i].a <= to) { to = Math.max(to, ca[i].a + ca[i].an); la.push(ca[i++]); continue; }
        if (cb[j] && cb[j].a <= to) { to = Math.max(to, cb[j].a + cb[j].an); lb.push(cb[j++]); continue; }
        break;
      }
      copy(from);
      const sa = side(la, a, from, to), sb = side(lb, b, from, to);
      at = to;
      let pa = 0;
      for (const h of changes(sa, sb)) {
        if (h.a > pa) out.push({ same: sa.slice(pa, h.a) });
        out.push({ a: sa.slice(h.a, h.a + h.an), b: sb.slice(h.b, h.b + h.bn) });
        conflict = true;
        pa = h.a + h.an;
      }
      if (pa < sa.length) out.push({ same: sa.slice(pa) });
    }
    copy(o.length);
    // จุดชนที่ห่างกันไม่เกิน 3 บรรทัด Git รวมเป็นจุดเดียว
    const parts = [];
    for (const p of out) {
      const prev = parts[parts.length - 1];
      if (p.same && prev && prev.same) prev.same = prev.same.concat(p.same);
      else if (p.a && parts.length > 1 && prev.same && prev.same.length <= 3 && parts[parts.length - 2].a) {
        const c = parts[parts.length - 2];
        parts.pop();
        c.a = c.a.concat(prev.same, p.a); c.b = c.b.concat(prev.same, p.b);
      } else parts.push(p.same ? { same: p.same.slice() } : p);
    }
    const nl = (lines) => lines.map((l) => (l.endsWith("\n") ? l : l + "\n")).join("");
    const text = parts.map((p) => (p.same ? p.same.join("") : `<<<<<<< HEAD\n${nl(p.a)}=======\n${nl(p.b)}>>>>>>> ${label}\n`)).join("");
    return { text, conflict };
  }

  // ---------- ตัวจำลอง ----------
  class Fail extends Error {}
  const fail = (msg) => { throw new Fail(msg); };
  const plural = (n, word) => `${n} ${word}${n === 1 ? "" : "s"}`;
  const short = (hash) => hash.slice(0, 7);

  function createGit(options = {}) {
    const HOME = "/home";
    const clock = options.now || (() => Math.floor(Date.now() / 1000));
    let offset = 0;                                        // ให้แต่ละคำสั่งห่างกัน 1 นาที
    const now = () => clock() + (options.now ? 0 : offset);
    const files = new Map(), dirs = new Set([HOME]), repos = new Map(), servers = new Map();
    const globalConfig = new Map([["user.name", "Student"], ["user.email", "student@example.com"], ["init.defaultBranch", "main"]]);
    let cwd = HOME + "/" + (options.dir || "team-web");
    dirs.add(cwd);
    let out = [], open = null;
    const say = (text) => { for (const line of String(text).split("\n")) out.push({ kind: "", text: line }); };
    const warn = (text) => { for (const line of String(text).split("\n")) out.push({ kind: "err", text: line }); };
    const note = (text) => out.push({ kind: "muted", text });

    // ----- พาธ -----
    const abs = (p) => {
      const parts = (p.startsWith("~") ? HOME + p.slice(1) : p.startsWith("/") ? p : cwd + "/" + p).split("/");
      const r = [];
      for (const x of parts) { if (x === "..") r.pop(); else if (x && x !== ".") r.push(x); }
      return "/" + r.join("/");
    };
    const isDir = (p) => dirs.has(p);
    const writeFile = (p, text) => {
      if (isDir(p)) fail(`bash: ${p.split("/").pop()}: Is a directory`);
      const parent = p.slice(0, p.lastIndexOf("/"));
      if (!isDir(parent)) fail(`bash: ${p.replace(cwd + "/", "")}: No such file or directory`);
      files.set(p, text);
    };
    const makeDirs = (p) => { let at = ""; for (const x of p.split("/").slice(1)) { at += "/" + x; dirs.add(at); } };
    const rootOf = () => {
      let at = cwd;
      while (at) { if (repos.has(at)) return at; at = at.slice(0, at.lastIndexOf("/")); }
      return null;
    };
    const getRepo = () => repos.get(rootOf()) || fail("fatal: not a git repository (or any of the parent directories): .git");

    // ----- คลังข้อมูล -----
    const config = (key) => {
      const r = repos.get(rootOf());
      return (r && r.config.get(key)) || globalConfig.get(key);
    };
    const headHash = (r) => (r.head.ref ? r.branches.get(r.head.ref) : r.head.hash) || null;
    const treeOf = (r, hash) => (hash ? r.commits.get(hash).tree : new Map());
    const setHead = (r, hash) => { if (r.head.ref) r.branches.set(r.head.ref, hash); else r.head.hash = hash; };
    const ignored = (r, path) => {
      const rules = (files.get(r.root + "/.gitignore") || "").split("\n").map((x) => x.trim()).filter((x) => x && !x.startsWith("#"));
      let hit = false;
      for (let rule of rules) {
        const not = rule.startsWith("!");
        if (not) rule = rule.slice(1);
        const dirOnly = rule.endsWith("/");
        rule = rule.replace(/\/$/, "");
        const fixed = rule.includes("/");
        const re = new RegExp("^" + rule.replace(/^\//, "").replace(/[.+^${}()|[\]\\]/g, "\\$&").replace(/\*\*\/?/g, "\0").replace(/\*/g, "[^/]*").replace(/\?/g, "[^/]").replace(/\0/g, ".*") + "$");
        const parts = path.split("/");
        for (let i = 1; i <= parts.length; i++) {
          if (i === parts.length && dirOnly) break;
          if (re.test(fixed ? parts.slice(0, i).join("/") : parts[i - 1])) { hit = !not; break; }
        }
      }
      return hit;
    };
    const worktree = (r) => {
      const m = new Map();
      for (const [p, text] of files) if (p.startsWith(r.root + "/")) m.set(p.slice(r.root.length + 1), text);
      return new Map([...m].sort((x, y) => byBytes(x[0], y[0])));
    };
    const quote = (path) => (/[^\x20-\x7e]|["\\]/.test(path)
      ? '"' + [...utf8(path)].map((c) => (c === 34 || c === 92 ? "\\" + String.fromCharCode(c) : c < 32 || c > 126 ? "\\" + c.toString(8).padStart(3, "0") : String.fromCharCode(c))).join("") + '"' : path);
    const fromCwd = (r, path) => {
      const here = cwd === r.root ? [] : cwd.slice(r.root.length + 1).split("/"), to = path.split("/");
      let i = 0;
      while (i < here.length && i < to.length - 1 && here[i] === to[i]) i++;
      return quote("../".repeat(here.length - i) + to.slice(i).join("/")) || "./";
    };
    // เลือกไฟล์ตามที่พิมพ์ (ชื่อไฟล์ โฟลเดอร์ . หรือ *.html)
    const pick = (r, spec, paths) => {
      const full = abs(spec);
      if (full !== r.root && !full.startsWith(r.root + "/")) fail(`fatal: ${spec}: '${spec}' is outside repository`);
      const rel = full === r.root ? "" : full.slice(r.root.length + 1);
      if (rel === "") return [...paths];
      const re = new RegExp("^" + rel.replace(/[.+^${}()|[\]\\]/g, "\\$&").replace(/\*/g, ".*").replace(/\?/g, ".") + "(/.*)?$");
      return [...paths].filter((p) => re.test(p));
    };

    const newRepo = (root, branch) => {
      const r = { root, commits: new Map(), branches: new Map(), tags: new Map(), head: { ref: branch }, index: new Map(), config: new Map(), mergeHead: null, mergeMsg: null, clashed: [], unmerged: new Set(), kind: new Map(),
        remotes: new Map(), tracking: new Map(), upstream: new Map(), remoteHead: new Map() };
      repos.set(root, r);
      return r;
    };

    function resolve(r, name) {
      const m = /^(.*?)((?:[~^]\d*)*)$/.exec(name);
      let hash = m[1] === "HEAD" || m[1] === "@" ? headHash(r) : r.branches.get(m[1]) || r.tags.get(m[1]) || r.tracking.get(m[1]) || r.tracking.get(r.remoteHead.get(m[1]));
      if (!hash && /^[0-9a-f]{4,40}$/.test(m[1])) {
        const hit = [...r.commits.keys()].filter((h) => h.startsWith(m[1]));
        if (hit.length === 1) hash = hit[0];
      }
      for (const step of m[2].match(/[~^]\d*/g) || []) {
        if (!hash) break;
        const n = step.length > 1 ? Number(step.slice(1)) : 1;
        if (step[0] === "^") hash = n === 0 ? hash : r.commits.get(hash).parents[n - 1];
        else for (let i = 0; i < n && hash; i++) hash = r.commits.get(hash).parents[0];
      }
      return hash || null;
    }
    const need = (r, name) => resolve(r, name) || fail(`fatal: ambiguous argument '${name}': unknown revision or path not in the working tree.\nUse '--' to separate paths from revisions, like this:\n'git <command> [<revision>...] -- [<file>...]'`);
    const ancestors = (r, hash) => {
      const seen = new Set(), todo = [hash];
      while (todo.length) {
        const h = todo.pop();
        if (!h || seen.has(h)) continue;
        seen.add(h);
        todo.push(...r.commits.get(h).parents);
      }
      return seen;
    };
    function mergeBase(r, a, b) {
      const common = [...ancestors(r, a)].filter((h) => ancestors(r, b).has(h));
      return common.find((h) => !common.some((x) => x !== h && ancestors(r, x).has(h))) || null;
    }

    const ident = () => {
      const name = config("user.name"), email = config("user.email");
      if (!name || !email) fail('Author identity unknown\n\n*** Please tell me who you are.\n\nRun\n\n  git config --global user.email "you@example.com"\n  git config --global user.name "Your Name"\n\nto set your account\'s default identity.\nOmit --global to set the identity only in this repository.');
      return { name, email, time: now() };
    };
    function addCommit(r, tree, parents, message, author) {
      const who = ident(), by = author || who;
      const line = (w) => `${w.name} <${w.email}> ${w.time} +0700`;
      const body = `tree ${treeHash(tree)}\n${parents.map((p) => `parent ${p}\n`).join("")}author ${line(by)}\ncommitter ${line(who)}\n\n${message}\n`;
      const hash = objectHash("commit", utf8(body));
      r.commits.set(hash, { hash, tree: new Map(tree), parents, message, author: by, time: who.time, order: r.commits.size });
      setHead(r, hash);
      return hash;
    }

    // ----- ความต่างระหว่าง 2 ชุดไฟล์ -----
    function compare(before, after, renames = true) {
      const list = [];
      for (const p of [...new Set([...before.keys(), ...after.keys()])].sort(byBytes)) {
        if (!before.has(p)) list.push({ type: "A", path: p, old: "", now: after.get(p) });
        else if (!after.has(p)) list.push({ type: "D", path: p, old: before.get(p), now: "" });
        else if (before.get(p) !== after.get(p)) list.push({ type: "M", path: p, old: before.get(p), now: after.get(p) });
      }
      if (renames) for (const add of list.filter((x) => x.type === "A" && x.now)) {
        const gone = list.find((x) => x.type === "D" && x.old === add.now);
        if (gone) { add.type = "R"; add.from = gone.path; add.old = gone.old; list.splice(list.indexOf(gone), 1); }
      }
      return list;
    }
    function printDiff(list) {
      for (const d of list) {
        const a = d.from || d.path;
        const q = (pre, p) => quote(pre + p);
        say(`diff --git ${q("a/", a)} ${q("b/", d.path)}`);
        if (d.type === "R") { say(`similarity index 100%\nrename from ${quote(a)}\nrename to ${quote(d.path)}`); continue; }
        if (d.type === "A") say("new file mode 100644");
        if (d.type === "D") say("deleted file mode 100644");
        const id = (gone, text) => (gone ? "0000000" : short(blobHash(text)));
        say(`index ${id(d.type === "A", d.old)}..${id(d.type === "D", d.now)}${d.type === "M" ? " 100644" : ""}`);
        const lines = unified(d.old, d.now);
        if (!lines.length) continue;
        say(`--- ${d.type === "A" ? "/dev/null" : q("a/", a)}`);
        say(`+++ ${d.type === "D" ? "/dev/null" : q("b/", d.path)}`);
        for (const l of lines) out.push({ kind: l[0] === "+" ? "add" : l[0] === "-" ? "del" : l[0] === "@" ? "hunk" : "", text: l });
      }
    }
    const count = (d) => (d.type === "R" ? [0, 0] : changes(toLines(d.old), toLines(d.now)).reduce((s, h) => [s[0] + h.bn, s[1] + h.an], [0, 0]));
    function totals(list) {
      const [add, del] = list.map(count).reduce((s, c) => [s[0] + c[0], s[1] + c[1]], [0, 0]);
      let text = ` ${plural(list.length, "file")} changed`;
      if (add || !del) text += `, ${plural(add, "insertion")}(+)`;
      if (del || !add) text += `, ${plural(del, "deletion")}(-)`;
      say(text);
    }
    function modes(list) {
      for (const d of list) {
        if (d.type === "A") say(` create mode 100644 ${quote(d.path)}`);
        if (d.type === "D") say(` delete mode 100644 ${quote(d.path)}`);
        if (d.type === "R") say(` rename ${quote(d.from)} => ${quote(d.path)} (100%)`);
      }
    }
    function stat(list, withModes = true) {
      if (!list.length) return;
      const rows = list.map((d) => ({ name: d.from ? `${d.from} => ${d.path}` : quote(d.path), c: count(d) }));
      const name = Math.max(...rows.map((x) => x.name.length)), most = Math.max(...rows.map((x) => x.c[0] + x.c[1]));
      const num = Math.max(String(most).length, 1), room = Math.max(10, 80 - name - num - 6);
      const scale = (n) => (most <= room ? n : n ? 1 + Math.floor((n * (room - 1)) / most) : 0);
      for (const x of rows) say((` ${x.name.padEnd(name)} | ${String(x.c[0] + x.c[1]).padStart(num)} ` + "+".repeat(scale(x.c[0])) + "-".repeat(scale(x.c[1]))).trimEnd());
      totals(list);
      if (withModes) modes(list);
    }

    // ----- สถานะ -----
    function states(r) {
      const work = worktree(r), staged = compare(treeOf(r, headHash(r)), r.index).filter((d) => !r.unmerged.has(d.path));
      const unstaged = [...r.index].filter(([p, t]) => !r.unmerged.has(p) && work.get(p) !== t).map(([p]) => ({ type: work.has(p) ? "M" : "D", path: p })).sort((x, y) => byBytes(x.path, y.path));
      const untracked = new Set();
      for (const p of work.keys()) {
        if (r.index.has(p) || r.unmerged.has(p) || ignored(r, p)) continue;
        const parts = p.split("/");
        let shown = p;
        for (let i = 1; i < parts.length; i++) {       // โฟลเดอร์ที่ไม่มีไฟล์ใน Git เลย แสดงเป็นชื่อโฟลเดอร์
          const dir = parts.slice(0, i).join("/") + "/";
          if (![...r.index.keys(), ...r.unmerged].some((x) => x.startsWith(dir))) { shown = dir; break; }
        }
        untracked.add(shown);
      }
      return { work, staged, unstaged, untracked: [...untracked] };
    }
    const LABEL = { A: "new file:   ", M: "modified:   ", D: "deleted:    ", R: "renamed:    " };

    // เทียบกิ่งปัจจุบันกับกิ่งบนเซิร์ฟเวอร์ที่ติดตามอยู่
    function aheadBehind(r, gap) {
      const up = r.head.ref && r.upstream.get(r.head.ref), mine = headHash(r), theirs = up && r.tracking.get(up);
      if (!up || !mine) return;
      if (!theirs) { say(`Your branch is based on '${up}', but the upstream is gone.\n  (use "git branch --unset-upstream" to fixup)`); if (gap) say(""); return; }
      const a = ancestors(r, mine), b = ancestors(r, theirs), ahead = [...a].filter((h) => !b.has(h)).length, behind = [...b].filter((h) => !a.has(h)).length;
      if (!ahead && !behind) say(`Your branch is up to date with '${up}'.`);
      else if (!behind) say(`Your branch is ahead of '${up}' by ${plural(ahead, "commit")}.\n  (use "git push" to publish your local commits)`);
      else if (!ahead) say(`Your branch is behind '${up}' by ${plural(behind, "commit")}, and can be fast-forwarded.\n  (use "git pull" to update your local branch)`);
      else say(`Your branch and '${up}' have diverged,\nand have ${ahead} and ${behind} different commits each, respectively.\n  (use "git pull" if you want to integrate the remote branch with yours)`);
      if (gap) say("");
    }

    function status(args) {
      const r = getRepo(), s = states(r), head = headHash(r);
      if (args.includes("-s") || args.includes("--short")) {
        const rows = new Map();
        for (const d of s.staged) rows.set(d.path, [d.type, " ", d.from]);
        for (const d of s.unstaged) rows.set(d.path, [(rows.get(d.path) || [" "])[0], d.type]);
        for (const p of r.unmerged) rows.set(p, ["U", "U"]);
        for (const [p, [x, y, from]] of [...rows].sort((a, b) => byBytes(a[0], b[0]))) say(`${x}${y} ${from ? fromCwd(r, from) + " -> " : ""}${fromCwd(r, p)}`);
        for (const p of s.untracked) say(`?? ${fromCwd(r, p)}`);
        return;
      }
      say(r.head.ref ? `On branch ${r.head.ref}` : `HEAD detached ${r.head.name === short(r.head.hash) || r.tags.get(r.head.name) === r.head.hash ? "at" : "from"} ${r.head.name}`);
      aheadBehind(r, true);
      if (r.mergeHead) {
        if (r.unmerged.size) say('You have unmerged paths.\n  (fix conflicts and run "git commit")\n  (use "git merge --abort" to abort the merge)\n');
        else say('All conflicts fixed but you are still merging.\n  (use "git commit" to conclude merge)\n');
      }
      if (!head) say("\nNo commits yet\n");
      if (s.staged.length) {
        say("Changes to be committed:");
        if (!r.mergeHead) say(head ? '  (use "git restore --staged <file>..." to unstage)' : '  (use "git rm --cached <file>..." to unstage)');
        for (const d of s.staged) say("\t" + LABEL[d.type] + (d.from ? fromCwd(r, d.from) + " -> " : "") + fromCwd(r, d.path));
        say("");
      }
      if (r.unmerged.size) {
        say("Unmerged paths:\n  " + ([...r.unmerged].some((p) => r.kind.get(p).startsWith("deleted")) ? '(use "git add/rm <file>..." as appropriate to mark resolution)' : '(use "git add <file>..." to mark resolution)'));
        for (const p of [...r.unmerged].sort(byBytes)) say("\t" + (r.kind.get(p) + ":").padEnd(17) + fromCwd(r, p));
        say("");
      }
      if (s.unstaged.length) {
        const del = s.unstaged.some((d) => d.type === "D");
        say(`Changes not staged for commit:\n  (use "git add${del ? "/rm" : ""} <file>..." to update what will be committed)\n  (use "git restore <file>..." to discard changes in working directory)`);
        for (const d of s.unstaged) say("\t" + LABEL[d.type] + fromCwd(r, d.path));
        say("");
      }
      if (s.untracked.length) {
        say('Untracked files:\n  (use "git add <file>..." to include in what will be committed)');
        for (const p of s.untracked) say("\t" + fromCwd(r, p));
        say("");
      }
      if (s.staged.length) return;
      if (s.unstaged.length || r.unmerged.size) say('no changes added to commit (use "git add" and/or "git commit -a")');
      else if (s.untracked.length) say('nothing added to commit but untracked files present (use "git add" to track)');
      else if (!r.mergeHead) say(head ? "nothing to commit, working tree clean" : 'nothing to commit (create/copy files and use "git add" to track)');
    }

    // ----- เปลี่ยนไฟล์ในโฟลเดอร์ให้ตรงกับ commit -----
    function writeWork(r, path, text) {
      const full = r.root + "/" + path;
      if (text === undefined) {
        files.delete(full);
        let dir = full.slice(0, full.lastIndexOf("/"));
        while (dir !== r.root && ![...files.keys(), ...dirs].some((p) => p.startsWith(dir + "/"))) { dirs.delete(dir); dir = dir.slice(0, dir.lastIndexOf("/")); }
      } else { makeDirs(full.slice(0, full.lastIndexOf("/"))); files.set(full, text); }
    }
    // ไฟล์ที่แก้ค้างไว้และจะถูกเขียนทับ
    function blocked(r, target) {
      const head = treeOf(r, headHash(r)), work = worktree(r), dirty = [], lost = [];
      for (const p of new Set([...head.keys(), ...target.keys()])) {
        if (head.get(p) === target.get(p)) continue;
        const inIndex = r.index.get(p), inWork = work.get(p);
        if (!r.index.has(p) && !head.has(p)) { if (work.has(p) && inWork !== target.get(p)) lost.push(p); continue; }
        if (inIndex === target.get(p) && inWork === inIndex) continue;
        if (inIndex !== head.get(p) || (inWork !== inIndex && work.has(p))) dirty.push(p);
      }
      return { dirty: dirty.sort(byBytes), lost: lost.sort(byBytes) };
    }
    function moveTo(r, target, verb) {
      const { dirty, lost } = blocked(r, target);
      const tail = verb === "merge" ? "merge" : "switch branches";
      if (dirty.length) fail(`error: Your local changes to the following files would be overwritten by ${verb}:\n${dirty.map((p) => "\t" + p).join("\n")}\nPlease commit your changes or stash them before you ${tail}.\nAborting`);
      if (lost.length) fail(`error: The following untracked working tree files would be overwritten by ${verb}:\n${lost.map((p) => "\t" + p).join("\n")}\nPlease move or remove them before you ${tail}.\nAborting`);
      const head = treeOf(r, headHash(r));
      for (const p of new Set([...head.keys(), ...target.keys()])) {
        if (head.get(p) === target.get(p)) continue;
        writeWork(r, p, target.get(p));
        if (target.has(p)) r.index.set(p, target.get(p)); else r.index.delete(p);
      }
    }
    const clearMerge = (r) => { r.mergeHead = null; r.mergeMsg = null; r.clashed = []; r.unmerged.clear(); r.kind.clear(); };

    // ----- log -----
    function decorate(r, hash) {
      const head = headHash(r), names = [];
      if (hash === head) names.push(r.head.ref ? "HEAD -> " + r.head.ref : "HEAD");
      for (const [n, h] of [...r.tags].sort((a, b) => byBytes(b[0], a[0]))) if (h === hash) names.push("tag: " + n);
      const remote = [...r.tracking, ...[...r.remoteHead].map(([n, to]) => [n + "/HEAD", r.tracking.get(to)])];
      for (const [n, h] of remote.sort((a, b) => byBytes(b[0], a[0]))) if (h === hash) names.push(n);
      for (const [n, h] of [...r.branches].sort((a, b) => byBytes(b[0], a[0]))) if (h === hash && n !== r.head.ref) names.push(n);
      return names.length ? ` (${names.join(", ")})` : "";
    }
    function order(r, tips, topo) {
      const all = new Set(tips.flatMap((t) => [...ancestors(r, t)]));
      const C = (h) => r.commits.get(h);
      if (!topo) {
        const seen = new Set(tips), todo = [...new Set(tips)], list = [];
        while (todo.length) {
          let best = 0;
          for (let i = 1; i < todo.length; i++) if (C(todo[i]).time > C(todo[best]).time) best = i;
          const h = todo.splice(best, 1)[0];
          list.push(h);
          for (const p of C(h).parents) if (!seen.has(p)) { seen.add(p); todo.push(p); }
        }
        return list;
      }
      const waiting = new Map([...all].map((h) => [h, 0]));
      for (const h of all) for (const p of C(h).parents) waiting.set(p, waiting.get(p) + 1);
      const stack = [...new Set(tips)].filter((h) => waiting.get(h) === 0).sort((a, b) => C(a).time - C(b).time), list = [];
      while (stack.length) {
        const h = stack.pop();
        list.push(h);
        for (const p of C(h).parents) { waiting.set(p, waiting.get(p) - 1); if (waiting.get(p) === 0) stack.push(p); }
      }
      return list;
    }
    const dateText = (t) => {
      const d = new Date((t + 7 * 3600) * 1000), p = (n) => String(n).padStart(2, "0");
      return { long: `${["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"][d.getUTCDay()]} ${["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"][d.getUTCMonth()]} ${d.getUTCDate()} ${p(d.getUTCHours())}:${p(d.getUTCMinutes())}:${p(d.getUTCSeconds())} ${d.getUTCFullYear()} +0700`,
        iso: `${d.getUTCFullYear()}-${p(d.getUTCMonth() + 1)}-${p(d.getUTCDate())} ${p(d.getUTCHours())}:${p(d.getUTCMinutes())}:${p(d.getUTCSeconds())} +0700` };
    };
    const header = (r, c) => [`commit ${c.hash}${decorate(r, c.hash)}`, ...(c.parents.length > 1 ? ["Merge: " + c.parents.map(short).join(" ")] : []),
      `Author: ${c.author.name} <${c.author.email}>`, `Date:   ${dateText(c.author.time).long}`, "", ...c.message.split("\n").map((l) => (l ? "    " + l : ""))];

    function log(args) {
      const r = getRepo(), revs = [];
      let limit = Infinity, paths = null, oneline = false, graph = false, all = false, patch = false, stats = false, author = null, grep = null, minus = null;
      for (let i = 0; i < args.length; i++) {
        const a = args[i];
        if (a === "--") { paths = args.slice(i + 1); break; }
        if (a === "--oneline") oneline = true;
        else if (a === "--graph") graph = true;
        else if (a === "--all") all = true;
        else if (a === "-p" || a === "--patch") patch = true;
        else if (a === "--stat") stats = true;
        else if (a === "--decorate") continue;
        else if (a === "-n") limit = Number(args[++i]);
        else if (/^-n?\d+$/.test(a)) limit = Number(a.replace(/^-n?/, ""));
        else if (a.startsWith("--author=")) author = a.slice(9);
        else if (a.startsWith("--grep=")) grep = a.slice(7);
        else if (a.startsWith("-")) fail(`fatal: unrecognized argument: ${a}`);
        else if (/^(|.*[^.])\.\.([^./].*)?$/.test(a)) { const [x, y] = a.split(".."); minus = ancestors(r, need(r, x || "HEAD")); revs.push(y || "HEAD"); }
        else if (resolve(r, a)) revs.push(a);
        else if (files.has(abs(a)) || [...r.index.keys()].some((p) => r.root + "/" + p === abs(a))) (paths = paths || []).push(a);
        else need(r, a);
      }
      const head = headHash(r);
      if (!head && !all) fail(`fatal: your current branch '${r.head.ref}' does not have any commits yet`);
      const tips = all ? [...r.branches.values(), ...r.tags.values(), ...r.tracking.values(), ...(head ? [head] : [])] : (revs.length ? revs : ["HEAD"]).map((x) => need(r, x));
      let list = order(r, tips, graph).map((h) => r.commits.get(h));
      if (minus) list = list.filter((c) => !minus.has(c.hash));
      const diffOf = (c) => {
        const d = compare(treeOf(r, c.parents[0]), c.tree);
        return paths ? d.filter((x) => paths.some((p) => pick(r, p, [x.path]).length)) : d;
      };
      if (paths) list = list.filter((c) => (c.parents.length > 1 ? false : diffOf(c).length));
      if (author) list = list.filter((c) => new RegExp(author).test(`${c.author.name} <${c.author.email}>`));
      if (grep) list = list.filter((c) => new RegExp(grep).test(c.message));
      const draw = graph ? graphLines(list) : null;
      list = list.slice(0, limit);
      list.forEach((c, i) => {
        let body = oneline ? [short(c.hash) + decorate(r, c.hash) + " " + c.message.split("\n")[0]] : header(r, c);
        if ((patch || stats) && c.parents.length < 2) {
          const keep = out;
          out = [];
          if (stats) stat(diffOf(c), false); else printDiff(diffOf(c));
          const extra = out;
          out = keep;
          if (!oneline) body.push("");
          if (!draw) {
            if (i && !oneline) say("");
            body.forEach((l) => say(l));
            out.push(...extra);
            return;
          }
          body = body.concat(extra.map((x) => x.text));
        }
        if (draw) draw(c, body, i === list.length - 1, oneline).forEach((l) => say(l));
        else { if (i && !oneline) say(""); body.forEach((l) => say(l)); }
      });
    }

    // เส้นกราฟแบบตัวอักษรของ git log --graph
    function graphLines(list) {
      const shown = new Set(list.map((c) => c.hash));
      let cols = [];
      return (c, body, last, oneline) => {
        let at = cols.indexOf(c.hash);
        if (at < 0) { at = cols.length; cols.push(c.hash); }
        const parents = c.parents.filter((p) => shown.has(p)), rows = [];
        const bars = (arr) => arr.map(() => "|").join(" ");
        const merge = parents.length > 1;
        const before = cols.slice();
        rows.push(cols.map((_, i) => (i === at ? "*" : "|")).join(" ") + (merge ? "  " : ""));
        let next = before.slice();
        if (merge) {
          const second = next.indexOf(parents[1]);
          next[at] = parents[0];
          if (second < 0 || second === at) next.splice(at + 1, 0, parents[1]);
          rows.push(before.slice(0, at).map(() => "| ").join("") + "|\\" + before.slice(at + 1).map(() => " \\").join("") + " ");
        } else if (parents.length) next[at] = parents[0];
        else next.splice(at, 1);
        // รวมเส้นที่ชี้ไป commit เดียวกัน
        const joins = [];
        for (;;) {
          const dup = next.findIndex((h, i) => next.indexOf(h) < i);
          if (dup < 0) break;
          const target = next.indexOf(next[dup]);
          for (let pos = dup; pos > target; pos--) {
            const row = new Array(next.length * 2).fill(" ");
            for (let x = 0; x < dup; x++) row[x * 2] = "|";
            for (let x = dup + 1; x < next.length; x++) if (pos === dup) row[x * 2 - 1] = "/"; else row[(x - 1) * 2] = "|";
            row[pos * 2 - 1] = "/";
            joins.push(row.join(""));
          }
          next.splice(dup, 1);
        }
        cols = next;
        const wide = Math.max(before.length, cols.length, 1) * 2;
        const lines = [], pad = () => (cols.length ? bars(cols) + " " : "  ");
        lines.push(rows[0] + " " + body[0]);
        const tail = rows.slice(1).concat(joins);
        for (const l of body.slice(1)) lines.push((tail.shift() || pad()).trimEnd().padEnd(wide) + l);
        lines.push(...tail);
        if (!oneline && !last && !tail.length) lines.push(pad());
        return lines.map((l) => l.trimEnd());
      };
    }

    // ----- merge -----
    function merge(args, pulled) {
      const r = getRepo();
      let name = null, message = null, noFf = false;
      for (let i = 0; i < args.length; i++) {
        if (args[i] === "--abort") {
          if (!r.mergeHead) fail("fatal: There is no merge to abort (MERGE_HEAD missing).");
          const head = treeOf(r, headHash(r));
          for (const p of new Set([...r.index.keys(), ...r.unmerged, ...head.keys()])) writeWork(r, p, head.get(p));
          r.index = new Map(head);
          return clearMerge(r);
        }
        if (args[i] === "-m") message = args[++i];
        else if (args[i] === "--no-ff") noFf = true;
        else if (args[i] === "--no-edit") continue;
        else if (args[i].startsWith("-")) fail(`error: unknown option \`${args[i].replace(/^-+/, "")}'`);
        else name = args[i];
      }
      if (pulled) name = pulled.hash;
      if (!name) name = r.upstream.get(r.head.ref);
      if (!name) fail("fatal: No remote for the current branch.");
      if (r.mergeHead) fail(r.unmerged.size ? "error: Merging is not possible because you have unmerged files.\nhint: Fix them up in the work tree, and then use 'git add/rm <file>'\nhint: as appropriate to mark resolution and make a commit.\nfatal: Exiting because of an unresolved conflict."
        : "fatal: You have not concluded your merge (MERGE_HEAD exists).\nPlease, commit your changes before you merge.");
      const theirs = resolve(r, name) || fail(`merge: ${name} - not something we can merge`), ours = headHash(r);
      const base = mergeBase(r, ours, theirs);
      if (base === theirs) return say("Already up to date.");
      if (!base) fail("fatal: refusing to merge unrelated histories");
      const before = treeOf(r, ours);
      if (base === ours && !noFf) {
        const keep = out;
        out = [];
        moveTo(r, treeOf(r, theirs), "merge");
        out = keep;
        say(`Updating ${short(ours)}..${short(theirs)}\nFast-forward`);
        setHead(r, theirs);
        return stat(compare(before, treeOf(r, theirs)));
      }
      const B = treeOf(r, base), T = treeOf(r, theirs), result = new Map(before), clash = new Map(), added = new Map();
      const lines = [];
      for (const p of [...new Set([...B.keys(), ...before.keys(), ...T.keys()])].sort(byBytes)) {
        const [b, o, t] = [B.get(p), before.get(p), T.get(p)];
        if (o === t || t === b) continue;
        if (o === b) { if (t === undefined) result.delete(p); else result.set(p, t); continue; }
        if (o === undefined || t === undefined) {
          const gone = o === undefined ? "HEAD" : name, kept = o === undefined ? name : "HEAD";
          lines.push(`CONFLICT (modify/delete): ${p} deleted in ${gone} and modified in ${kept}.  Version ${kept} of ${p} left in tree.`);
          clash.set(p, o === undefined ? t : o);
          added.set(p, o === undefined ? "deleted by us" : "deleted by them");
          continue;
        }
        const m = merge3(b || "", o, t, name);
        lines.push(`Auto-merging ${p}`);
        if (m.conflict) { lines.push(`CONFLICT (${b === undefined ? "add/add" : "content"}): Merge conflict in ${p}`); clash.set(p, m.text); added.set(p, b === undefined ? "both added" : "both modified"); }
        else result.set(p, m.text);
      }
      const target = new Map([...result, ...clash]);
      moveTo(r, target, "merge");
      lines.forEach((l) => say(l));
      const into = r.head.ref && r.head.ref !== "main" && r.head.ref !== "master" ? ` into ${r.head.ref}` : "";
      const msg = message || (pulled ? pulled.title : r.tracking.has(name) && !r.branches.has(name) ? `Merge remote-tracking branch '${name}'` : r.tags.has(name) && !r.branches.has(name) ? `Merge tag '${name}'` : r.branches.has(name) ? `Merge branch '${name}'` : `Merge commit '${name}'`) + into;
      if (clash.size) {
        for (const p of clash.keys()) { r.unmerged.add(p); r.index.delete(p); r.kind.set(p, added.get(p)); }
        r.mergeHead = theirs; r.mergeMsg = msg; r.clashed = [...r.unmerged].sort(byBytes);
        return say("Automatic merge failed; fix conflicts and then commit the result.");
      }
      addCommit(r, result, [ours, theirs], msg);
      say("Merge made by the 'ort' strategy.");
      stat(compare(before, result));
    }

    // ----- คำสั่ง git อื่น ๆ -----
    const commands = {
      init(args) {
        const name = args.filter((a) => !a.startsWith("-"))[0], b = args.indexOf("-b");
        const root = name && args[b + 1] !== name ? abs(name) : cwd;
        makeDirs(root);
        if (repos.has(root)) return say(`Reinitialized existing Git repository in ${root}/.git/`);
        newRepo(root, b >= 0 ? args[b + 1] : config("init.defaultBranch") || "master");
        say(`Initialized empty Git repository in ${root}/.git/`);
      },
      config(args) {
        const scope = args.includes("--global") ? globalConfig : args.includes("--local") ? getRepo().config : null;
        const rest = args.filter((a) => !["--global", "--local", "--get", "set", "get"].includes(a));
        if (rest[0] === "--list" || rest[0] === "-l" || rest[0] === "list") {
          const r = repos.get(rootOf()), all = scope ? [...scope] : [...globalConfig, ...(r ? r.config : [])];
          return all.forEach(([k, v]) => say(`${k.toLowerCase()}=${v}`));
        }
        if (rest[0] === "--unset") return void (scope || getRepo().config).delete(rest[1]);
        if (!rest[0] || !rest[0].includes(".")) fail(`error: key does not contain a section: ${rest[0] || ""}`);
        if (rest.length === 1) { const v = scope ? scope.get(rest[0]) : config(rest[0]); return v === undefined ? undefined : say(v); }
        if (rest.length > 2) fail("error: too many arguments (ข้อความที่มีช่องว่างต้องอยู่ในเครื่องหมายคำพูด \" \")");
        (scope || getRepo().config).set(rest[0], rest[1]);
      },
      status,
      add(args) {
        const r = getRepo(), work = worktree(r), force = args.includes("-f");
        let specs = args.filter((a) => !a.startsWith("-"));
        if (args.includes("-A") || args.includes("--all")) specs = [r.root];
        if (!specs.length) { warn("Nothing specified, nothing added.\nhint: Maybe you wanted to say 'git add .'?"); return; }
        const known = new Set([...work.keys(), ...r.index.keys(), ...r.unmerged]), chosen = new Set(), skipped = [];
        for (const s of specs) {
          const hit = pick(r, s, known);
          if (!hit.length && s !== "." && !isDir(abs(s))) fail(`fatal: pathspec '${s}' did not match any files`);
          for (const p of hit) {
            if (!force && ignored(r, p) && !r.index.has(p)) { if (r.root + "/" + p === abs(s)) skipped.push(p); } else chosen.add(p);
          }
        }
        for (const p of chosen) {
          if (work.has(p)) r.index.set(p, work.get(p)); else r.index.delete(p);
          r.unmerged.delete(p);
        }
        if (skipped.length) warn(`The following paths are ignored by one of your .gitignore files:\n${skipped.join("\n")}\nhint: Use -f if you really want to add them.\nhint: Disable this message with "git config set advice.addIgnoredFile false"`);
      },
      commit(args) {
        const r = getRepo(), msgs = [];
        let all = false, amend = false, noEdit = false, empty = false;
        for (let i = 0; i < args.length; i++) {
          const a = args[i];
          if (a === "-m" || a === "--message" || a === "-am") { if (a === "-am") all = true; if (args[i + 1] === undefined) fail(`error: switch \`m' requires a value`); msgs.push(args[++i]); }
          else if (a === "-a" || a === "--all") all = true;
          else if (a === "--amend") amend = true;
          else if (a === "--no-edit") noEdit = true;
          else if (a === "--allow-empty") empty = true;
          else if (a.startsWith("-")) fail(`error: unknown option \`${a.replace(/^-+/, "")}'`);
          else fail(`error: pathspec '${a}' did not match any file(s) known to git`);
        }
        if (all) { const work = worktree(r); for (const p of [...r.index.keys(), ...r.unmerged]) if (work.has(p)) r.index.set(p, work.get(p)); else r.index.delete(p); r.unmerged.clear(); }
        if (r.unmerged.size) fail(`${[...r.unmerged].sort(byBytes).map((p) => "U\t" + p).join("\n")}\nerror: Committing is not possible because you have unmerged files.\nhint: Fix them up in the work tree, and then use 'git add/rm <file>'\nhint: as appropriate to mark resolution and make a commit.\nfatal: Exiting because of an unresolved conflict.`);
        const head = headHash(r), old = amend ? r.commits.get(head) || fail("fatal: You have nothing to amend.") : null;
        const parents = old ? old.parents : [head, r.mergeHead].filter(Boolean), before = treeOf(r, old ? old.parents[0] : head);
        const list = compare(before, r.index);
        if (!list.length && !r.mergeHead && !empty && !old) return status([]);
        let message = msgs.join("\n\n").trim();
        if (!message && r.mergeMsg) message = r.mergeMsg + (noEdit && r.clashed.length ? `\n\n# Conflicts:\n${r.clashed.map((p) => "#\t" + p).join("\n")}` : "");
        if (!message && old && noEdit) message = old.message;
        if (!message && msgs.length) fail("Aborting commit due to empty commit message.");
        if (!message) { note('ในเครื่องจริง Git จะเปิดโปรแกรมแก้ข้อความให้พิมพ์ ที่นี่ให้ใช้ git commit -m "ข้อความ"'); return; }
        const merging = !!r.mergeHead, hash = addCommit(r, r.index, parents, message, old ? old.author : null);
        clearMerge(r);
        say(`[${r.head.ref || "detached HEAD"}${parents.length ? "" : " (root-commit)"} ${short(hash)}] ${message.split("\n")[0]}`);
        if (old) say(` Date: ${dateText(old.author.time).long}`);
        if (!merging && list.length) { totals(list); modes(list); }
      },
      log,
      diff(args) {
        const r = getRepo();
        let cached = false, stats = false, names = false, check = false, paths = null;
        const revs = [];
        for (let i = 0; i < args.length; i++) {
          const a = args[i];
          if (a === "--") { paths = args.slice(i + 1); break; }
          if (a === "--staged" || a === "--cached") cached = true;
          else if (a === "--stat") stats = true;
          else if (a === "--name-only") names = true;
          else if (a === "--check") check = true;
          else if (a.startsWith("-")) fail(`error: invalid option: ${a}`);
          else if (/^[^.]*\.\.\.[^.]*$/.test(a)) { const [x, y] = a.split("...").map((z) => need(r, z || "HEAD")); revs.push(mergeBase(r, x, y), y); }
          else if (/^(|.*[^.])\.\.([^./].*)?$/.test(a)) revs.push(...a.split("..").map((x) => x || "HEAD"));
          else if (resolve(r, a)) revs.push(a);
          else if (files.has(abs(a)) || isDir(abs(a)) || r.index.has(abs(a).slice(r.root.length + 1))) (paths = paths || []).push(a);
          else need(r, a);
        }
        const work = worktree(r), tracked = new Map([...r.index.keys()].filter((p) => work.has(p)).map((p) => [p, work.get(p)]));
        let list;
        if (revs.length > 1) list = compare(treeOf(r, need(r, revs[0])), treeOf(r, need(r, revs[1])));
        else if (cached) list = compare(treeOf(r, revs.length ? need(r, revs[0]) : headHash(r)), r.index).filter((d) => !r.unmerged.has(d.path));
        else list = compare(revs.length ? treeOf(r, need(r, revs[0])) : r.index, tracked, revs.length > 0);
        if (paths) list = list.filter((d) => paths.some((p) => pick(r, p, [d.path]).length));
        if (check) {
          // ตรวจเฉพาะเครื่องหมาย Conflict ที่ลืมลบ
          const after = cached ? r.index : revs.length > 1 ? treeOf(r, need(r, revs[1])) : work;
          const look = new Set([...list.map((d) => d.path), ...(cached || revs.length ? [] : r.unmerged)]);
          for (const p of [...look].sort(byBytes)) (after.get(p) || "").split("\n").forEach((l, i) => { if (/^(<{7}|={7}|>{7})(\s|$)/.test(l)) say(`${p}:${i + 1}: leftover conflict marker`); });
          return;
        }
        if (cached) for (const p of r.unmerged) say(`* Unmerged path ${p}`);
        if (!cached && !revs.length && r.unmerged.size) note(`ไฟล์ที่ยังชนกัน: ${[...r.unmerged].join(", ")} เปิดดูด้วย cat แล้วแก้ก่อน`);
        if (names) list.forEach((d) => say(d.path)); else if (stats) stat(list, false); else printDiff(list);
      },
      show(args) {
        const r = getRepo(), rest = args.filter((a) => !a.startsWith("-")), spec = rest[0] || "HEAD";
        const m = /^([^:]+):(.+)$/.exec(spec);
        if (m) {
          const text = treeOf(r, need(r, m[1])).get(m[2]);
          if (text === undefined) fail(`fatal: path '${m[2]}' does not exist in '${m[1]}'`);
          return say(text.replace(/\n$/, ""));
        }
        if (!headHash(r) && spec === "HEAD") fail(`fatal: your current branch '${r.head.ref}' does not have any commits yet`);
        const c = r.commits.get(need(r, spec));
        if (args.includes("--oneline")) say(short(c.hash) + decorate(r, c.hash) + " " + c.message.split("\n")[0]); else header(r, c).forEach((l) => say(l));
        if (c.parents.length > 1 && !args.includes("--stat")) return;
        if (!args.includes("--oneline")) say("");
        const list = compare(treeOf(r, c.parents[0]), c.tree);
        if (args.includes("--stat")) stat(list, false); else printDiff(list);
      },
      restore(args) {
        const r = getRepo();
        let source = null, staged = false, work = false;
        const specs = [];
        for (let i = 0; i < args.length; i++) {
          if (args[i] === "--staged" || args[i] === "-S") staged = true;
          else if (args[i] === "--worktree" || args[i] === "-W") work = true;
          else if (args[i].startsWith("--source=")) source = args[i].slice(9);
          else if (args[i] === "-s" || args[i] === "--source") source = args[++i];
          else if (args[i] !== "--") specs.push(args[i]);
        }
        if (!specs.length) fail("fatal: you must specify path(s) to restore");
        if (staged && !source && !headHash(r)) fail("fatal: could not resolve HEAD");
        const from = source ? treeOf(r, need(r, source)) : staged ? treeOf(r, headHash(r)) : r.index;
        for (const s of specs) {
          const hit = pick(r, s, new Set([...from.keys(), ...(staged || source ? r.index.keys() : [])]));
          if (!hit.length) fail(`error: pathspec '${s}' did not match any file(s) known to git`);
          for (const p of hit) {
            const text = from.get(p);
            if (staged) { if (text === undefined) r.index.delete(p); else r.index.set(p, text); }
            if (!staged || work) writeWork(r, p, text);
          }
        }
      },
      rm(args) {
        const r = getRepo(), cached = args.includes("--cached"), force = args.includes("-f"), work = worktree(r), head = treeOf(r, headHash(r));
        const list = [];
        for (const s of args.filter((a) => !a.startsWith("-"))) {
          const hit = pick(r, s, [...r.index.keys(), ...r.unmerged]);
          if (!hit.length) fail(`fatal: pathspec '${s}' did not match any files`);
          if (isDir(abs(s)) && !args.includes("-r")) fail(`fatal: not removing '${s}' recursively without -r`);
          list.push(...hit);
        }
        if (!list.length) fail("fatal: No pathspec was given. Which files should I remove?");
        if (!cached && !force) for (const p of list) {
          if (r.unmerged.has(p)) continue;
          if (work.has(p) && work.get(p) !== r.index.get(p)) fail(`error: the following file has local modifications:\n    ${p}\n(use --cached to keep the file, or -f to force removal)`);
          if (r.index.get(p) !== head.get(p)) fail(`error: the following file has changes staged in the index:\n    ${p}\n(use --cached to keep the file, or -f to force removal)`);
        }
        for (const p of list) { r.index.delete(p); r.unmerged.delete(p); if (!cached) writeWork(r, p, undefined); say(`rm '${p}'`); }
      },
      mv(args) {
        const r = getRepo(), [a, b] = args.filter((x) => !x.startsWith("-"));
        if (!b) fail("usage: git mv [-v] [-f] [-n] [-k] <source> <destination>");
        const rel = (x) => abs(x).slice(r.root.length + 1);
        const to = isDir(abs(b)) ? rel(b) + "/" + a.split("/").pop() : rel(b);
        if (!r.index.has(rel(a))) fail(`fatal: ${files.has(abs(a)) ? "not under version control" : "bad source"}, source=${a}, destination=${b}`);
        if (files.has(r.root + "/" + to)) fail(`fatal: destination exists, source=${a}, destination=${b}`);
        if (!isDir((r.root + "/" + to).replace(/\/[^/]*$/, ""))) fail(`fatal: renaming '${a}' failed: No such file or directory`);
        const text = files.get(abs(a));
        r.index.set(to, r.index.get(rel(a))); r.index.delete(rel(a));
        writeWork(r, to, text); writeWork(r, rel(a), undefined);
      },
      branch(args) {
        const r = getRepo(), flag = args.find((a) => a.startsWith("-")), names = args.filter((a) => !a.startsWith("-")), head = headHash(r);
        if (flag === "--show-current") return r.head.ref ? say(r.head.ref) : undefined;
        if (flag === "-d" || flag === "-D" || flag === "--delete") {
          for (const n of names) {
            const h = r.branches.get(n);
            if (!h) fail(`error: branch '${n}' not found`);
            if (n === r.head.ref) fail(`error: cannot delete branch '${n}' used by worktree at '${r.root}'`);
            if (flag !== "-D" && !ancestors(r, r.tracking.get(r.upstream.get(n)) || head).has(h)) fail(`error: the branch '${n}' is not fully merged\nhint: If you are sure you want to delete it, run 'git branch -D ${n}'\nhint: Disable this message with "git config set advice.forceDeleteBranch false"`);
            if (flag !== "-D" && !ancestors(r, head).has(h)) warn(`warning: deleting branch '${n}' that has been merged to\n         'refs/remotes/${r.upstream.get(n)}', but not yet merged to HEAD`);
            r.branches.delete(n); r.upstream.delete(n);
            say(`Deleted branch ${n} (was ${short(h)}).`);
          }
          return;
        }
        if (flag === "-m" || flag === "-M") {
          const [from, to] = names.length > 1 ? names : [r.head.ref, names[0]];
          if (r.branches.has(to) && flag === "-m") fail(`fatal: a branch named '${to}' already exists`);
          if (r.branches.has(from)) { r.branches.set(to, r.branches.get(from)); r.branches.delete(from); } else if (from !== r.head.ref) fail(`fatal: no branch named '${from}'`);
          if (r.head.ref === from) r.head.ref = to;
          return;
        }
        if (flag === "-f") {
          if (names[0] === r.head.ref) fail(`fatal: cannot force update the branch '${names[0]}' used by worktree at '${r.root}'`);
          return void r.branches.set(names[0], need(r, names[1] || "HEAD"));
        }
        if (flag === "-r" || flag === "-a") {
          if (flag === "-a") for (const n of [...r.branches.keys()].sort(byBytes)) say(`${n === r.head.ref ? "*" : " "} ${n}`);
          const pre = flag === "-a" ? "  remotes/" : "  ";
          const rows = [...[...r.remoteHead].map(([o, to]) => [o + "/HEAD", " -> " + to]), ...[...r.tracking.keys()].map((n) => [n, ""])];
          return rows.sort((x, y) => byBytes(x[0], y[0])).forEach(([n, to]) => say(pre + n + to));
        }
        if (names.length) return void makeBranch(r, names[0], names[1]);
        const list = [...r.branches.keys()].sort(byBytes).filter((n) => (flag !== "--merged" || ancestors(r, head).has(r.branches.get(n))) && (flag !== "--no-merged" || !ancestors(r, head).has(r.branches.get(n))));
        const detached = `(HEAD detached at ${r.head.name})`, wide = Math.max(0, ...list.map((n) => n.length), r.head.ref ? 0 : detached.length);
        const track = (n) => {
          const up = r.upstream.get(n), t = r.tracking.get(up), bits = [];
          if (!up) return "";
          if (t) { const a = ancestors(r, r.branches.get(n)), b = ancestors(r, t), x = [...a].filter((h) => !b.has(h)).length, y = [...b].filter((h) => !a.has(h)).length; if (x) bits.push("ahead " + x); if (y) bits.push("behind " + y); } else bits.push("gone");
          const text = (flag === "-vv" ? [up] : []).concat(bits.length ? [bits.join(", ")] : []).join(": ");
          return text ? `[${text}] ` : "";
        };
        const row = (n, h, mark) => say(`${mark} ${flag === "-v" || flag === "-vv" ? n.padEnd(wide) + " " + short(h) + " " + track(n) + r.commits.get(h).message.split("\n")[0] : n}`);
        if (!r.head.ref) row(detached, head, "*");
        for (const n of list) row(n, r.branches.get(n), n === r.head.ref ? "*" : " ");
      },
      switch(args) {
        const r = getRepo(), create = args.findIndex((a) => a === "-c" || a === "--create");
        if (create >= 0) return openBranch(r, args[create + 1] || fail("error: switch `c' requires a value"), args[create + 2]);
        const name = args.filter((a) => !a.startsWith("-") || a === "-")[0];
        if (!name) fail("fatal: missing branch or commit argument");
        if (args.includes("--detach") || args.includes("-d")) return detach(r, name);
        go(r, name, (n) => (resolve(r, n) ? fail(`fatal: a branch is expected, got ${r.tags.has(n) ? "tag" : "commit"} '${n}'\nhint: If you want to detach HEAD at the commit, try again with the --detach option.`) : fail(`fatal: invalid reference: ${n}`)));
      },
      checkout(args) {
        const r = getRepo(), split = args.indexOf("--");
        if (args[0] === "-b") return openBranch(r, args[1] || fail("error: switch `b' requires a value"), args[2]);
        if (split >= 0) return commands.restore([...(split ? ["--source=" + args[0], "--staged", "--worktree"] : []), ...args.slice(split + 1)]);
        if (!args.length) return;
        if (r.branches.has(args[0]) || args[0] === "-" || (!resolve(r, args[0]) && r.tracking.has("origin/" + args[0]))) return go(r, args[0], () => {});
        if (resolve(r, args[0])) return detach(r, args[0]);
        if (pick(r, args[0], r.index.keys()).length) { commands.restore(args); return warn(`Updated ${plural(1, "path")} from the index`); }
        fail(`error: pathspec '${args[0]}' did not match any file(s) known to git`);
      },
      merge,
      reset(args) {
        const r = getRepo(), mode = ["--soft", "--hard", "--mixed"].find((m) => args.includes(m)) || "--mixed", rest = args.filter((a) => !a.startsWith("-"));
        if (rest.length && !resolve(r, rest[0])) { if (!pick(r, rest[0], new Set([...r.index.keys(), ...treeOf(r, headHash(r)).keys()])).length) need(r, rest[0]); return commands.restore(["--staged", ...rest]); }
        if (rest.length > 1) return commands.restore(["--staged", "--source=" + rest[0], ...rest.slice(1)]);
        const hash = need(r, rest[0] || "HEAD"), tree = treeOf(r, hash);
        if (mode === "--hard") { for (const p of new Set([...r.index.keys(), ...r.unmerged, ...treeOf(r, headHash(r)).keys(), ...tree.keys()])) writeWork(r, p, tree.get(p)); }
        if (mode !== "--soft") { r.index = new Map(tree); clearMerge(r); }
        setHead(r, hash);
        if (mode === "--hard") say(`HEAD is now at ${short(hash)} ${r.commits.get(hash).message.split("\n")[0]}`);
        else if (mode === "--mixed") {
          const s = states(r);
          if (s.unstaged.length) { say("Unstaged changes after reset:"); s.unstaged.forEach((d) => say(`${d.type}\t${d.path}`)); }
        }
      },
      revert(args) {
        const r = getRepo(), name = args.filter((a) => !a.startsWith("-"))[0] || fail("usage: git revert <commit>");
        const c = r.commits.get(need(r, name)), head = treeOf(r, headHash(r)), s = states(r);
        if (c.parents.length > 1) fail(`error: commit ${c.hash} is a merge but no -m option was given.\nfatal: revert failed`);
        if (s.staged.length || s.unstaged.length) fail("error: your local changes would be overwritten by revert.\nhint: commit your changes or stash them to proceed.\nfatal: revert failed");
        const parent = treeOf(r, c.parents[0]), result = new Map(head);
        for (const d of compare(parent, c.tree, false)) {
          const [b, o, t] = [c.tree.get(d.path), head.get(d.path), parent.get(d.path)];
          if (o === b) { if (t === undefined) result.delete(d.path); else result.set(d.path, t); continue; }
          const m = b !== undefined && o !== undefined && t !== undefined ? merge3(b, o, t, "") : { conflict: true };
          if (m.conflict) fail(`CONFLICT (content): Merge conflict in ${d.path}\nerror: could not revert ${short(c.hash)}... ${c.message}\n(ตัวจำลองยกเลิกการ revert ให้ เพราะไฟล์นี้ถูกแก้ซ้ำในภายหลัง)`);
          say(`Auto-merging ${d.path}`);
          result.set(d.path, m.text);
        }
        moveTo(r, result, "merge");
        const title = c.message.split("\n")[0], hash = addCommit(r, result, [headHash(r)], `Revert "${title}"\n\nThis reverts commit ${c.hash}.`), list = compare(head, result);
        say(`[${r.head.ref || "detached HEAD"} ${short(hash)}] Revert "${title}"\n Date: ${dateText(r.commits.get(hash).time).long}`);
        totals(list); modes(list);
      },
      tag(args) {
        const r = getRepo(), m = args.indexOf("-m"), names = args.filter((a, i) => !a.startsWith("-") && !(m >= 0 && i === m + 1));
        if (args.includes("-d")) { for (const n of names) { const h = r.tags.get(n) || fail(`error: tag '${n}' not found.`); r.tags.delete(n); say(`Deleted tag '${n}' (was ${short(h)})`); } return; }
        if (!names.length) return [...r.tags.keys()].sort(byBytes).forEach((t) => say(t));
        if (r.tags.has(names[0])) fail(`fatal: tag '${names[0]}' already exists`);
        r.tags.set(names[0], names[1] ? need(r, names[1]) : headHash(r) || fail("fatal: Failed to resolve 'HEAD' as a valid ref."));
      },
      blame(args) {
        const r = getRepo(), name = args.filter((a) => !a.startsWith("-")).pop() || fail("usage: git blame [<options>] <file>"), path = abs(name).slice(r.root.length + 1);
        const head = headHash(r), top = treeOf(r, head).get(path);
        if (top === undefined) fail(`fatal: no such path '${name}' in HEAD`);
        const lines = toLines(files.get(abs(name)) === undefined ? top : files.get(abs(name))), owner = new Array(lines.length).fill(null);
        const trace = (hash, text, want) => {              // want: [ลำดับในไฟล์นี้, ลำดับในผลลัพธ์]
          const c = r.commits.get(hash);
          let left = want;
          for (const p of c.parents) {
            const old = treeOf(r, p).get(path);
            if (old === undefined || !left.length) continue;
            const map = new Map();
            let i = 0, j = 0;
            for (const h of [...changes(toLines(old), toLines(text)), { a: Infinity, b: toLines(text).length }]) { while (j < h.b) map.set(j++, i++); if (h.a === Infinity) break; i = h.a + h.an; j = h.b + h.bn; }
            trace(p, old, left.filter(([x]) => map.has(x)).map(([x, y]) => [map.get(x), y]));
            left = left.filter(([x]) => !map.has(x));
          }
          for (const [, y] of left) owner[y] = c;
        };
        const map = new Map();
        let i = 0, j = 0;
        for (const h of [...changes(toLines(top), lines), { a: Infinity, b: lines.length }]) { while (j < h.b) map.set(j++, i++); if (h.a === Infinity) break; i = h.a + h.an; j = h.b + h.bn; }
        trace(head, top, [...map].map(([y, x]) => [x, y]));
        const nobody = { hash: "0".repeat(40), parents: [1], author: { name: "Not Committed Yet", time: now() } };
        const rows = lines.map((t, k) => ({ t, c: owner[k] || nobody })), wide = Math.max(...rows.map((x) => [...x.c.author.name].length)), num = String(lines.length).length, edge = rows.some((x) => !x.c.parents.length);
        rows.forEach((x, k) => say(`${x.c.parents.length ? x.c.hash.slice(0, edge ? 8 : 7) : "^" + x.c.hash.slice(0, 7)} (${x.c.author.name}${" ".repeat(wide - [...x.c.author.name].length)} ${dateText(x.c.author.time).iso} ${String(k + 1).padStart(num)}) ${x.t.replace(/\n$/, "")}`));
      },
      version() { say("git version 2.56.1"); },
      remote(args) {
        const r = getRepo(), [act, name, url] = args.filter((a) => !a.startsWith("-"));
        if (!act) return [...r.remotes].sort((a, b) => byBytes(a[0], b[0])).forEach(([n, u]) => (args.includes("-v") ? say(`${n}\t${u} (fetch)\n${n}\t${u} (push)`) : say(n)));
        if (act === "add") {
          if (!url) fail("usage: git remote add [<options>] <name> <url>");
          if (r.remotes.has(name)) fail(`error: remote ${name} already exists.`);
          return void r.remotes.set(name, url);
        }
        if (!["remove", "rm", "set-url", "get-url"].includes(act)) fail(`error: unknown subcommand: \`${act}'`);
        if (!r.remotes.has(name)) fail(`error: No such remote${act.startsWith("r") ? ":" : ""} '${name}'`);
        if (act === "get-url") return say(r.remotes.get(name));
        if (act === "set-url") return void r.remotes.set(name, url || fail("usage: git remote set-url <name> <newurl>"));
        r.remotes.delete(name); r.remoteHead.delete(name);
        for (const k of [...r.tracking.keys()]) if (k.startsWith(name + "/")) r.tracking.delete(k);
        for (const [k, v] of [...r.upstream]) if (v.startsWith(name + "/")) r.upstream.delete(k);
      },
      clone(args) {
        const [url, dir] = args.filter((a) => !a.startsWith("-"));
        if (!url) fail("fatal: You must specify a repository to clone.");
        const name = dir || url.replace(/\/+$/, "").replace(/\.git$/, "").split("/").pop(), root = abs(name);
        if ([...files.keys(), ...dirs].some((p) => p.startsWith(root + "/")) || repos.has(root)) fail(`fatal: destination path '${name}' already exists and is not an empty directory.`);
        say(`Cloning into '${name}'...`);
        const sv = server(url);
        makeDirs(root);
        const r = newRepo(root, "main");
        r.remotes.set("origin", url);
        if (!sv.branches.size) { r.upstream.set("main", "origin/main"); return say("warning: You appear to have cloned an empty repository."); }
        const main = sv.branches.has("main") ? "main" : [...sv.branches.keys()][0];
        for (const h of sv.commits.keys()) r.commits.set(h, sv.commits.get(h));
        for (const [n, h] of sv.branches) r.tracking.set("origin/" + n, h);
        for (const [n, h] of sv.tags) r.tags.set(n, h);
        r.remoteHead.set("origin", "origin/" + main);
        const tree = sv.commits.get(sv.branches.get(main)).tree;
        for (const [p, text] of tree) writeWork(r, p, text);
        r.index = new Map(tree);
        r.head = { ref: main };
        r.branches.set(main, sv.branches.get(main));
        r.upstream.set(main, "origin/" + main);
      },
      fetch(args) { const r = getRepo(), name = args.filter((a) => !a.startsWith("-"))[0] || "origin"; fetchFrom(r, name, null, args.includes("-p") || args.includes("--prune")); },
      pull(args) {
        const r = getRepo(), rest = args.filter((a) => !a.startsWith("-"));
        if (r.unmerged.size) fail("error: Pulling is not possible because you have unmerged files.\nhint: Fix them up in the work tree, and then use 'git add/rm <file>'\nhint: as appropriate to mark resolution and make a commit.\nfatal: Exiting because of an unresolved conflict.");
        if (r.mergeHead) fail("error: You have not concluded your merge (MERGE_HEAD exists).\nhint: Please, commit your changes before merging.\nfatal: Exiting because of unfinished merge.");
        if (args.includes("--rebase") || (config("pull.rebase") === "true" && !args.includes("--no-rebase"))) fail("ตัวจำลองนี้ไม่รองรับ rebase ให้ใช้ git pull --no-rebase");
        const up = rest.length > 1 ? rest[0] + "/" + rest[1] : r.upstream.get(r.head.ref), from = rest[0] || (up ? up.split("/")[0] : "origin");
        if (!rest.length && !r.remotes.size) fail(noTracking(r));
        fetchFrom(r, from, rest[1] || null, false, up && up.slice(from.length + 1));
        if (!up) fail(noTracking(r));
        const branch = up.slice(from.length + 1), hash = r.tracking.get(up), mine = headHash(r);
        if (!hash) fail(`Your configuration specifies to merge with the ref 'refs/heads/${branch}'\nfrom the remote, but no such ref was fetched.`);
        if (!mine) { moveTo(r, treeOf(r, hash), "merge"); return setHead(r, hash); }
        const fine = ancestors(r, hash).has(mine) || ancestors(r, mine).has(hash);
        if (!fine && !args.includes("--no-rebase") && config("pull.rebase") === undefined) fail("hint: You have divergent branches and need to specify how to reconcile them.\nhint: You can do so by running one of the following commands sometime before\nhint: your next pull:\nhint:\nhint:   git config pull.rebase false  # merge\nhint:   git config pull.rebase true   # rebase\nhint:   git config pull.ff only       # fast-forward only\nhint:\nhint: You can replace \"git config\" with \"git config --global\" to set a default\nhint: preference for all repositories. You can also pass --rebase, --no-rebase,\nhint: or --ff-only on the command line to override the configured default per\nhint: invocation.\nfatal: Need to specify how to reconcile divergent branches.");
        merge([], { hash, title: `Merge branch '${branch}' of ${r.remotes.get(from).replace(/\.git$/, "")}` });
      },
      push(args) {
        const r = getRepo(), rest = args.filter((a) => !a.startsWith("-")), setUp = args.includes("-u") || args.includes("--set-upstream"), here = r.head.ref;
        if (args.some((a) => a === "-f" || a.startsWith("--force"))) fail("ตัวจำลองไม่เปิดให้ใช้ --force เพราะจะลบงานของเพื่อนบน GitHub ให้ git pull ก่อนแล้ว push ใหม่");
        const up = r.upstream.get(here), name = rest[0] || (up ? up.split("/")[0] : "origin"), url = r.remotes.get(name);
        if (!url && !rest[0]) fail("fatal: No configured push destination.\nEither specify the URL from the command-line or configure a remote repository using\n\n    git remote add <name> <url>\n\nand then push using the remote name\n\n    git push <name>\n\nTo push to multiple remotes at once, configure a remote group using\n\n    git config remotes.<groupname> \"<remote1> <remote2>\"\n\nand then push using the group name\n\n    git push <groupname>\n");
        const sv = server(url || fail(noRemote(name))), rows = [], done = [];
        let bad = null;
        if (args.includes("--delete") || args.includes("-d")) {
          for (const n of rest.slice(1)) { if (!sv.branches.has(n)) fail(`error: unable to delete '${n}': remote ref does not exist\nerror: failed to push some refs to '${url}'`); sv.branches.delete(n); r.tracking.delete(name + "/" + n); rows.push(` - [deleted]         ${n}`); }
          return say([`To ${url}`, ...rows].join("\n"));
        }
        if (!rest[1] && !args.includes("--tags") && !up && !setUp) fail(`fatal: The current branch ${here} has no upstream branch.\nTo push the current branch and set the remote as upstream, use\n\n    git push --set-upstream ${name} ${here}\n\nTo have this happen automatically for branches without a tracking\nupstream, see 'push.autoSetupRemote' in 'git help config'.\n`);
        const list = rest.length > 1 ? rest.slice(1) : args.includes("--tags") ? [] : [here];
        for (const n of list) {
          if (r.tags.has(n) && !r.branches.has(n)) continue;
          const h = r.branches.get(n) || fail(`error: src refspec ${n} does not match any\nerror: failed to push some refs to '${url}'`), old = sv.branches.get(n);
          if (setUp) done.push([n, name + "/" + n]);
          if (old === h) { r.tracking.set(name + "/" + n, h); continue; }
          if (old && !ancestors(r, h).has(old)) { bad = r.commits.has(old) ? "non-fast-forward" : "fetch first"; rows.push(` ! [rejected]        ${n} -> ${n} (${bad})`); continue; }
          send(r.commits, sv.commits, h);
          sv.branches.set(n, h); r.tracking.set(name + "/" + n, h);
          rows.push(old ? `   ${short(old)}..${short(h)}  ${n} -> ${n}` : ` * [new branch]      ${n} -> ${n}`);
        }
        for (const t of args.includes("--tags") ? [...r.tags.keys()].sort(byBytes) : list.filter((n) => r.tags.has(n) && !r.branches.has(n))) {
          if (sv.tags.has(t)) continue;
          send(r.commits, sv.commits, r.tags.get(t)); sv.tags.set(t, r.tags.get(t));
          rows.push(` * [new tag]         ${t} -> ${t}`);
        }
        if (rows.length) say([`To ${url}`, ...rows].join("\n"));
        if (bad) fail(`error: failed to push some refs to '${url}'\n` + (bad === "fetch first"
          ? "hint: Updates were rejected because the remote contains work that you do not\nhint: have locally. This is usually caused by another repository pushing to\nhint: the same ref. If you want to integrate the remote changes, use\nhint: 'git pull' before pushing again."
          : "hint: Updates were rejected because the tip of your current branch is behind\nhint: its remote counterpart. If you want to integrate the remote changes,\nhint: use 'git pull' before pushing again.") + "\nhint: See the 'Note about fast-forwards' in 'git push --help' for details.");
        for (const [n, to] of done) { r.upstream.set(n, to); say(`branch '${n}' set up to track '${to}'.`); }
        if (!rows.length) say("Everything up-to-date");
      },
    };
    // ----- เซิร์ฟเวอร์จำลอง (แทน GitHub) -----
    const noRemote = (name) => `fatal: '${name}' does not appear to be a git repository\nfatal: Could not read from remote repository.\n\nPlease make sure you have the correct access rights\nand the repository exists.`;
    const noTracking = (r) => `There is no tracking information for the current branch.\nPlease specify which branch you want to merge with.\nSee git-pull(1) for details.\n\n    git pull <remote> <branch>\n\nIf you wish to set tracking information for this branch you can do so with:\n\n    git branch --set-upstream-to=${r.remotes.size ? "origin" : "<remote>"}/<branch> ${r.head.ref}\n`;
    const server = (url) => servers.get(url.replace(/\.git$/, "")) || fail(`remote: Repository not found.\nfatal: repository '${url}' not found`);
    function send(from, to, hash) {
      const todo = [hash];
      while (todo.length) { const h = todo.pop(); if (to.has(h)) continue; to.set(h, from.get(h)); todo.push(...from.get(h).parents); }
    }
    function fetchFrom(r, name, only, prune, first) {
      const url = r.remotes.get(name), sv = server(url || fail(noRemote(name))), rows = [];
      if (prune) for (const k of [...r.tracking.keys()].sort(byBytes)) if (k.startsWith(name + "/") && !sv.branches.has(k.slice(name.length + 1))) { r.tracking.delete(k); rows.push([" - [deleted]        ", "(none)", k]); }
      const known = new Set(r.commits.keys()), list = [...sv.branches].filter(([n]) => !only || n === only).sort((a, b) => (b[0] === first) - (a[0] === first) || byBytes(a[0], b[0]));
      if (!r.remoteHead.has(name) && sv.branches.has("main")) r.remoteHead.set(name, name + "/main");
      if (only) rows.push([" * branch           ", only, "FETCH_HEAD"]);
      for (const [n, h] of list) {
        const key = name + "/" + n, old = r.tracking.get(key);
        send(sv.commits, r.commits, h);
        if (old === h) continue;
        r.tracking.set(key, h);
        rows.push([old ? `   ${short(old)}..${short(h)} ` : " * [new branch]     ", n, key]);
      }
      if (!only) for (const [t, h] of [...sv.tags].sort((a, b) => byBytes(a[0], b[0]))) if (!r.tags.has(t) && r.commits.has(h)) { r.tags.set(t, h); rows.push([" * [new tag]        ", t, t]); }
      const wide = Math.max(10, ...rows.map((x) => x[1].length));
      if (rows.length) say([`From ${url.replace(/\.git$/, "")}`, ...rows.map(([a, b, c]) => `${a} ${b.padEnd(wide)} -> ${c}`)].join("\n"));
    }

    function makeBranch(r, name, start) {
      if (!/^[^\s~^:?*[\\]+$/.test(name) || name.startsWith("-")) fail(`fatal: '${name}' is not a valid branch name`);
      if (r.branches.has(name)) fail(`fatal: a branch named '${name}' already exists`);
      if (!start && !headHash(r)) fail(`fatal: not a valid object name: '${r.head.ref}'`);
      r.branches.set(name, start ? need(r, start) : headHash(r));
    }
    function openBranch(r, name, start) {
      if (!headHash(r) && !start) { r.head = { ref: name }; return warn2(`Switched to a new branch '${name}'`); }
      makeBranch(r, name, start);
      if (start) moveTo(r, treeOf(r, r.branches.get(name)), "checkout");
      r.prev = r.head.ref || r.head.hash;
      r.head = { ref: name };
      warn2(`Switched to a new branch '${name}'`);
    }
    const warn2 = (text) => say(text);                       // Git ส่งข้อความนี้ทาง stderr แต่ไม่ใช่ข้อผิดพลาด
    const carried = (r) => { const s = states(r), m = new Map([...s.unstaged, ...s.staged].map((d) => [d.path, d.type])); for (const [p, t] of [...m].sort((a, b) => byBytes(a[0], b[0]))) say(`${t}\t${p}`); };
    function go(r, name, missing) {
      if (name === "-") name = r.prev || fail("fatal: invalid reference: @{-1}");
      if (r.mergeHead) fail("fatal: cannot switch branch while merging\nConsider \"git merge --quit\" or \"git worktree add\".");
      if (!r.branches.has(name)) {
        if (!r.tracking.has("origin/" + name)) return missing(name);
        moveTo(r, treeOf(r, r.tracking.get("origin/" + name)), "checkout");
        r.branches.set(name, r.tracking.get("origin/" + name));
        r.upstream.set(name, "origin/" + name);
        r.prev = r.head.ref || r.head.hash;
        r.head = { ref: name };
        carried(r);
        return say(`Switched to a new branch '${name}'\nbranch '${name}' set up to track 'origin/${name}'.`);
      }
      if (name === r.head.ref) { carried(r); warn2(`Already on '${name}'`); return aheadBehind(r); }
      moveTo(r, treeOf(r, r.branches.get(name)), "checkout");
      const was = r.head.ref ? null : r.head.hash;
      r.prev = r.head.ref || r.head.hash;
      r.head = { ref: name };
      carried(r);
      if (was) warn2(`Previous HEAD position was ${short(was)} ${r.commits.get(was).message.split("\n")[0]}`);
      warn2(`Switched to branch '${name}'`);
      aheadBehind(r);
    }
    function detach(r, name) {
      const hash = need(r, name);
      moveTo(r, treeOf(r, hash), "checkout");
      r.prev = r.head.ref || r.head.hash;
      r.head = { hash, name: r.tags.has(name) ? name : short(hash) };
      warn2(`HEAD is now at ${short(hash)} ${r.commits.get(hash).message.split("\n")[0]}`);
      note("(ตอนนี้ดูรุ่นเก่าอยู่ ยังไม่ได้อยู่บน Branch ใด กลับด้วย git switch main)");
    }

    // ----- คำสั่งของ Terminal -----
    const shell = {
      pwd: () => say(cwd.replace(HOME, "/c/Users/student")),
      cd(args) { const p = abs(args[0] || "~"); if (!isDir(p)) fail(`bash: cd: ${args[0]}: ${files.has(p) ? "Not a directory" : "No such file or directory"}`); if (!p.startsWith(HOME)) fail("bash: cd: ตัวจำลองออกนอกโฟลเดอร์ผู้ใช้ไม่ได้"); cwd = p; },
      mkdir(args) { for (const a of args.filter((x) => !x.startsWith("-"))) { const p = abs(a); if ((isDir(p) || files.has(p)) && !args.includes("-p")) fail(`mkdir: cannot create directory '${a}': File exists`); if (!isDir(p.replace(/\/[^/]*$/, "")) && !args.includes("-p")) fail(`mkdir: cannot create directory '${a}': No such file or directory`); makeDirs(p); } },
      ls(args) {
        const all = args.some((a) => /^-\w*a/.test(a)), target = args.filter((a) => !a.startsWith("-"))[0] || ".", p = abs(target);
        if (files.has(p)) return say(target);
        if (!isDir(p)) fail(`ls: cannot access '${target}': No such file or directory`);
        const names = new Set([...files.keys(), ...dirs].filter((x) => x.startsWith(p + "/")).map((x) => x.slice(p.length + 1)).map((x) => (x.includes("/") || isDir(p + "/" + x) ? x.split("/")[0] + "/" : x)));
        if (all) { if (repos.has(p)) names.add(".git/"); names.add("./"); names.add("../"); }
        const list = [...names].filter((n) => all || !n.startsWith(".")).sort((a, b) => a.replace(/^\./, "").localeCompare(b.replace(/^\./, "")));
        if (list.length) say(list.join("  "));
      },
      cat(args) { for (const a of args) { const p = abs(a); if (isDir(p)) fail(`cat: ${a}: Is a directory`); if (!files.has(p)) fail(`cat: ${a}: No such file or directory`); if (files.get(p)) say(files.get(p).replace(/\n$/, "")); } },
      touch(args) { for (const a of args) if (!files.has(abs(a))) writeFile(abs(a), ""); },
      rm(args) {
        const deep = args.some((a) => /^-\w*r/.test(a));
        for (const a of args.filter((x) => !x.startsWith("-"))) {
          const p = abs(a);
          if (files.has(p)) files.delete(p);
          else if (p.endsWith("/.git") && repos.has(p.slice(0, -5)) && deep) repos.delete(p.slice(0, -5));
          else if (isDir(p)) { if (!deep) fail(`rm: cannot remove '${a}': Is a directory`); for (const k of [...files.keys()]) if (k.startsWith(p + "/")) files.delete(k); for (const k of [...dirs]) if (k === p || k.startsWith(p + "/")) dirs.delete(k); } else if (!args.some((x) => /^-\w*f/.test(x))) fail(`rm: cannot remove '${a}': No such file or directory`);
        }
      },
      mv(args) { const [a, b] = args, p = abs(a || ""); if (!files.has(p)) fail(`mv: cannot stat '${a}': No such file or directory`); const to = isDir(abs(b)) ? abs(b) + "/" + a.split("/").pop() : abs(b); writeFile(to, files.get(p)); if (to !== p) files.delete(p); },
      cp(args) { const [a, b] = args, p = abs(a || ""); if (!files.has(p)) fail(`cp: cannot stat '${a}': No such file or directory`); writeFile(isDir(abs(b)) ? abs(b) + "/" + a.split("/").pop() : abs(b), files.get(p)); },
      echo: (args) => say(args.join(" ")),
      code(args) { if (!args[0] || args[0] === ".") return note("คลิกชื่อไฟล์ในช่อง “ไฟล์ในโฟลเดอร์” ด้านล่างเพื่อแก้ไข"); const p = abs(args[0]); if (!files.has(p)) writeFile(p, ""); open = p; },
      help() { note("คำสั่งที่ใช้ได้: ls  cat  echo  mkdir  cd  rm  mv  cp  code  clear  github-new  github-merge"); note("Git: " + Object.keys(commands).join("  ")); },
      // แทนการกดปุ่ม New repository ในเว็บ GitHub: github-new https://github.com/ชื่อ/คลัง.git
      "github-new"(args) { const url = args[0].replace(/\.git$/, ""); servers.set(url, { commits: new Map(), branches: new Map(), tags: new Map(), prs: 0 }); note(`(สร้าง Repository ว่างที่ ${url} แล้ว)`); },
      // แทนปุ่ม Merge pull request (และ Delete branch) ในเว็บ GitHub: github-merge feature/x "ชื่อ PR" [--delete]
      "github-merge"(args) {
        const [name, title] = args.filter((a) => !a.startsWith("-")), url = (getRepo().remotes.get("origin") || fail("ยังไม่มี Remote ชื่อ origin")).replace(/\.git$/, ""), sv = server(url);
        if (!sv.branches.has(name)) fail(`บน GitHub ไม่มี Branch ชื่อ ${name} ต้อง git push ก่อน`);
        const here = cwd, keep = out, r = newRepo("/github-tmp", "main");
        let ok = false;
        dirs.add(r.root); cwd = r.root; out = [];
        r.commits = sv.commits;
        r.branches.set("main", sv.branches.get("main")); r.branches.set(name, sv.branches.get(name));
        r.index = new Map(treeOf(r, headHash(r)));
        for (const [p, text] of r.index) writeWork(r, p, text);
        const owner = url.split("/").slice(-2)[0];
        merge(["--no-ff", "-m", `Merge pull request #${sv.prs + 1} from ${owner}/${name}${title ? "\n\n" + title : ""}`, name]);
        ok = !r.mergeHead;
        if (ok) { sv.prs++; sv.branches.set("main", headHash(r)); if (args.includes("--delete")) sv.branches.delete(name); }
        for (const k of [...files.keys()]) if (k.startsWith(r.root + "/")) files.delete(k);
        for (const k of [...dirs]) if (k === r.root || k.startsWith(r.root + "/")) dirs.delete(k);
        repos.delete(r.root); cwd = here; out = keep;
        if (!ok) fail("This branch has conflicts that must be resolved\n(GitHub ไม่ให้กด Merge ต้องแก้ Conflict ใน Branch นี้แล้ว push ก่อน)");
        note(`(GitHub: รวม Pull Request #${sv.prs} เข้า main แล้ว${args.includes("--delete") ? " และลบ Branch บน GitHub" : ""})`);
      },
      clear() { out = [{ kind: "clear", text: "" }]; },
    };
    shell.nano = shell.notepad = shell.code;

    function split(line) {                                   // แยกคำ รองรับ "..." '...' > >> && #
      const parts = [[]];
      let word = null, q = null;
      const end = () => { if (word !== null) { parts[parts.length - 1].push({ text: word, op: false }); word = null; } };
      for (let i = 0; i < line.length; i++) {
        const c = line[i];
        if (q) { if (c === q) q = null; else if (c === "\\" && q === '"' && '"\\$`'.includes(line[i + 1])) word += line[++i]; else word += c; continue; }
        if (c === '"' || c === "'") { q = c; if (word === null) word = ""; continue; }
        if (/\s/.test(c)) { end(); continue; }
        if (c === "#" && word === null) break;
        if (c === ">") { end(); const two = line[i + 1] === ">"; if (two) i++; parts[parts.length - 1].push({ text: two ? ">>" : ">", op: true }); continue; }
        if ((c === "&" && line[i + 1] === "&") || c === ";") { end(); if (c === "&") i++; parts.push([]); continue; }
        if (c === "|") fail("ตัวจำลองนี้ไม่รองรับเครื่องหมาย |");
        word = (word || "") + c;
      }
      if (q) fail("ลืมปิดเครื่องหมายคำพูด " + q);
      end();
      return parts.filter((p) => p.length);
    }
    // คำสั่ง docker มีเฉพาะหน้าที่โหลด docker-runner.js ก่อน
    const docker = options.docker ? options.docker({ files, cwd: () => cwd, say, note, fail }) : null;
    function one(words) {
      const at = words.findIndex((w) => w.op);
      let target = null;
      if (at >= 0) {
        target = { add: words[at].text === ">>", path: abs((words[at + 1] || fail("bash: syntax error near unexpected token `newline'")).text) };
        words = words.slice(0, at).concat(words.slice(at + 2));
      }
      const [name, ...args] = words.map((w) => w.text), keep = out;
      if (target) out = [];
      if (name === "git") {
        const cmd = args[0] === "--version" ? "version" : args[0];
        if (!cmd) fail("usage: git [-v | --version] [-h | --help] <command> [<args>]");
        if (!Object.hasOwn(commands, cmd)) fail(`git: '${cmd}' is not a git command. See 'git --help'.`);
        commands[cmd](args.slice(1));
      } else if (Object.hasOwn(shell, name)) shell[name](args);
      else if (docker && Object.hasOwn(docker.shell, name)) docker.shell[name](args);
      else fail(`bash: ${name}: command not found`);
      if (target) {
        const text = out.filter((l) => l.kind !== "muted").map((l) => l.text + "\n").join("");
        out = keep;
        writeFile(target.path, (target.add ? files.get(target.path) || "" : "") + text);
      }
    }

    return {
      run(line) {
        out = []; open = null; offset += 60;
        const start = out;
        let ok = true;
        try { for (const words of split(line)) one(words); } catch (e) {
          if (!(e instanceof Fail)) throw e;
          if (out !== start && !out.length) out = start;
          warn(e.message);
          ok = false;
        }
        return { ok, lines: out, open };
      },
      prompt() { const r = repos.get(rootOf()); return { dir: cwd.replace(HOME, "~"), branch: r ? (r.head.ref || short(r.head.hash)) + (r.mergeHead ? "|MERGING" : "") : null }; },
      files: () => [...files].filter(([p]) => p.startsWith(cwd + "/")).map(([p, text]) => ({ path: p, name: p.slice(cwd.length + 1), text })).sort((a, b) => a.name.localeCompare(b.name)),
      write: (path, text) => files.set(path, text),
      docker,
      view() {
        const r = repos.get(rootOf());
        if (!r) return null;
        const s = states(r), head = headHash(r), tips = [...r.branches.values(), ...r.tracking.values(), ...(head ? [head] : [])];
        const url = r.remotes.get("origin"), sv = url && servers.get(url.replace(/\.git$/, ""));
        return { staged: s.staged, unstaged: s.unstaged, untracked: s.untracked, unmerged: [...r.unmerged], head: r.head.ref || null,
          remote: url ? { name: url.replace(/^https:\/\/github\.com\//, "").replace(/\.git$/, ""), branches: sv ? [...sv.branches].map(([n, h]) => ({ name: n, short: short(h), message: sv.commits.get(h).message.split("\n")[0], local: r.tracking.get("origin/" + n) === h })) : [] } : null,
          commits: order(r, tips, true).map((h) => { const c = r.commits.get(h); return { hash: h, short: short(h), parents: c.parents, message: c.message.split("\n")[0], author: c.author.name, isHead: h === head, branches: [...r.branches].filter(([, x]) => x === h).map(([n]) => n), tags: [...r.tags].filter(([, x]) => x === h).map(([n]) => n), remotes: [...r.tracking].filter(([, x]) => x === h).map(([n]) => n) }; }) };
      },
    };
  }

  if (typeof module !== "undefined" && module.exports) { module.exports = { createGit }; return; }

  // ---------- หน้าจอ ----------
  const CSS = `
.gr-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; justify-content: flex-end; }
.gr-actions button { border-radius: 6px; padding: 5px 12px; font-size: 0.8rem; cursor: pointer; font-family: inherit; }
.gr-run { background: #15803d; color: #fff; border: 0; font-weight: 700; }
.gr-run:hover { background: #166534; }
.gr-reset { background: transparent; color: #a3a3a3; border: 1px solid #404040; }
.gr-reset:hover { color: #fff; border-color: #737373; }
.gr-term { background: #0b1120; border-top: 2px solid #16a34a; padding: 12px 16px; color: #e2e8f0; max-height: 420px; overflow-y: auto; }
.gr-term, .gr-term * { font-family: Consolas, "Courier New", monospace; font-size: 0.85rem; line-height: 1.5; }
.gr-term .gr-title { display: block; font-family: Sarabun, sans-serif; font-size: 0.75rem; font-weight: 700; margin-bottom: 6px; color: #86efac; }
.gr-line { white-space: pre-wrap; overflow-wrap: anywhere; min-height: 1.5em; }
.gr-line.err, .gr-line.del { color: #fca5a5; }
.gr-line.add { color: #86efac; }
.gr-line.hunk { color: #67e8f9; }
.gr-line.muted { color: #94a3b8; }
.gr-line.cmd { color: #fff; margin-top: 4px; }
.gr-line.cmd span { color: #fcd34d; }
.gr-form { display: flex; gap: 8px; align-items: center; margin-top: 6px; }
.gr-form span { color: #fcd34d; white-space: nowrap; }
.gr-form input { flex: 1; min-width: 0; background: #1e293b; color: #fff; border: 1px solid #475569; border-radius: 4px; padding: 6px 8px; }
.gr-form button { background: #2563eb; color: #fff; border: 0; border-radius: 4px; padding: 6px 12px; cursor: pointer; }
.gr-panels { background: #f1f5f9; border-top: 2px solid #16a34a; padding: 12px 16px; color: #0f172a; font-size: 0.88rem; font-family: Sarabun, sans-serif; }
.gr-zones { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 10px; }
.gr-zone { background: #fff; border: 1px solid #cbd5e1; border-top: 4px solid #94a3b8; border-radius: 6px; padding: 8px 10px; min-width: 0; }
.gr-zone.work { border-top-color: #f59e0b; } .gr-zone.stage { border-top-color: #16a34a; } .gr-zone.repo { border-top-color: #4f46e5; } .gr-zone.cloud { border-top-color: #0284c7; }
.gr-zone strong, .gr-panels > strong { display: block; font-size: 0.82rem; color: #334155; margin-bottom: 4px; }
.gr-zone div { font-family: Consolas, monospace; font-size: 0.82rem; overflow-wrap: anywhere; }
.gr-zone .none { color: #64748b; font-family: Sarabun, sans-serif; }
.gr-files { display: flex; flex-wrap: wrap; gap: 6px; margin: 4px 0 10px; }
.gr-files button { background: #fff; border: 1px solid #94a3b8; border-radius: 14px; padding: 3px 12px; cursor: pointer; font-family: Consolas, monospace; font-size: 0.8rem; color: #0f172a; }
.gr-files button:hover, .gr-files button[aria-pressed="true"] { background: #e0e7ff; border-color: #4f46e5; }
.gr-edit { margin-bottom: 10px; }
.gr-edit textarea { width: 100%; box-sizing: border-box; min-height: 110px; font-family: Consolas, monospace; font-size: 0.85rem; border: 1px solid #94a3b8; border-radius: 6px; padding: 8px; background: #fff; color: #0f172a; }
.gr-edit button { margin-top: 4px; background: #4f46e5; color: #fff; border: 0; border-radius: 6px; padding: 5px 14px; cursor: pointer; font-family: inherit; }
.gr-graph { margin-top: 12px; background: #fff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 8px 10px; overflow-x: auto; }
.gr-graph strong { display: block; font-size: 0.82rem; color: #334155; margin-bottom: 4px; }
.gr-row { display: flex; align-items: center; height: 30px; white-space: nowrap; font-size: 0.82rem; }
.gr-row svg { flex: none; }
.gr-row code { font-family: Consolas, monospace; color: #92400e; margin-right: 6px; background: none; padding: 0; }
.gr-chip { border-radius: 10px; padding: 1px 8px; font-size: 0.74rem; font-weight: 700; margin-right: 5px; color: #fff; }
.gr-chip.head { background: #0f172a !important; }
.gr-chip.tag { background: #fef3c7 !important; color: #78350f; border: 1px solid #f59e0b; }
.gr-chip.remote { background: #e0f2fe; color: #075985; border: 1px solid #0284c7; }
.gr-who { color: #64748b; margin-left: 8px; font-size: 0.76rem; }
`;
  const COLORS = ["#4f46e5", "#c2410c", "#15803d", "#be185d", "#0e7490", "#7e22ce"];
  const el = (tag, cls, text) => { const e = document.createElement(tag); if (cls) e.className = cls; if (text !== undefined) e.textContent = text; return e; };
  const svg = (tag, attrs) => { const e = document.createElementNS("http://www.w3.org/2000/svg", tag); for (const k in attrs) e.setAttribute(k, attrs[k]); return e; };

  function drawGraph(box, commits) {
    box.replaceChildren(el("strong", "", "🌿 ประวัติของ Repository (ใหม่สุดอยู่บน)"));
    let lanes = [];
    const rows = commits.map((c) => {
      let at = lanes.indexOf(c.hash);
      if (at < 0) { at = lanes.indexOf(null); if (at < 0) at = lanes.length; lanes[at] = c.hash; }
      const before = lanes.slice(), after = lanes.map((h) => (h === c.hash ? null : h)), links = [];
      c.parents.forEach((p, i) => {
        let to = after.indexOf(p);
        if (i === 0 && to > at) { after[to] = null; after[at] = p; to = at; }   // ให้กิ่งหลักอยู่ช่องซ้ายสุดเสมอ
        if (to < 0) { to = i === 0 ? at : after.indexOf(null); if (to < 0 || (after[to] && to !== at)) to = after.length; after[to] = p; }
        links.push([at, to]);
      });
      before.forEach((h, i) => { if (h && h !== c.hash) links.push([i, after.indexOf(h)]); });
      lanes = after;
      return { c, at, before, links };
    });
    const wide = Math.max(1, ...rows.map((r) => Math.max(r.before.length, ...r.links.map((l) => l[1] + 1)))) * 18 + 8, X = (i) => i * 18 + 12;
    rows.forEach((r, n) => {
      const row = el("div", "gr-row"), s = svg("svg", { width: wide, height: 30, "aria-hidden": "true" });
      if (n) r.before.forEach((h, i) => { if (h && (i !== r.at || rows[n - 1].links.some((l) => l[1] === i))) s.append(svg("line", { x1: X(i), y1: 0, x2: X(i), y2: 15, stroke: COLORS[i % 6], "stroke-width": 2.5 })); });
      for (const [a, b] of r.links) s.append(svg("path", { d: `M${X(a)},15 C${X(a)},25 ${X(b)},20 ${X(b)},30`, stroke: COLORS[Math.max(a, b) % 6], "stroke-width": 2.5, fill: "none" }));
      s.append(svg("circle", { cx: X(r.at), cy: 15, r: 6, fill: r.c.isHead ? "#fff" : COLORS[r.at % 6], stroke: COLORS[r.at % 6], "stroke-width": 3 }));
      row.append(s, el("code", "", r.c.short));
      if (r.c.isHead) row.append(el("span", "gr-chip head", "HEAD"));
      for (const b of r.c.branches) { const chip = el("span", "gr-chip", b); chip.style.background = COLORS[r.at % 6]; row.append(chip); }
      for (const b of r.c.remotes) row.append(el("span", "gr-chip remote", "☁ " + b));
      for (const t of r.c.tags) row.append(el("span", "gr-chip tag", t));
      row.append(el("span", "", r.c.message), el("span", "gr-who", r.c.author));
      box.append(row);
    });
  }

  function attach(win) {
    const pre = win.querySelector("pre"), head = win.querySelector(".code-header"), original = pre.textContent, setup = win.dataset.setup || "";
    const actions = el("div", "gr-actions"), resetBtn = el("button", "gr-reset", "↺ เริ่มใหม่"), runBtn = el("button", "gr-run", "▶ Try it Yourself");
    resetBtn.type = runBtn.type = "button";
    const copy = head.querySelector(".copy-icon-btn");
    actions.append(resetBtn, runBtn);
    if (copy) actions.append(copy);
    head.append(actions);
    pre.contentEditable = "plaintext-only";
    if (pre.contentEditable !== "plaintext-only") pre.contentEditable = "true";
    pre.spellcheck = false;
    pre.setAttribute("role", "textbox");
    pre.setAttribute("aria-multiline", "true");
    pre.setAttribute("aria-label", "คำสั่ง Git แก้ไขได้");

    const term = el("div", "gr-term"), lines = el("div"), form = el("form", "gr-form"), ps = el("span"), input = el("input"), send = el("button", "", "Enter");
    input.type = "text"; input.autocomplete = "off"; input.spellcheck = false; input.setAttribute("autocapitalize", "off");
    input.setAttribute("aria-label", "พิมพ์คำสั่ง"); input.placeholder = "พิมพ์คำสั่งต่อ เช่น git status";
    form.append(ps, input, send);
    term.append(el("span", "gr-title", "Terminal — จำลอง Git ในหน้าเว็บ"), lines, form);
    const panels = el("div", "gr-panels"), files = el("div", "gr-files"), edit = el("div", "gr-edit"), zones = el("div", "gr-zones"), graph = el("div", "gr-graph");
    panels.append(el("strong", "", "📁 ไฟล์ในโฟลเดอร์ (คลิกเพื่อแก้ไข)"), files, edit, zones, graph);
    term.hidden = panels.hidden = true;
    win.append(term, panels);

    const sim = window.DockerSim;
    if (sim) { term.firstChild.textContent = "Terminal — จำลอง Docker ในหน้าเว็บ"; input.placeholder = "พิมพ์คำสั่งต่อ เช่น docker ps"; pre.setAttribute("aria-label", "คำสั่ง Docker แก้ไขได้"); }
    let git = null, history = [], at = 0, editing = null, dock = null;
    const promptText = () => { const p = git.prompt(); return p.dir + (p.branch ? ` (${p.branch})` : "") + " $"; };
    const add = (kind, text) => lines.append(el("div", "gr-line " + kind, text));
    function openFile(path) {
      editing = path;
      edit.replaceChildren();
      const f = path && git.files().find((x) => x.path === path);
      if (!f) { editing = null; return; }
      const area = el("textarea"), save = el("button", "", "💾 บันทึก " + f.name);
      area.value = f.text; area.spellcheck = false; area.setAttribute("aria-label", "เนื้อหาไฟล์ " + f.name);
      save.type = "button";
      save.onclick = () => { git.write(path, area.value && !area.value.endsWith("\n") ? area.value + "\n" : area.value); add("muted", `(บันทึกไฟล์ ${f.name} แล้ว)`); openFile(null); refresh(); };
      edit.append(area, save);
    }
    function zone(cls, title, items, none) {
      const z = el("div", "gr-zone " + cls);
      z.append(el("strong", "", title));
      if (items.length) items.forEach((x) => z.append(el("div", "", x))); else z.append(el("div", "none", none));
      return z;
    }
    function refresh() {
      ps.textContent = promptText();
      files.replaceChildren(...git.files().map((f) => { const b = el("button", "", f.name); b.type = "button"; b.setAttribute("aria-pressed", String(f.path === editing)); b.onclick = () => { openFile(f.path === editing ? null : f.path); refresh(); }; return b; }));
      if (dock) { dock.draw(); dock.box.hidden = !!git.view() && !git.docker.images().length && !git.docker.containers().length; }  // กล่องที่ใช้แต่ Git
      if (!files.firstChild) files.append(el("span", "", "(ยังไม่มีไฟล์)"));
      const v = git.view(), word = { A: "ไฟล์ใหม่ ", M: "แก้ไข ", D: "ลบ ", R: "เปลี่ยนชื่อ " };
      zones.hidden = !v;
      graph.hidden = !v || !v.commits.length;
      if (!v) return;
      zones.replaceChildren(
        zone("work", "1. โฟลเดอร์ทำงาน (Working Directory)", [...v.unmerged.map((p) => "⚠️ ชนกัน " + p), ...v.unstaged.map((d) => word[d.type] + d.path), ...v.untracked.map((p) => "ยังไม่ติดตาม " + p)], "ไม่มีสิ่งที่ค้าง"),
        zone("stage", "2. เตรียมบันทึก (Staging Area)", v.staged.map((d) => word[d.type] + d.path), "ว่าง"),
        zone("repo", "3. บันทึกแล้ว (Repository)", v.commits.length ? [v.commits.length + " commit" + (v.head ? " · อยู่ที่ " + v.head : "")] : [], "ยังไม่มี commit"));
      if (v.remote) zones.append(zone("cloud", "4. GitHub ☁ " + v.remote.name, v.remote.branches.map((b) => `${b.name} → ${b.short} ${b.message}${b.local ? "" : " (เครื่องนี้ยังไม่รู้)"}`), "ยังว่าง"));
      if (v.commits.length) drawGraph(graph, v.commits);
    }
    function exec(line) {
      const cmd = el("div", "gr-line cmd");
      cmd.append(el("span", "", promptText() + " "), line);
      lines.append(cmd);
      const r = git.run(line);
      for (const l of r.lines) if (l.kind === "clear") lines.replaceChildren(); else add(l.kind, l.text);
      if (r.open) openFile(r.open); else if (editing) openFile(editing);
    }
    function start() {
      git = createGit({ dir: win.dataset.dir, docker: sim && sim.createDocker });
      if (dock) dock.box.remove();
      if (sim) { dock = sim.panel(git.docker, zone); panels.append(dock.box); }
      for (const l of setup.split("\n")) if (l.trim()) git.run(l);
      lines.replaceChildren(); edit.replaceChildren(); editing = null; history = []; at = 0;
      term.hidden = panels.hidden = false;
      for (const raw of pre.innerText.replace(/\u00a0/g, " ").split("\n")) {
        const l = raw.trim();
        if (l.startsWith("#")) add("muted", l); else if (l) exec(l);
      }
      refresh();
    }
    runBtn.onclick = () => { start(); if (window.Notify) Notify.result(win, [term, panels]); };
    const restore = () => { pre.textContent = original; term.hidden = panels.hidden = true; };
    // คำสั่งที่พิมพ์ต่อใน Terminal ก็หายไปด้วย จึงนับเป็นสิ่งที่แก้ไว้
    resetBtn.onclick = () => { const changed = pre.innerText.trim() !== original.trim() || (!term.hidden && history.length > 0); if (window.Notify) Notify.reset(changed, restore); else restore(); };
    form.onsubmit = (e) => {
      e.preventDefault();
      const l = input.value.trim();
      if (!l) return;
      history.push(l); at = history.length; input.value = "";
      exec(l); refresh();
      term.scrollTop = term.scrollHeight;
    };
    input.onkeydown = (e) => {
      if (e.key !== "ArrowUp" && e.key !== "ArrowDown") return;
      e.preventDefault();
      at = Math.max(0, Math.min(history.length, at + (e.key === "ArrowUp" ? -1 : 1)));
      input.value = history[at] || "";
    };
  }

  function boot() {
    const boxes = document.querySelectorAll(".code-window[data-run-git]");
    if (!boxes.length) return;
    document.head.append(el("style", "", CSS));
    boxes.forEach(attach);
  }
  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", boot); else boot();
})();
