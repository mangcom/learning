// code-color.js: ใส่สีให้กล่องโค้ด (.code-window) เลือกภาษาจากชื่อบนหัวกล่อง
// คำสั่งของ Linux และ PowerShell แยกสีด้วย shell() ในไฟล์นี้ ภาษาอื่นใช้ highlight.js
// prompt เป็นข้อความจาก CSS จึงไม่ติดไปเมื่อคัดลอก
(function () {
  const esc = (s) => s.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;");
  const tag = (c, s) => (c ? `<span class="cc-${c}">${esc(s)}</span>` : esc(s));

  /* ---------- คำสั่ง ---------- */
  // คำที่ตามด้วยคำสั่งอีกตัว และตัวเลือกที่มีค่าตามหลัง
  const PREFIX = { sudo: /^-(u|g|iu|U|C)$/, xargs: /^-(n|P|I|d|L)$/, nice: /^-n$/, time: 0, nohup: 0, exec: 0, env: 0, command: 0, timeout: 0, watch: /^-n$/ };
  const KEY_CMD = /^(@\{|try|catch|finally|if|then|else|elif|do|while|until|!)$/;
  const KEY = /^(fi|done|for|foreach|case|esac|in|function|select|return|\[\[|\]\]|\{|\})$/;

  const INNER = /^(sudo )?(docker|kubectl) .*(-it|exec) .*\s(sh|bash)( -l)?$|^ssh(?! .*-T)( -[pilJ] \S+| -\w)* [^\s-]\S*$/;

  function shell(text, opt) {
    const ps = opt.ps;
    let out = "", i = 0, cmd = true, value = false, prefix = null, skip = false, cont = false, docs = [], nest = 0, inner = false, last = "";
    const depth = [];
    const put = (c, s) => { out += tag(c, s); i += s.length; };
    const match = (re) => { re.lastIndex = i; const m = re.exec(text); return m && m[0]; };
    const startLine = () => {
      if (!cont) {
        cmd = true; prefix = null; skip = false;
        const line = match(/[^\n]*/y);
        // ไม่ใส่ prompt ในบรรทัดต่อของวงวนหรือวงเล็บ และในเครื่องอื่นที่เพิ่งเข้าไป จนกว่าจะ exit
        if (opt.prompt && line.trim() && !/^\s*#/.test(line)) {
          const open = nest > 0 || depth.length || /(\||&&)\s*$/.test(last);
          if (!open && !inner) out += opt.prompt(line.trim());
          if (inner && /^\s*exit\b/.test(line)) inner = false;
          else if (!open && INNER.test(line.trim())) inner = true;
        }
        last = line.replace(/\s#.*$/, "");
      }
      cont = false; value = false;
    };
    startLine();
    while (i < text.length) {
      const ch = text[i]; let m;
      if (ch === "\n") {
        put("", ch);
        while (docs.length) {
          const end = docs.shift();
          while (i < text.length) {
            const line = match(/[^\n]*\n?/y), last = line.trim() === end;
            put(last ? "op" : "doc", line);
            if (last) break;
          }
        }
        if (i < text.length) startLine();
      } else if ((m = match(/[ \t]+/y))) { put("", m); value = false; }
      else if ((m = match(ps ? /`\n/y : /\\\n/y))) { put("op", m); cont = true; startLine(); }
      else if (ch === "#" && (i === 0 || /[\s;(]/.test(text[i - 1]))) put("com", match(/[^\n]*/y));
      else if (ps && (m = match(/@(['"])\n[\s\S]*?\n\1@/y))) { put("str", m); cmd = false; }
      else if ((m = match(ps ? /'[^']*'?|"(?:`[\s\S]|[^"`])*"?/y : /\$?'[^']*'?|"(?:\\[\s\S]|[^"\\])*"?/y))) {
        put("str", m);
        if (!value) { if (skip) skip = false; else cmd = false; }
      } else if (!ps && (m = match(/\$\(\([\s\S]*?\)\)/y))) put("var", m);
      else if ((m = match(/[$@<>]?\(/y))) { put("op", m); depth.push([cmd, prefix, value]); cmd = true; prefix = null; value = false; }
      else if (ch === ")") { put("op", ch); const d = depth.pop(); if (d) [cmd, prefix, value] = d; if (!value) cmd = false; }
      else if (!ps && ch === "`") { put("op", ch); cmd = true; }
      else if ((m = match(ps ? /\$(?:env:)?\w+|\$\{[^}]*\}/y : /\$(?:\{[^}]*\}|\w+|[?!#$@*-])/y))) {
        put("var", m);
        if (!value) { if (skip) skip = false; else cmd = false; }
        if (ps && (m = match(/\s*=\s*/y))) { put("", m); cmd = true; }
      } else if (!ps && (m = match(/<<-?(?!<)/y))) {
        put("op", m); const w = match(/\s*(['"]?)[\w]+\1/y);
        if (w) { put("op", w); docs.push(w.replace(/['"\s]/g, "")); }
      } else if ((m = match(/\d?(?:>>|>|<<<|<)(?:&\d)?|&>>?/y))) { put("op", m); if (!/&\d$/.test(m)) skip = true; }
      else if ((m = match(/\|\||&&|;;|[|;&]/y))) { put("op", m); cmd = true; prefix = null; skip = false; }
      else {
        m = match(/(?:\\[\s\S]|[^\s'"$`|&;()<>])+/y) || ch;
        if (ps) nest += m.split("{").length - m.split("}").length;
        else if ((cmd && /^(do|then|case)$/.test(m)) || m === "{") nest++;
        else if ((cmd && /^(done|fi|esac)$/.test(m)) || m === "}") nest--;
        const name = cmd && !value && !ps && /^[A-Za-z_]\w*\+?=/.exec(m);
        if (ps && m === "=") { put("", m); cmd = true; }
        else if (value || (ps && /^\d/.test(m))) put("", m);
        else if (name) { put("var", name[0].slice(0, -1)); put("", "="); value = true; }
        else if (skip) { put("", m); skip = false; }
        else if (/^--?[\w?]/.test(m) || m === "--") { put("opt", m); if (cmd && prefix && PREFIX[prefix] && PREFIX[prefix].test(m)) skip = true; }
        else if (cmd && KEY_CMD.test(m)) put("key", m);
        else if (m === "{" || m === "}") { put("key", m); cmd = true; }
        else if ((cmd && KEY.test(m)) || m === "in" && /\bfor(each)? \(?\S+ $/.test(text.slice(0, i))) { put("key", m); cmd = false; }
        else if (cmd && prefix === "timeout" && /^\d/.test(m)) put("", m);
        else if (cmd) { put("cmd", m); if (m in PREFIX && Object.hasOwn(PREFIX, m)) prefix = m; else cmd = false; }
        else put("", m);
      }
    }
    return out;
  }

  // prompt ตามชื่อเครื่องบนหัวกล่อง และเปลี่ยนโฟลเดอร์ตามคำสั่ง cd ที่พิมพ์มาแล้วในหน้านั้น
  const where = {};
  function promptFor(host, root) {
    let { dir, old } = where[host] || { dir: "~", old: "~" }; const end = root ? "# " : "$ ";
    return (line) => {
      const p = `<i class="cc-ps" aria-hidden="true" data-h="${host}" data-d="${host ? ":" + esc(dir) : ""}${end}" data-s="${end}"></i>`;
      const m = /^cd(?:\s+([^\s;&|"']+))?\s*(?:$|&&|;|#)/.exec(line);
      if (m) {
        const to = m[1] || "~", now = dir;
        dir = to === "-" ? old : /^[~/]/.test(to) ? to : to === ".." ? dir.replace(/\/[^/]*$/, "") || "/" : dir.replace(/\/$/, "") + "/" + to;
        if (dir.length > 1) dir = dir.replace(/\/$/, "");
        old = now;
      } else if (/^(exit|sudo (reboot|poweroff))\b/.test(line)) dir = old = "~";
      where[host] = { dir, old };
      return p;
    };
  }
  const winPrompt = (s) => () => `<i class="cc-ps cc-win" aria-hidden="true" data-h="" data-d="${s}" data-s="&gt; "></i>`;

  /* ---------- ไฟล์ตั้งค่าที่ไม่มีภาษาเฉพาะ: คำแรกของบรรทัดคือชื่อค่า ---------- */
  function conf(text) {
    return text.split("\n").map((line) => {
      if (/^\s*(#|;|%%|\/\/)/.test(line)) return tag("com", line);
      const m = /^(\s*)([^\s=:{]+)([\s\S]*)$/.exec(line);
      if (!m) return esc(line);
      const rest = m[3].split(/("[^"]*"|'[^']*'|\s#.*$)/).map((s, k) => (k % 2 ? tag(/^\s#/.test(s) ? "com" : "str", s) : esc(s))).join("");
      return m[1] + tag("opt", m[2]) + rest;
    }).join("\n");
  }

  /* ---------- เลือกภาษาจากชื่อบนหัวกล่อง ---------- */
  const FILES = [
    [/\.(sh|bash)\b|deploy-app$/, "script"], [/dockerfile/, "dockerfile"], [/^jenkinsfile/, "groovy"], [/\.(git|docker)ignore\b/, "ignore"], [/\.py\b/, "python"], [/\.lua\b/, "lua"],
    [/\.[mc]?tsx?\b/, "typescript"], [/\.([mc]?js|jsx)\b/, "javascript"], [/\.css\b/, "css"], [/\.html?\b/, "xml"], [/\.tf\b|\.tfvars\b|\.properties\b/, "conf"], [/\.ya?ml\b/, "yaml"], [/kea-dhcp4\.conf|\.json\b/, "json"], [/\.php\b/, "php"], [/\.sql\b/, "pgsql"], [/\.md\b/, "markdown"],
    [/apache2\/|<\/virtualhost>|บรรทัด include/, "apache"], [/nginx\/|caddyfile|tls internal/, "nginx"], [/bind\/db\./, "dns"],
    [/\.(service|timer|cnf|sources|ini|toml)\b|smb\.conf|jail\.local/, "ini"], [/\.[ct]sv\b/, "plain"],
    [/\.(conf|env|cred|acl)\b|\/etc\/|^\.env|[\\/]config\b|\.tofu\.env|\.config\/|authorized_keys|crontab|hosts \(/, "conf"]
  ];
  function kind(label, text) {
    const l = label.toLowerCase();
    if (/^(ผล|output|ค่าของ|หลัง |console|โครงสร้าง|explore)/.test(l)) return "plain";
    if (/^(diff |--- |@@ )/.test(text)) return "diff";
    if (/^(คำอธิบาย|แบบเขียน|แบบแจ้ง)/.test(l)) return "markdown";
    if (/^(typescript|tsx)/.test(l)) return "typescript";
    if (/^(javascript|jsx|react|post-response|mongo|document \(mongo)/.test(l)) return "javascript";
    if (/^css/.test(l)) return "css";
    if (/^php/.test(l)) return "php";
    if (/^body \(json/.test(l)) return "json";
    if (/^key-value/.test(l)) return "script";
    if (/^crontab ของ/.test(l)) return "conf";
    if (/^powershell/.test(l)) return "powershell";
    if (/^command prompt/.test(l)) return "cmd";
    if (/^(mariadb|mysql|sql)(?!\S*\/)/.test(l)) return text.includes("$$") ? "pgsql" : "sql";
    if (/^(psql|ใน psql|postgresql)/.test(l)) return "pgsql";
    if (/^switch/.test(l)) return "conf";
    for (const [re, k] of FILES) if (re.test(l)) return k;
    if (/^(server\d+|client\d+|terminal|เครื่อง|ทุกเครื่อง|ผู้ก่อเหตุ|sh ใน|หน้าจอ vm)/.test(l)) return "shell";
    if (/^\s*<[a-z!]/i.test(text)) return "xml";
    if (/^\s*\/\//.test(text)) return "javascript";
    return "plain";
  }

  function lang(k, text) {
    if (k === "plain" || !window.hljs || !hljs.getLanguage(k)) return null;
    let html = hljs.highlight(text, { language: k, ignoreIllegals: true }).value;
    if (k === "sql" || k === "pgsql") {
      // คำตัวใหญ่ที่ยังไม่มีสี เช่น DATABASE, SHOW, ENGINE ในบทเรียนเป็นคำสั่งของ SQL ทั้งหมด
      let deep = 0;
      html = html.split(/(<[^>]+>)/).map((s) => {
        if (s[0] === "<") { deep += s[1] === "/" ? -1 : 1; return s; }
        return deep ? s : s.replace(/(?<![&\w])[A-Z][A-Z_]{2,}(?![\w;]*;)\b|(?<![&\w])[A-Z][A-Z_]{2,}(?=;)/g, '<span class="hljs-keyword">$&</span>');
      }).join("");
    }
    return html;
  }

  /* ---------- กล่องที่พิมพ์แก้และรันได้: ลงสีด้วย CSS Highlight โดยไม่แตะข้อความในกล่อง ---------- */
  const GROUP = { title: "cmd", section: "cmd", attr: "opt", attribute: "opt", string: "str", regexp: "str", comment: "com", quote: "com", variable: "var", "template-variable": "var", keyword: "key", meta: "key", op: "key", number: "num", literal: "num", type: "type", built_in: "type", tag: "type", name: "type", "selector-class": "type", "selector-tag": "type", "selector-id": "type", "selector-pseudo": "type", bullet: "type", subst: "txt", params: "txt", doc: "doc" };
  const live = new Map(); // กล่อง -> รายการ [กลุ่มสี, Range]
  const canLive = window.CSS && CSS.highlights && window.Highlight;

  function runCode(box, label, text) {
    if (box.hasAttribute("data-run-git") || box.hasAttribute("data-run")) return shell(text, {});
    // กล่องที่รวมหลายไฟล์ แยกภาษาตามชื่อไฟล์ในบรรทัดคั่น
    return text.split(/(?=^\/\/ ===== ไฟล์: )/m).map((part) => {
      const file = /^\/\/ ===== ไฟล์: (\S+)[^\n]*/.exec(part);
      const k = box.hasAttribute("data-run-sql") ? (part.includes("$$") ? "pgsql" : "sql") : box.hasAttribute("data-run-ts") ? "typescript" : file ? kind(file[1], "") : "javascript";
      if (!file) return lang(k, part) ?? esc(part);
      const body = part.slice(file[0].length);
      return tag("com", file[0]) + (k === "conf" ? conf(body) : lang(k, body) ?? esc(body));
    }).join("");
  }

  function colorLive(box, pre, label) {
    // ข้อความและตำแหน่งของแต่ละตัวอักษร นับ <br> และ <div> ที่เบราว์เซอร์แทรกเป็นการขึ้นบรรทัด
    let text = ""; const nodes = [];
    (function walk(n) {
      for (const c of n.childNodes) {
        if (c.nodeType === 3) { nodes.push([text.length, c]); text += c.data; }
        else if (c.nodeName === "BR") text += "\n";
        else { if (text && !text.endsWith("\n")) text += "\n"; walk(c); }
      }
    })(pre);
    const doc = new DOMParser().parseFromString("<pre>\n" + runCode(box, label, text) + "</pre>", "text/html"), list = [];
    const it = doc.createTreeWalker(doc.body, NodeFilter.SHOW_TEXT);
    let at = 0, k = 0;
    while (it.nextNode()) {
      const start = at; at += it.currentNode.data.length;
      let g = null;
      for (let e = it.currentNode.parentElement; e && !g && e.nodeName === "SPAN"; e = e.parentElement) {
        for (const c of e.classList) { const name = c.replace(/^(hljs|cc)-/, ""); g ||= GROUP[name] || (c.startsWith("cc-") ? name : null); }
      }
      if (!g || g === "txt") continue;
      while (k < nodes.length - 1 && nodes[k + 1][0] <= start) k++;
      for (let j = k; j < nodes.length && nodes[j][0] < at; j++) {
        const [from, node] = nodes[j], a = Math.max(start - from, 0), b = Math.min(at - from, node.length);
        if (a < b) { const range = new Range(); range.setStart(node, a); range.setEnd(node, b); list.push([g, range]); }
      }
    }
    for (const [g, range] of live.get(pre) || []) CSS.highlights.get("cc-" + g)?.delete(range);
    for (const [g, range] of list) {
      if (!CSS.highlights.has("cc-" + g)) CSS.highlights.set("cc-" + g, new Highlight());
      CSS.highlights.get("cc-" + g).add(range);
    }
    live.set(pre, list);
  }

  function paint(label, text) {
    const k = kind(label, text);
    if (k === "shell") {
      const host = /^(server01|client01)(?! และ)/i.exec(label), vm = /Clone|หน้าจอ VM \(/.test(label);
      if (host && /เข้า SSH ใหม่/.test(label)) delete where["sysadmin@" + host[1].toLowerCase()];
      const root = /ฉุกเฉิน/.test(label), name = host ? host[1].toLowerCase() : vm ? "server01" : "";
      if (/^sh ใน/.test(label)) return [k, shell(text, { prompt: () => '<i class="cc-ps" aria-hidden="true" data-h="" data-d="/app # " data-s="# "></i>' })];
      const team = /^เครื่อง (tools|staging|production|k8s\d)(?! (และ|หรือ))/.exec(label) || /บนเครื่อง (tools)/.exec(label);
      if (team) return [k, shell(text, { prompt: promptFor("mind@" + team[1]) })];
      return [k, shell(text, { prompt: promptFor(name && (root ? "root@" : "sysadmin@") + name, root) })];
    }
    if (k === "script") return [k, shell(text, {})];
    if (k === "powershell") return [k, shell(text, { ps: true, prompt: / \/ sh/.test(label) ? null : winPrompt("PS C:\\&gt; ") })];
    if (k === "cmd") return [k, shell(text, { ps: true, prompt: winPrompt("C:\\&gt; ") })];
    if (k === "conf") return [k, conf(text)];
    if (k === "ignore") return [k, text.split("\n").map((s) => tag(/^\s*#/.test(s) ? "com" : "", s)).join("\n")];
    const html = lang(k, text);
    if (html !== null) return [k, html];
    return ["plain", null];
  }

  document.querySelectorAll(".code-window, pre.cmd-pre").forEach((box) => {
    const pre = box.matches("pre") ? box : box.querySelector("pre");
    if (!pre || pre.children.length) return; // กล่องที่มีสีอยู่แล้ว
    const label = box.querySelector(".code-lang"), text = pre.textContent;
    if (pre.isContentEditable || /^data-run/m.test(box.getAttributeNames().join("\n"))) {
      pre.dataset.code = "live";
      if (!canLive) return;
      const draw = () => colorLive(box, pre, label ? label.textContent : "");
      let wait = 0;
      draw();
      new MutationObserver(() => { clearTimeout(wait); wait = setTimeout(draw, 60); }).observe(pre, { childList: true, characterData: true, subtree: true });
      return;
    }
    const [k, html] = box === pre ? ["script", shell(text, {})] : paint(label ? label.textContent.trim() : "", text);
    pre.dataset.code = k;
    if (html === null) return;
    pre.innerHTML = html;
    if (pre.textContent !== text) pre.textContent = text; // ข้อความต้องเหมือนเดิมทุกตัวอักษร
  });
})();
