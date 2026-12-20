// code-color.js: ใส่สีให้กล่องโค้ด (.code-window) เลือกภาษาจากชื่อบนหัวกล่อง
// คำสั่งของ Linux และ PowerShell แยกสีด้วย shell() ในไฟล์นี้ ภาษาอื่นใช้ highlight.js
// prompt เป็นข้อความจาก CSS จึงไม่ติดไปเมื่อคัดลอก
(function () {
  const esc = (s) => s.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;");
  const tag = (c, s) => (c ? `<span class="cc-${c}">${esc(s)}</span>` : esc(s));

  /* ---------- คำสั่ง ---------- */
  // คำที่ตามด้วยคำสั่งอีกตัว และตัวเลือกที่มีค่าตามหลัง
  const PREFIX = { sudo: /^-(u|g|iu|U|C)$/, xargs: /^-(n|P|I|d|L)$/, nice: /^-n$/, time: 0, nohup: 0, exec: 0, env: 0, command: 0, timeout: 0, watch: /^-n$/ };
  const KEY_CMD = /^(if|then|else|elif|do|while|until|!)$/;
  const KEY = /^(fi|done|for|foreach|case|esac|in|function|select|return|\[\[|\]\]|\{|\})$/;

  function shell(text, opt) {
    const ps = opt.ps;
    let out = "", i = 0, cmd = true, value = false, prefix = null, skip = false, cont = false, docs = [];
    const depth = [];
    const put = (c, s) => { out += tag(c, s); i += s.length; };
    const match = (re) => { re.lastIndex = i; const m = re.exec(text); return m && m[0]; };
    const startLine = () => {
      if (!cont) {
        cmd = true; prefix = null; skip = false;
        const line = match(/[^\n]*/y);
        if (opt.prompt && line.trim() && !/^\s*#/.test(line)) out += opt.prompt(line.trim());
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
    [/\.(sh|bash)\b/, "script"], [/\.ya?ml\b/, "yaml"], [/kea-dhcp4\.conf|\.json\b/, "json"], [/\.php\b/, "php"], [/\.sql\b/, "pgsql"], [/\.md\b/, "markdown"],
    [/apache2\/|<\/virtualhost>|บรรทัด include/, "apache"], [/nginx\/|caddyfile|tls internal/, "nginx"], [/bind\/db\./, "dns"],
    [/\.(service|timer|cnf|sources|ini|toml)\b|smb\.conf|jail\.local/, "ini"], [/\.csv\b/, "plain"],
    [/\.(conf|env|cred|acl)\b|\/etc\/|^\.env|\\config\b|\.config\/|authorized_keys|crontab|hosts \(/, "conf"]
  ];
  function kind(label) {
    const l = label.toLowerCase();
    if (/^(ผล|output|ค่าของ|หลัง )/.test(l)) return "plain";
    if (/^crontab ของ/.test(l)) return "conf";
    if (/^powershell/.test(l)) return "powershell";
    if (/^command prompt/.test(l)) return "cmd";
    if (/^mariadb|^mysql/.test(l)) return "sql";
    if (/^psql/.test(l)) return "pgsql";
    if (/^switch/.test(l)) return "conf";
    for (const [re, k] of FILES) if (re.test(l)) return k;
    if (/^(server\d+|client\d+|terminal|เครื่อง|หน้าจอ vm)/.test(l)) return "shell";
    return "plain";
  }

  function paint(label, text) {
    const k = kind(label);
    if (k === "shell") {
      const host = /^(server01|client01)(?! และ)/i.exec(label), vm = /Clone|หน้าจอ VM \(/.test(label);
      if (host && /เข้า SSH ใหม่/.test(label)) delete where["sysadmin@" + host[1].toLowerCase()];
      const root = /ฉุกเฉิน/.test(label), name = host ? host[1].toLowerCase() : vm ? "server01" : "";
      return [k, shell(text, { prompt: promptFor(name && (root ? "root@" : "sysadmin@") + name, root) })];
    }
    if (k === "script") return [k, shell(text, {})];
    if (k === "powershell") return [k, shell(text, { ps: true, prompt: winPrompt("PS C:\\&gt; ") })];
    if (k === "cmd") return [k, shell(text, { ps: true, prompt: winPrompt("C:\\&gt; ") })];
    if (k === "conf") return [k, conf(text)];
    if (k !== "plain" && window.hljs && hljs.getLanguage(k)) return [k, hljs.highlight(text, { language: k, ignoreIllegals: true }).value];
    return ["plain", null];
  }

  document.querySelectorAll(".code-window, pre.cmd-pre").forEach((box) => {
    const pre = box.matches("pre") ? box : box.querySelector("pre");
    if (!pre || pre.children.length || pre.isContentEditable) return; // กล่องที่มีสีหรือพิมพ์แก้ได้อยู่แล้ว
    const label = box.querySelector(".code-lang"), text = pre.textContent;
    const [k, html] = box === pre ? ["script", shell(text, {})] : paint(label ? label.textContent.trim() : "", text);
    pre.dataset.code = k;
    if (html === null) return;
    pre.innerHTML = html;
    if (pre.textContent !== text) pre.textContent = text; // ข้อความต้องเหมือนเดิมทุกตัวอักษร
  });
})();
