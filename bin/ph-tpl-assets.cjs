#!/usr/bin/env node
/* Dev tool: make every image a tpl preset references exist in assets/images/prospects/.
 * Design hash names are mapped to an existing identical file (by md5) or copied from the design's assets folder.
 * node bin/ph-tpl-assets.cjs <design assets dir> [<design assets dir> ...] */
const fs = require('fs'), path = require('path'), crypto = require('crypto');
const ROOT = path.resolve(__dirname, '..');
const lib = path.join(ROOT, 'assets/images/prospects');
const md5 = (f) => crypto.createHash('md5').update(fs.readFileSync(f)).digest('hex');
const byHash = new Map();
for (const f of fs.readdirSync(lib)) { const p = path.join(lib, f); if (fs.statSync(p).isFile()) byHash.set(md5(p), f); }
const dirs = process.argv.slice(2);
let remapped = 0, copied = 0; const unknown = new Set();
for (const d of fs.readdirSync(path.join(ROOT, 'widgets'))) {
	const t = path.join(ROOT, 'widgets', d, 'tpl');
	if (!fs.existsSync(t)) continue;
	for (const f of fs.readdirSync(t)) {
		const p = path.join(t, f); const s = fs.readFileSync(p, 'utf8');
		const out = s.replace(/(?:\.\/)?assets\/([\w.-]+\.(?:png|webp|jpg|jpeg|svg|gif))/g, (m, name) => {
			if (fs.existsSync(path.join(lib, name))) return 'assets/' + name;
			const src = dirs.map((x) => path.join(x, name)).find((x) => fs.existsSync(x));
			if (!src) { unknown.add(name); return m; }
			const h = md5(src);
			if (byHash.has(h)) { remapped++; return 'assets/' + byHash.get(h); }
			fs.copyFileSync(src, path.join(lib, name)); byHash.set(h, name); copied++; return 'assets/' + name;
		});
		if (out !== s) fs.writeFileSync(p, out);
	}
}
console.log({ remapped, copied, unknown: [...unknown] });
