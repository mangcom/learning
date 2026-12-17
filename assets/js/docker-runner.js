/* จำลองคำสั่ง Docker พื้นฐานในหน้าเว็บ ทำงานร่วมกับ git-runner.js (โหลดไฟล์นี้ก่อน)
   รองรับ: run pull build ps stop start restart rm logs exec images rmi --version และ curl
   compose: up down ps logs stop start restart build exec config (อ่าน compose.yaml และ .env)
   Image ที่มีให้: nginx และ hello-world */
(function () {
  "use strict";
  const ROOT = "/usr/share/nginx/html/";
  const WELCOME = "<!DOCTYPE html>\n<html>\n<head>\n<title>Welcome to nginx!</title>\n</head>\n<body>\n<h1>Welcome to nginx!</h1>\n<p>If you see this page, nginx is successfully installed and working.</p>\n</body>\n</html>\n";
  const errorPage = (t) => `<html>\n<head><title>${t}</title></head>\n<body>\n<center><h1>${t}</h1></center>\n<hr><center>nginx</center>\n</body>\n</html>\n`;
  const REGISTRY = {
    nginx: ["latest", "alpine", "stable-alpine", "1.30", "1.30-alpine"],
    "hello-world": ["latest"],
  };
  const MORE = "\n\nRun 'docker run --help' for more information";
  const DAEMON = "Error response from daemon: ";
  const KNOWN = ["FROM", "COPY", "ADD", "RUN", "CMD", "EXPOSE", "WORKDIR", "ENV", "LABEL", "ARG", "USER", "ENTRYPOINT", "VOLUME", "HEALTHCHECK"];

  // เลขประจำตัวคำนวณจากเนื้อหา เนื้อหาเดิมจึงได้เลขเดิม
  function digest(text) {
    let o = "";
    for (let k = 0; o.length < 64; k++) {
      let h = 2166136261 ^ (k * 2654435761);
      for (let i = 0; i < text.length; i++) h = Math.imul(h ^ text.charCodeAt(i), 16777619);
      h ^= h >>> 15; h = Math.imul(h, 2246822507); h ^= h >>> 13;
      o += (h >>> 0).toString(16).padStart(8, "0");
    }
    return o.slice(0, 64);
  }
  const full = (name) => (name.includes(":") ? name : name + ":latest");
  const table = (head, rows) => {
    const all = [head, ...rows], wide = head.map((_, i) => Math.max(...all.map((r) => r[i].length)) + 3);
    return all.map((r) => r.map((c, i) => (i === r.length - 1 ? c : c.padEnd(wide[i]))).join("").trimEnd()).join("\n");
  };

  function createDocker({ files, cwd, say, note, fail }) {
    const images = new Map();
    let containers = [], seq = 0, tick = 0, url = "http://localhost:8080/";
    const ago = (from) => { const s = Math.max(1, (tick - from) * 4); return s < 60 ? `${s} second${s === 1 ? "" : "s"}` : s < 120 ? "About a minute" : `${Math.floor(s / 60)} minutes`; };

    // ----- Image -----
    function fetchImage(name, tag) {
      images.set(`${name}:${tag}`, { id: digest(name + tag), base: name, files: name === "nginx" ? new Map([[ROOT + "50x.html", errorPage("An error occurred.")], [ROOT + "index.html", WELCOME]]) : new Map(), size: name === "nginx" ? ["102MB", "29.4MB"] : ["25.9kB", "9.49kB"] });
    }
    function pull(ref, quiet) {
      const [name, tag] = full(ref).split(":");
      if (/[A-Z]/.test(name)) fail(`${quiet ? "docker: " : ""}invalid reference format: repository name (library/${name}) must be lowercase` + (quiet ? MORE : ""));
      if (quiet) say(`Unable to find image '${name}:${tag}' locally`);
      else if (!ref.includes(":")) say("Using default tag: latest");
      if (!REGISTRY[name]) fail(`${quiet ? "docker: " : ""}${DAEMON}pull access denied for ${name}, repository does not exist or may require 'docker login'` + (quiet ? MORE : ""));
      if (!REGISTRY[name].includes(tag)) fail(`${quiet ? "docker: " : ""}${DAEMON}failed to resolve reference "docker.io/library/${name}:${tag}": docker.io/library/${name}:${tag}: not found` + (quiet ? MORE : ""));
      say(`${tag}: Pulling from library/${name}`);
      if (images.has(`${name}:${tag}`)) say(`Status: Image is up to date for ${name}:${tag}`);
      else {
        fetchImage(name, tag);
        say(`Digest: sha256:${digest(name + tag)}\nStatus: Downloaded newer image for ${name}:${tag}`);
      }
      if (!quiet) say(`docker.io/library/${name}:${tag}`);
    }
    function build(args, quiet) {
      let tag = null, file = "Dockerfile", where = null;
      for (let i = 0; i < args.length; i++) {
        if (args[i] === "-t" || args[i] === "--tag") tag = full(args[++i] || "");
        else if (args[i] === "-f" || args[i] === "--file") file = args[++i];
        else if (args[i] !== "--no-cache") where = args[i];
      }
      if (!where) fail("ERROR: docker: 'docker buildx build' requires 1 argument\n\nUsage:  docker buildx build [OPTIONS] PATH | URL | -\n\nRun 'docker buildx build --help' for more information");
      if (tag && /[A-Z]/.test(tag.split(":")[0])) fail(`ERROR: failed to build: invalid tag "${tag}": repository name must be lowercase`);
      const bad = "ERROR: failed to build: failed to solve: ";
      const text = files.get(cwd() + "/" + file);
      if (text === undefined) fail(`${bad}failed to read dockerfile: open ${file}: no such file or directory`);
      const src = text.split("\n"), steps = [];
      const at = (n, msg) => fail(`${file}:${n}\n--------------------\n${src.map((l, i) => [i, l]).filter(([i, l]) => Math.abs(i - n + 1) < 3 && (l || i === n - 1)).map(([i, l]) => `${String(i + 1).padStart(4)} | ${i === n - 1 ? ">>>" : "   "} ${l}`).join("\n")}\n--------------------\n${bad}${msg}`);
      src.forEach((l, i) => {
        l = l.trim();
        if (!l || l.startsWith("#")) return;
        const [word, ...rest] = l.split(/\s+/), op = word.toUpperCase();
        if (!KNOWN.includes(op)) { const near = KNOWN.find((k) => [...k].every((c) => op.includes(c))); at(i + 1, `dockerfile parse error on line ${i + 1}: unknown instruction: ${word}${near ? ` (did you mean ${near}?)` : ""}`); }
        steps.push({ n: i + 1, op, rest, l });
      });
      if (!steps.length) fail(bad + "the Dockerfile cannot be empty");
      if (steps[0].op !== "FROM") at(steps[0].n, "dockerfile parse error on line " + steps[0].n + ": no build stage in current context");
      const base = full(steps[0].rest[0] || "");
      if (!images.has(base)) {
        const [n, t] = base.split(":");
        if (!(REGISTRY[n] || []).includes(t)) at(steps[0].n, `failed to resolve source metadata for docker.io/library/${base}: docker.io/library/${base}: not found`);
      }
      const rules = (files.get(cwd() + "/.dockerignore") || "").split("\n").map((x) => x.trim().replace(/^\/|\/$/g, "")).filter((x) => x && !x.startsWith("#"));
      const skip = (p) => rules.some((r) => new RegExp("^" + r.replace(/[.+^${}()|[\]\\]/g, "\\$&").replace(/\*\*\//g, "(.*/)?").replace(/\*/g, "[^/]*") + "(/|$)").test(p));
      const context = [...files].filter(([p]) => p.startsWith(cwd() + "/")).map(([p, t]) => [p.slice(cwd().length + 1), t]).filter(([p]) => !skip(p));
      const known = images.get(base), result = new Map(known ? known.files : [[ROOT + "50x.html", errorPage("An error occurred.")], [ROOT + "index.html", WELCOME]]);
      for (const s of steps) {
        if (s.op !== "COPY" && s.op !== "ADD") continue;
        const list = s.rest.filter((x) => !x.startsWith("--")), to = list.pop();
        if (!list.length) at(s.n, `dockerfile parse error on line ${s.n}: ${s.op} requires at least two arguments, but only one was provided. Destination could not be determined`);
        for (const raw of list) {
          const from = raw.replace(/^\.\//, "").replace(/\/$/, ""), all = from === "." || from === "", star = from.includes("*") && new RegExp("^" + from.replace(/[.+^${}()|[\]\\]/g, "\\$&").replace(/\*/g, "[^/]*") + "$");
          const hit = context.filter(([p]) => all || p === from || p.startsWith(from + "/") || (star && star.test(p)));
          if (!hit.length && !all) at(s.n, `failed to compute cache key: failed to calculate checksum of ref: "/${from}": not found`);
          for (const [p, t] of hit) { const name = all ? p : p === from ? p.split("/").pop() : star ? p : p.slice(from.length + 1); result.set(p === from && !to.endsWith("/") && list.length === 1 ? to : to.replace(/\/*$/, "/") + name, t); }
        }
      }
      const id = digest(base + steps.map((s) => s.l).join("\n") + [...result].join("\0")), show = steps.filter((s) => ["FROM", "COPY", "ADD", "RUN", "WORKDIR"].includes(s.op));
      if (!quiet) say(`[+] Building ${known ? "0.6" : "6.8"}s (${show.length + 4}/${show.length + 4}) FINISHED\n => [internal] load build definition from ${file}\n => [internal] load .dockerignore\n => [internal] load build context`);
      if (!quiet) show.forEach((s, i) => say(` => [${i + 1}/${show.length}] ${s.l}`));
      if (!quiet) say(` => exporting to image\n => => naming to docker.io/library/${tag || "(ไม่มีชื่อ)"}`);
      if (tag) images.set(tag, { id, base: "nginx", files: result, size: ["101MB", "28.5MB"] });
      else note("ไม่ได้ใส่ -t จึงไม่มีชื่อให้เรียกใช้ ลองใหม่ด้วย docker build -t ชื่อ:รุ่น .");
    }
    function listImages(args) {
      const want = args.find((a) => !a.startsWith("-"));
      const rows = [...images].filter(([n]) => !want || n === want || n.split(":")[0] === want).sort(([a], [b]) => (a < b ? -1 : 1));
      say(table(["IMAGE", "ID", "DISK USAGE", "CONTENT SIZE", "EXTRA"], rows.map(([n, m]) => [n, m.id.slice(0, 12), m.size[0].padStart(10), m.size[1].padStart(12), containers.some((c) => c.image === n) ? "U" : ""])));
    }
    function removeImage(args) {
      for (const a of args.filter((x) => !x.startsWith("-"))) {
        const n = full(a), m = images.get(n);
        if (!m) fail(`${DAEMON}No such image: ${n}`);
        const c = containers.find((x) => x.image === n);
        if (c && (c.state === "running" || !args.some((x) => x === "-f" || x === "--force"))) fail(`${DAEMON}conflict: unable to delete ${n} (${c.state === "running" ? "cannot" : "must"} be forced) - container ${c.id.slice(0, 12)} is using its referenced image ${m.id.slice(0, 12)}`);
        images.delete(n);
        say(`Untagged: ${n}\nDeleted: sha256:${m.id}`);
      }
    }

    // ----- Container -----
    const portOf = (v) => { const m = v.match(/^(?:(\d+\.\d+\.\d+\.\d+):)?(\d+):(\d+)$/); return m && { ip: m[1] || "0.0.0.0", host: +m[2], to: +m[3] }; };
    const status = (c) => (c.state === "running" ? "Up " + ago(c.since) : c.state === "created" ? "Created" : `Exited (0) ${ago(c.ended)} ago`);
    const portText = (c) => (c.state !== "running" ? "" : c.ports.length ? c.ports.map((p) => `${p.ip}:${p.host}->${p.to}/tcp`).join(", ") : "80/tcp");
    const find = (key) => containers.find((c) => c.name === key || c.id.startsWith(key)) || fail(`${DAEMON}No such container: ${key}`);
    const names = (args, cmd) => { const l = args.filter((a) => !a.startsWith("-")); if (!l.length) fail(`docker: 'docker ${cmd}' requires at least 1 argument\n\nUsage:  docker ${cmd} [OPTIONS] CONTAINER [CONTAINER...]\n\nSee 'docker ${cmd} --help' for more information`); return l; };
    const usedBy = (port, me) => containers.find((c) => c !== me && c.state === "running" && c.ports.some((p) => p.host === port));
    const busy = (c, port) => `${DAEMON}failed to set up container networking: driver failed programming external connectivity on endpoint ${c.name}: Bind for 0.0.0.0:${port} failed: port is already allocated`;
    function boot(c) {
      c.state = "running"; c.since = tick;
      c.logs.push("/docker-entrypoint.sh: Configuration complete; ready for start up", "[notice] 1#1: nginx/1.30.9", "[notice] 1#1: start worker processes");
      if (c.ports[0]) url = `http://localhost:${c.ports[0].host}/`;
    }
    function run(args) {
      const c = { ports: [], mounts: [], logs: [], made: tick, state: "created" };
      let detach = false, once = false, i = 0;
      const value = () => { const v = args[++i]; if (v === undefined) fail(`flag needs an argument: ${args[i - 1]}\n\nUsage:  docker run [OPTIONS] IMAGE [COMMAND] [ARG...]` + MORE); return v; };
      for (; i < args.length && args[i].startsWith("-"); i++) {
        const a = args[i];
        if (a === "-d" || a === "--detach") detach = true;
        else if (a === "--rm") once = true;
        else if (/^-(it|ti|i|t)$/.test(a)) continue;
        else if (a === "--name") c.name = value();
        else if (a.startsWith("--name=")) c.name = a.slice(7);
        else if (a === "-p" || a === "--publish") {
          const v = value(), m = portOf(v);
          if (!m) { if (/^\d+$/.test(v)) fail("ตัวจำลองนี้ต้องระบุพอร์ตทั้งสองฝั่ง เช่น -p 8080:80"); fail(`docker: invalid publish opts format (should be name=value but got '${v}')` + MORE); }
          c.ports.push(m);
        } else if (a === "-v" || a === "--volume") {
          const v = value().replace(/\$\{PWD\}|\$PWD|\$\(pwd\)/gi, cwd()).replace(/^\.(?=[:/])/, cwd()), [from, to, mode] = v.split(":");
          if (!to) fail("ตัวจำลองนี้รองรับเฉพาะ -v \"${PWD}:/ปลายทาง\"");
          c.mounts.push({ from: from.replace(/\/$/, ""), to: to.replace(/\/*$/, "/"), ro: mode === "ro" });
        } else if (/^(-e|--env|--restart)$/.test(a)) value();
        else if (!a.startsWith("--restart=")) fail(`${a.startsWith("--") ? "unknown flag: " + a : "unknown shorthand flag: '" + a[1] + "' in " + a}\n\nUsage:  docker run [OPTIONS] IMAGE [COMMAND] [ARG...]` + MORE);
      }
      if (!args[i]) fail("docker: 'docker run' requires at least 1 argument\n\nUsage:  docker run [OPTIONS] IMAGE [COMMAND] [ARG...]\n\nSee 'docker run --help' for more information");
      c.image = full(args[i]);
      const command = args.slice(i + 1);
      if (!images.has(c.image)) pull(args[i], true);
      const img = images.get(c.image);
      c.files = new Map(img.files);
      c.name = c.name || ["happy_turing", "brave_hopper", "calm_lovelace", "eager_ritchie", "kind_torvalds"][seq % 5] + (seq > 4 ? seq : "");
      const same = containers.find((x) => x.name === c.name);
      if (same) fail(`docker: ${DAEMON}Conflict. The container name "/${c.name}" is already in use by container "${same.id}". You have to remove (or rename) that container to be able to reuse that name.` + MORE);
      c.id = digest(c.name + ++seq);
      if (img.base === "hello-world") {
        say("\nHello from Docker!\nThis message shows that your installation appears to be working correctly.\n");
        c.state = "exited"; c.ended = tick; c.command = '"/hello"';
        if (!once) containers.push(c);
        return;
      }
      if (command.length) { containers.push(c); try { exec([c.name, ...command], true); } finally { c.state = "exited"; c.ended = tick; if (once) containers = containers.filter((x) => x !== c); } return; }
      containers.push(c);
      if (detach) say(c.id);
      const clash = c.ports.find((p) => usedBy(p.host, c));
      if (clash) fail(`docker: ${busy(c, clash.host)}` + MORE);
      boot(c);
      if (!detach) {
        say(c.logs.join("\n"));
        note("(ไม่ได้ใส่ -d ของจริงหน้าจอจะค้างอยู่ตรงนี้ จนกด Ctrl+C แล้ว Container หยุด)");
        c.state = "exited"; c.ended = tick;
        if (once) containers = containers.filter((x) => x !== c);
      }
    }
    function ps(args) {
      const all = args.some((a) => a === "-a" || a === "--all");
      say(table(["CONTAINER ID", "IMAGE", "COMMAND", "CREATED", "STATUS", "PORTS", "NAMES"], containers.filter((c) => all || c.state === "running").reverse().map((c) => [c.id.slice(0, 12), c.image, c.command || '"/docker-entrypoint.…"', ago(c.made) + " ago", status(c), portText(c), c.name])));
    }
    // ไฟล์ที่ Container มองเห็น: โฟลเดอร์ที่ผูกไว้บังไฟล์เดิมใน Image
    function seen(c) {
      const m = new Map([...c.files].filter(([p]) => !c.mounts.some((v) => p.startsWith(v.to))));
      for (const v of c.mounts) for (const [p, t] of files) if (p.startsWith(v.from + "/")) m.set(v.to + p.slice(v.from.length + 1), t);
      return m;
    }
    function exec(args, quiet) {
      args = args.filter((a) => !/^-(it|ti|i|t)$/.test(a));
      const c = find(args[0] || fail("docker: 'docker exec' requires at least 2 arguments\n\nUsage:  docker exec [OPTIONS] CONTAINER COMMAND [ARG...]")), [cmd, ...rest] = args.slice(1), m = seen(c);
      if (c.state !== "running" && !quiet) fail(`${DAEMON}container ${c.id} is not running`);
      if (cmd === "ls") {
        const dir = (rest.filter((a) => !a.startsWith("-"))[0] || "/").replace(/\/*$/, "/"), hidden = rest.some((a) => /^-\w*a/i.test(a));
        const l = [...new Set([...m.keys()].filter((p) => p.startsWith(dir)).map((p) => p.slice(dir.length).split("/")[0]))].filter((n) => hidden || !n.startsWith(".")).sort((a, b) => (a < b ? -1 : 1));
        if (!l.length && !c.mounts.some((v) => v.to === dir)) fail(`ls: ${dir.slice(0, -1)}: No such file or directory`);
        if (l.length) say(l.join("\n"));
      } else if (cmd === "cat") for (const f of rest) say((m.get(f) ?? fail(`cat: can't open '${f}': No such file or directory`)).replace(/\n$/, ""));
      else if (cmd === "nginx") say("nginx version: nginx/1.30.9");
      else fail(cmd ? "ตัวจำลองนี้ใช้ใน Container ได้เฉพาะ ls และ cat" : "docker: 'docker exec' requires at least 2 arguments");
    }

    // ----- Docker Compose -----
    const KEYS = ["image", "build", "ports", "volumes", "environment", "env_file", "restart", "command", "depends_on", "container_name", "healthcheck", "working_dir", "networks", "labels"];
    // อ่าน YAML เท่าที่ compose.yaml ในบทเรียนใช้: ชื่อ: ค่า, รายการขึ้นต้นด้วย - และการย่อหน้า
    function yaml(text) {
      const rows = [];
      text.split("\n").forEach((raw, i) => {
        if (/^\s*(#|$)/.test(raw)) return;
        if (/^ *\t/.test(raw)) fail(`yaml: line ${i + 1}: found a tab character that violates indentation`);
        rows.push({ n: i + 1, depth: raw.match(/^ */)[0].length, t: raw.trim().replace(/\s+#.*$/, "") });
      });
      const plain = (v) => { const m = v.match(/^(["'])(.*)\1$/); if (!m && /^["']/.test(v)) fail("yaml: found unexpected end of stream"); return m ? m[2] : v; };
      let at = 0;
      const block = (depth, parents) => {
        const list = /^-( |$)/.test(rows[at].t), o = list ? [] : {};
        while (at < rows.length && rows[at].depth >= depth) {
          const r = rows[at];
          if (r.depth > depth) fail(`yaml: line ${r.n}: mapping values are not allowed in this context`);
          if (list) { if (!/^-( |$)/.test(r.t)) break; o.push(plain(r.t.slice(1).trim())); at++; continue; }
          const m = r.t.match(/^([\w.-]+):(?:\s+(.*))?$/);
          if (!m) fail(`yaml: line ${r.n}: could not find expected ':'`);
          at++;
          const next = rows[at];
          if (m[2]) o[m[1]] = plain(m[2]);
          else if (next && (next.depth > depth || (next.depth === depth && next.t.startsWith("-")))) o[m[1]] = block(next.depth, [...parents, depth]);
          else o[m[1]] = null;
        }
        // ย่อหน้ากลับมาไม่ตรงกับระดับใดเลย
        if (at < rows.length && rows[at].depth < depth && !parents.includes(rows[at].depth)) fail(`yaml: line ${rows[at].n}: did not find expected key`);
        return o;
      };
      return rows.length ? block(rows[0].depth, []) : {};
    }
    function project() {
      const file = ["compose.yaml", "compose.yml", "docker-compose.yml", "docker-compose.yaml"].find((f) => files.has(cwd() + "/" + f));
      if (!file) fail("no configuration file provided: not found");
      const env = {};
      for (const l of (files.get(cwd() + "/.env") || "").split("\n")) { const m = l.match(/^\s*([A-Za-z_]\w*)\s*=\s*(.*?)\s*$/); if (m) env[m[1]] = m[2].replace(/^(["'])(.*)\1$/, "$2"); }
      const fill = (v, where) => v.replace(/\$\{(\w+)(?:(:?[-?])([^}]*))?\}|\$(\w+)/g, (_, a, op, word, b) => {
        const k = a || b;
        if (env[k] !== undefined && (env[k] !== "" || !(op || "").startsWith(":"))) return env[k];
        if (op && op.endsWith("-")) return word;
        if (op) fail(`error while interpolating ${where}: required variable ${k} is missing a value: ${word}`);
        note(`WARN The "${k}" variable is not set. Defaulting to a blank string.`);
        return "";
      });
      const doc = yaml(files.get(cwd() + "/" + file)), list = doc.services;
      if (!list || typeof list !== "object" || Array.isArray(list)) fail(list === undefined ? "no service selected" : "services must be a mapping");
      const name = cwd().split("/").pop().toLowerCase().replace(/[^a-z0-9_-]/g, "");
      const services = Object.entries(list).map(([key, d]) => {
        if (!d || typeof d !== "object") fail(`services.${key} must be a mapping`);
        for (const k of Object.keys(d)) if (!KEYS.includes(k)) fail(`validating ${file}: services.${key}.${k} false schema`);
        for (const k of ["ports", "volumes"]) if (d[k] && !Array.isArray(d[k])) fail(`validating ${file}: services.${key}.${k} must be a array`);
        if (!d.image && !d.build) fail(`service "${key}" has neither an image nor a build context specified: invalid compose project`);
        const ports = (d.ports || []).map((v) => { const t = fill(v, `services.${key}.ports.[]`); return portOf(t) || fail(`ตัวจำลองอ่านพอร์ต "${t}" ไม่ได้ ใช้รูปแบบ "8080:80"`); });
        const mounts = (d.volumes || []).map((v) => {
          const [a, b, c] = fill(v, `services.${key}.volumes.[]`).split(":");
          if (!b || !a.startsWith(".")) fail("ตัวจำลองรองรับเฉพาะการผูกโฟลเดอร์ เช่น .:/usr/share/nginx/html:ro");
          return { from: (cwd() + "/" + a.replace(/^\.\/?/, "")).replace(/\/$/, ""), to: b.replace(/\/*$/, "/"), ro: c === "ro" };
        });
        return { key, name: d.container_name || `${name}-${key}-1`, image: full(d.image ? fill(d.image, `services.${key}.image`) : `${name}-${key}`), build: !!d.build, ports, mounts };
      }).sort((a, b) => (a.key < b.key ? -1 : 1));
      return { name, services };
    }
    function compose(args) {
      const cmd = args[0], rest = args.slice(1), flag = (...f) => rest.some((x) => f.includes(x)), words = rest.filter((x) => !x.startsWith("-"));
      if (cmd === "version") return say("Docker Compose version v5.8.1 (จำลอง)");
      if (!cmd) return note("คำสั่ง Compose ที่ใช้ได้: up down ps logs stop start restart build exec config");
      if (!["up", "down", "ps", "logs", "stop", "start", "restart", "build", "exec", "config"].includes(cmd)) fail(`unknown docker command: "compose ${cmd}"`);
      const p = project(), mine = () => containers.filter((c) => c.project === p.name).sort((a, b) => (a.name < b.name ? -1 : 1));
      const missing = cmd !== "exec" && words.find((w) => !p.services.some((x) => x.key === w));
      if (missing) fail(`no such service: ${missing}`);
      const step = (c, ...w) => w.forEach((x) => say(` Container ${c.name} ${x}`));
      const chosen = p.services.filter((x) => !words.length || words.includes(x.key));
      const make = (x) => { say(` Image ${x.image} Building`); build(["-t", x.image, "."], true); say(` Image ${x.image} Built`); };
      if (cmd === "build") { chosen.filter((x) => x.build).forEach(make); return; }
      if (cmd === "up") {
        for (const x of chosen) {
          if (x.build) { if (flag("--build") || !images.has(x.image)) make(x); continue; }
          if (images.has(x.image)) continue;
          const [n, t] = x.image.split(":");
          say(` Image ${x.image} Pulling`);
          if (!REGISTRY[n]) fail(`${DAEMON}pull access denied for ${n}, repository does not exist or may require 'docker login'`);
          if (!REGISTRY[n].includes(t)) fail(`${DAEMON}failed to resolve reference "docker.io/library/${x.image}": docker.io/library/${x.image}: not found`);
          fetchImage(n, t);
          say(` Image ${x.image} Pulled`);
        }
        if (!mine().length) say(` Network ${p.name}_default Creating\n Network ${p.name}_default Created`);
        const ready = [];
        for (const x of chosen) {
          const key = JSON.stringify([x.image, images.get(x.image).id, x.ports, x.mounts]), old = containers.find((c) => c.name === x.name);
          if (old && old.project !== p.name) fail(`${DAEMON}Conflict. The container name "/${x.name}" is already in use by container "${old.id}". You have to remove (or rename) that container to be able to reuse that name.`);
          if (old && old.key === key) { if (old.state === "running") step(old, "Running"); else ready.push(old); continue; }
          if (old) containers = containers.filter((c) => c !== old);
          const c = { name: x.name, image: x.image, ports: x.ports, mounts: x.mounts, logs: [], made: tick, state: "created", project: p.name, service: x.key, key, files: new Map(images.get(x.image).files), id: digest(x.name + ++seq) };
          containers.push(c); ready.push(c);
          step(c, ...(old ? ["Recreate", "Recreated"] : ["Creating", "Created"]));
        }
        for (const c of ready) {
          step(c, "Starting");
          const clash = c.ports.find((q) => usedBy(q.host, c));
          if (clash) fail(busy(c, clash.host));
          boot(c); step(c, "Started");
        }
        if (!flag("-d", "--detach")) { note("(ไม่ได้ใส่ -d ของจริงหน้าจอจะค้างแสดง log จนกด Ctrl+C แล้วทุกบริการหยุด)"); ready.forEach((c) => { c.state = "exited"; c.ended = tick; }); }
        return;
      }
      const list = mine().filter((c) => cmd === "exec" || !words.length || words.includes(c.service));
      const halt = (c) => { step(c, "Stopping", "Stopped"); c.state = "exited"; c.ended = tick; };
      if (cmd === "down") {
        for (const c of list) { halt(c); step(c, "Removing", "Removed"); containers = containers.filter((x) => x !== c); }
        if (list.length) say(` Network ${p.name}_default Removing\n Network ${p.name}_default Removed`);
      } else if (cmd === "ps") {
        say(table(["NAME", "IMAGE", "COMMAND", "SERVICE", "CREATED", "STATUS", "PORTS"], list.filter((c) => flag("-a", "--all") || c.state === "running").map((c) => [c.name, c.image, '"/docker-entrypoint.…"', c.service, ago(c.made) + " ago", status(c), portText(c)])));
      } else if (cmd === "logs") list.forEach((c) => c.logs.forEach((l) => say(`${c.service}-1  | ${l}`)));
      else if (cmd === "stop") list.filter((c) => c.state === "running").forEach(halt);
      else if (cmd === "start" || cmd === "restart") {
        for (const c of list) {
          const q = c.ports.find((x) => usedBy(x.host, c));
          if (q) fail(busy(c, q.host));
          step(c, cmd === "start" ? "Starting" : "Restarting", "Started"); boot(c);
        }
      } else if (cmd === "exec") {
        const c = list.find((x) => x.service === words[0]);
        if (!c || c.state !== "running") fail(`service "${words[0]}" is not running`);
        exec([c.name, ...rest.slice(rest.indexOf(words[0]) + 1)]);
      } else {
        say(`name: ${p.name}\nservices:`);
        for (const x of p.services) {
          say(`  ${x.key}:${x.build ? `\n    build:\n      context: ${cwd()}\n      dockerfile: Dockerfile` : ""}\n    image: ${x.image}`);
          if (x.mounts.length) say("    volumes:\n" + x.mounts.map((m) => `      - type: bind\n        source: ${m.from}\n        target: ${m.to.slice(0, -1)}${m.ro ? "\n        read_only: true" : ""}`).join("\n"));
          if (x.ports.length) say("    ports:\n" + x.ports.map((q) => `      - mode: ingress${q.ip === "0.0.0.0" ? "" : `\n        host_ip: ${q.ip}`}\n        target: ${q.to}\n        published: "${q.host}"\n        protocol: tcp`).join("\n"));
        }
      }
    }

    // ----- เปิดเว็บ -----
    function get(address, log) {
      const m = address.trim().match(/^(?:http:\/\/)?(?:localhost|127\.0\.0\.1)(?::(\d+))?(\/[^?#]*)?/i);
      if (!m) return { down: true, port: "?" };
      const port = +(m[1] || 80), path = decodeURI(m[2] || "/"), c = usedBy(port);
      if (!c) return { down: true, port };
      if (c.ports.find((p) => p.host === port).to !== 80) return { empty: true, port };
      const all = seen(c), file = ROOT + path.slice(1) + (path.endsWith("/") ? "index.html" : "");
      const body = all.get(file), status = body !== undefined ? 200 : path.endsWith("/") && (path === "/" || [...all.keys()].some((p) => p.startsWith(ROOT + path.slice(1)))) ? 403 : 404;
      if (log) c.logs.push(`172.17.0.1 - - "GET ${path} HTTP/1.1" ${status}`);
      return { status, port, body: body ?? errorPage(status === 403 ? "403 Forbidden" : "404 Not Found") };
    }

    const commands = {
      run, build: (a) => build(a), ps, compose, pull: (a) => pull(a[0] || fail("docker: 'docker pull' requires 1 argument")), images: listImages, rmi: removeImage, exec: (a) => exec(a),
      image(a) { if (a[0] === "ls") listImages(a.slice(1)); else if (a[0] === "rm") removeImage(a.slice(1)); else fail("ตัวจำลองนี้รองรับ docker image ls และ docker image rm"); },
      container(a) { if (a[0] === "ls") ps(a.slice(1)); else if (Object.hasOwn(commands, a[0] || "")) commands[a[0]](a.slice(1)); else fail("ตัวจำลองนี้ไม่รองรับคำสั่งนี้"); },
      stop(a) { for (const n of names(a, "stop")) { const c = find(n); if (c.state === "running") { c.state = "exited"; c.ended = tick; } say(n); } },
      start(a) { for (const n of names(a, "start")) { const c = find(n), p = c.ports.find((x) => usedBy(x.host, c)); if (p) fail(busy(c, p.host)); if (c.state !== "running") boot(c); say(n); } },
      restart(a) { for (const n of names(a, "restart")) { boot(find(n)); say(n); } },
      rm(a) {
        for (const n of names(a, "rm")) {
          const c = find(n);
          if (c.state === "running" && !a.some((x) => x === "-f" || x === "--force")) fail(`${DAEMON}cannot remove container "${c.name}": container is running: stop the container before removing or force remove`);
          containers = containers.filter((x) => x !== c);
          say(n);
        }
      },
      logs(a) { const l = find(names(a, "logs")[0]).logs; if (l.length) say(l.join("\n")); },
      version: () => say("Docker version 29.10.2 (จำลอง)"), "--version": () => say("Docker version 29.10.2 (จำลอง)"),
      help: () => note("คำสั่ง Docker ที่ใช้ได้: run pull build ps stop start restart rm logs exec images rmi compose"),
    };
    return {
      shell: {
        docker(args) {
          tick++;
          const name = args[0] || "help";
          if (!Object.hasOwn(commands, name)) fail(`docker: unknown command: docker ${name}\n\nRun 'docker --help' for more information`);
          commands[name](args.slice(1));
        },
        curl(args) {
          const a = args.filter((x) => !x.startsWith("-"))[0] || fail("curl: (2) no URL specified"), r = get(a, true);
          if (r.down) fail(`curl: (7) Failed to connect to localhost:${r.port}: Could not connect to server`);
          if (r.empty) fail("curl: (52) Empty reply from server");
          say(r.body.replace(/\n$/, ""));
        },
      },
      images: () => [...images].map(([name, m]) => ({ name, mine: !REGISTRY[name.split(":")[0]], id: m.id.slice(0, 12) })),
      containers: () => containers.map((c) => ({ name: c.name, image: c.image, state: c.state, ports: c.ports, mounted: c.mounts.length > 0 })),
      get, url: (u) => (u === undefined ? url : (url = u)),
    };
  }
  if (typeof module !== "undefined" && module.exports) { module.exports = { createDocker }; return; }

  // ----- แผงแสดงผล: Image, Container และเบราว์เซอร์ -----
  const el = (tag, cls, text) => { const e = document.createElement(tag); if (cls) e.className = cls; if (text !== undefined) e.textContent = text; return e; };
  const CSS = `
.dr-web { border: 1px solid #cbd5e1; border-radius: 6px; overflow: hidden; background: #fff; margin-top: 12px; }
.dr-bar { display: flex; gap: 6px; align-items: center; padding: 6px 8px; background: #e2e8f0; }
.dr-bar input { flex: 1; min-width: 0; border: 1px solid #94a3b8; border-radius: 12px; padding: 4px 12px; font-family: Consolas, monospace; font-size: 0.82rem; background: #fff; color: #0f172a; }
.dr-bar button { border: 1px solid #94a3b8; border-radius: 6px; background: #fff; color: #0f172a; padding: 4px 12px; cursor: pointer; font-family: inherit; font-size: 0.82rem; }
.dr-web iframe { display: block; width: 100%; height: 150px; border: 0; background: #fff; }
.dr-web p { margin: 0; padding: 24px 16px; text-align: center; color: #475569; }`;
  function panel(docker, zone) {
    const box = el("div"), zones = el("div", "gr-zones"), web = el("form", "dr-web"), bar = el("div", "dr-bar"), input = el("input"), go = el("button", "", "เปิด"), view = el("div");
    input.type = "text"; input.spellcheck = false; input.setAttribute("aria-label", "ที่อยู่เว็บ");
    bar.append(el("span", "", "🌐"), input, go);
    web.append(bar, view);
    box.append(zones, web);
    const word = { running: "🟢 ", exited: "⚪ หยุดแล้ว ", created: "🔴 เปิดไม่สำเร็จ " };
    function draw(log) {
      zones.replaceChildren(
        zone("repo", "📦 Image ในเครื่อง", docker.images().map((m) => `${m.name}${m.mine ? " (เราสร้าง)" : ""}`), "ยังไม่มี"),
        zone("stage", "🚢 Container", docker.containers().map((c) => `${word[c.state]}${c.name} ← ${c.image}${c.ports.map((p) => ` · ${p.host}→${p.to}`).join("")}${c.mounted ? " · 📁 ผูกโฟลเดอร์" : ""}`), "ยังไม่มี"));
      if (document.activeElement !== input) input.value = docker.url();
      const r = docker.get(docker.url(), log);
      if (r.down || r.empty) view.replaceChildren(el("p", "", r.down ? `เข้าเว็บไม่ได้: ไม่มี Container ใดเปิดพอร์ต ${r.port}` : `พอร์ต ${r.port} เปิดอยู่ แต่ไม่มีโปรแกรมตอบ ตรวจเลขพอร์ตฝั่งขวา (nginx ใช้ 80)`));
      else {
        const f = el("iframe");
        f.setAttribute("sandbox", ""); f.title = "หน้าเว็บจาก Container";
        f.srcdoc = `<style>body{font-family:Sarabun,Tahoma,sans-serif;margin:12px}h1{font-size:1.4rem}a{pointer-events:none}</style>` + r.body;
        view.replaceChildren(f);
      }
    }
    web.onsubmit = (e) => { e.preventDefault(); docker.url(input.value); input.blur(); draw(true); };
    draw();
    return { box, draw };
  }
  document.head.append(el("style", "", CSS));
  window.DockerSim = { createDocker, panel };
})();
