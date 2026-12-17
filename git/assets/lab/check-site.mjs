// ตรวจเว็บ HTML ก่อนเผยแพร่: node tools/check-site.mjs
// ตรวจ: ลิงก์และไฟล์ที่ไม่มีจริง, ตัวพิมพ์เล็กใหญ่, ที่อยู่ในเครื่อง, คำอธิบายรูป, ชื่อแท็บ และเครื่องหมาย Conflict

// files คือ Map ของ ชื่อไฟล์ → เนื้อหา (ไฟล์ที่ไม่ใช่ข้อความให้ใส่ "")
export function checkSite(files) {
  const problems = [], names = [...files.keys()];
  const add = (file, line, text) => problems.push({ file, line, text });

  if (!files.has("index.html")) add("index.html", 1, "ไม่มีไฟล์หน้าแรก index.html");
  if (files.has(".env")) add(".env", 1, "ห้ามเก็บ .env ใน Git");

  for (const [file, text] of files) {
    if (!/\.(html|css)$/i.test(file)) continue;
    const lineAt = (i) => text.slice(0, i).split("\n").length;
    const mark = text.search(/^(<{7} |>{7} )/m);
    if (mark >= 0) add(file, lineAt(mark), "ยังมีเครื่องหมาย Conflict ค้างอยู่");
    if (!/\.html$/i.test(file)) continue;

    // ส่วนที่เป็นหมายเหตุไม่ต้องตรวจ แทนด้วยช่องว่างเพื่อให้เลขบรรทัดคงเดิม
    const page = text.replace(/<!--[^]*?-->/g, (c) => c.replace(/[^\n]/g, " "));
    const title = page.match(/<title[^>]*>([^<]*)<\/title>/i);
    if (!title || !title[1].trim()) add(file, 1, "ไม่มีชื่อแท็บ <title>");
    else if (title[1].trim() === "Document") add(file, lineAt(title.index), "ชื่อแท็บยังเป็น Document");

    for (const tag of page.matchAll(/<[a-z][^>]*>/gi)) {
      const line = lineAt(tag.index);
      if (/^<img\b/i.test(tag[0]) && !/\salt\s*=/i.test(tag[0])) add(file, line, "รูปไม่มีคำอธิบาย alt");
      for (const m of tag[0].matchAll(/\s(?:href|src)\s*=\s*(?:"([^"]*)"|'([^']*)')/gi)) {
        const link = (m[1] ?? m[2]).trim();
        if (/^[a-z]:[\\/]|^file:|\\/i.test(link)) { add(file, line, `${link} เป็นที่อยู่ในเครื่อง คนอื่นเปิดไม่ได้`); continue; }
        if (link === "" || /^(#|[a-z][a-z0-9+.-]*:|\/\/)/i.test(link)) continue; // เว็บอื่น อีเมล หรือจุดในหน้าเดิม
        if (link.startsWith("/")) { add(file, line, `${link} ขึ้นต้นด้วย / ให้เอาออก เพราะเว็บอยู่ใต้ /ชื่อ-repository/`); continue; }
        const parts = file.split("/").slice(0, -1);
        for (const x of decodeURI(link.split(/[?#]/)[0]).split("/")) { if (x === "..") parts.pop(); else if (x && x !== ".") parts.push(x); }
        const target = parts.join("/"), folder = target ? target + "/" : "";
        if (files.has(target) || files.has(folder + "index.html")) continue;
        const same = names.find((n) => n.toLowerCase() === target.toLowerCase());
        add(file, line, same ? `${link} ตัวพิมพ์ไม่ตรงกับไฟล์จริง ${same}` : `${link} ไม่มีไฟล์นี้`);
      }
    }
  }
  return problems;
}

// ส่วนนี้ทำงานเมื่อเรียกด้วย Node.js
if (typeof process !== "undefined" && process.versions?.node) {
  const { readdirSync, readFileSync } = await import("node:fs");
  const files = new Map();
  const walk = (dir) => {
    for (const e of readdirSync(dir || ".", { withFileTypes: true })) {
      const path = dir + e.name;
      if (e.isDirectory()) { if (![".git", "node_modules"].includes(e.name)) walk(path + "/"); }
      else files.set(path, /\.(html|css)$/i.test(e.name) ? readFileSync(path, "utf8") : "");
    }
  };
  walk("");
  // .env ในเครื่องไม่ผิด ถ้า Git ไม่ได้เก็บ จึงตรวจเฉพาะบน GitHub
  if (!process.env.GITHUB_ACTIONS) files.delete(".env");
  const problems = checkSite(files), pages = [...files.keys()].filter((f) => /\.html$/i.test(f)).length;
  for (const p of problems) {
    console.log(`✗ ${p.file}:${p.line} ${p.text}`);
    if (process.env.GITHUB_ACTIONS) console.log(`::error file=${p.file},line=${p.line}::${p.text}`); // ให้ขึ้นในหน้า Files changed
  }
  console.log(problems.length ? `\nไม่ผ่าน: พบ ${problems.length} จุด จาก ${pages} หน้า` : `✓ ผ่าน: ตรวจ ${pages} หน้า`);
  process.exitCode = problems.length ? 1 : 0;
}
