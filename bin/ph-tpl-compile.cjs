#!/usr/bin/env node
/**
 * Design section -> editable template ("tpl") compiler. Dev tool, not shipped.
 *
 *   node bin/ph-tpl-compile.cjs --design <file.dc.html> --find <regex on section text> \
 *        --out widgets/ph-faq/tpl --key em [--wrap abm-tpl] [--labels labels.json] [--sections "Header,Questions"]
 *
 * Reads one static section of a design export and writes
 *   <out>/<key>.html  markup with {{field}} / {{#rows}}..{{/rows}} placeholders
 *   <out>/<key>.json  schema + the design copy as defaults (what the Elementor panel shows)
 * Same design, same bytes: rendering the template with its defaults gives the section's markup back.
 * includes/ph-tpl.php registers the controls and renders the template.
 */
'use strict';
const fs = require('fs');
const path = require('path');
const crypto = require('crypto');

const args = {};
for (let i = 2; i < process.argv.length; i += 2) args[process.argv[i].replace(/^--/, '')] = process.argv[i + 1];
const ROOT = path.resolve(__dirname, '..');
const VOID = new Set(['img', 'br', 'hr', 'input', 'meta', 'link', 'source', 'area', 'base', 'col', 'embed', 'param', 'track', 'wbr']);
const RAW_TEXT = new Set(['svg', 'style', 'script', 'textarea']);

// --group <regex>: every element whose class matches becomes its own panel section. --norepeat <regex>: its children are never a repeater.
// --loop <class>: the children are printed twice in the design (endless ticker): only the first half is editable, the copy follows it.
const GROUP = args.group ? new RegExp(args.group) : null;
// --ignore <regex>: classes that may differ between repeated siblings.
const IGN = args.ignore ? new RegExp(args.ignore) : null;
const NOREP = args.norepeat ? new RegExp(args.norepeat) : null;

/* ---------------- parser ---------------- */
function parse(html) {
	const re = /<!--[\s\S]*?-->|<\/[a-zA-Z][^>]*>|<[a-zA-Z][^\s>\/]*(?:\s+[^\s=>\/]+(?:\s*=\s*(?:"[^"]*"|'[^']*'|[^\s>]+))?)*\s*\/?>|[^<]+|</g;
	const root = { t: 'root', children: [] };
	const stack = [root];
	let m;
	while ((m = re.exec(html))) {
		const s = m[0];
		const top = stack[stack.length - 1];
		if (s.startsWith('<!--')) { top.children.push({ t: 'comment', v: s }); continue; }
		if (s.startsWith('</')) {
			const name = s.slice(2, -1).trim().toLowerCase();
			for (let i = stack.length - 1; i > 0; i--) if (stack[i].name === name) { stack.length = i; break; }
			continue;
		}
		if (s.startsWith('<') && s.length > 1 && /[a-zA-Z]/.test(s[1])) {
			const nm = /^<([a-zA-Z][^\s>\/]*)/.exec(s)[1];
			const name = nm.toLowerCase();
			const attrs = [];
			const ar = /\s+([^\s=>\/]+)(?:\s*=\s*(?:"([^"]*)"|'([^']*)'|([^\s>]+)))?/g;
			const inner = s.slice(1 + nm.length);
			let a;
			while ((a = ar.exec(inner))) attrs.push({ k: a[1], v: a[2] !== undefined ? a[2] : a[3] !== undefined ? a[3] : a[4] !== undefined ? a[4] : null });
			const el = { t: 'el', name, tag: nm, attrs, children: [], selfClose: /\/>$/.test(s) };
			top.children.push(el);
			if (!VOID.has(name) && !el.selfClose) stack.push(el);
			continue;
		}
		top.children.push({ t: 'text', v: s });
	}
	return root;
}

const decode = (s) => s.replace(/&nbsp;/g, ' ').replace(/&lt;/g, '<').replace(/&gt;/g, '>').replace(/&quot;/g, '"').replace(/&#39;|&#x27;/g, "'").replace(/&amp;/g, '&');
const classes = (el) => ((el.attrs.find((a) => a.k === 'class') || {}).v || '').split(/\s+/).filter(Boolean);
const attr = (el, k) => { const a = el.attrs.find((x) => x.k === k); return a ? a.v : undefined; };

/* ---------------- signatures (to find repeated siblings) ---------------- */
const IGNORE_CLASS = /^(float\d?|on|active|open|o|b|y|n|g|r|p\d|t\d|o\d|d\d|i\d|f\d|reveal|in|show)$/;
function sig(n) {
	if (n.t === 'text') return n.v.trim() ? 'T' : '';
	if (n.t === 'comment') return '';
	const cls = classes(n).filter((c) => !IGNORE_CLASS.test(c) && !(IGN && IGN.test(c))).sort().join('.');
	let kids = '';
	if (!RAW_TEXT.has(n.name)) kids = n.children.map(sig).filter(Boolean).join(',');
	else kids = n.name === 'svg' ? 'svg' : '';
	return n.name + (cls ? '.' + cls : '') + '(' + kids + ')';
}
function hasSlot(n) {
	if (n.t === 'text') return !!n.v.trim();
	if (n.t !== 'el') return false;
	if (n.name === 'img' || (n.name === 'a' && attr(n, 'href') !== undefined)) return true;
	if (RAW_TEXT.has(n.name)) return false;
	return n.children.some(hasSlot);
}

/* ---------------- image mapping ---------------- */
const IMG_DIR = path.join(ROOT, 'assets', 'images', 'prospects');
const existing = new Map();
for (const f of fs.readdirSync(IMG_DIR)) existing.set(crypto.createHash('md5').update(fs.readFileSync(path.join(IMG_DIR, f))).digest('hex'), f);
const designDir = path.dirname(args.design);
function mapAsset(rel) {
	const p = path.join(designDir, rel);
	if (!fs.existsSync(p)) return rel;
	const h = crypto.createHash('md5').update(fs.readFileSync(p)).digest('hex');
	if (existing.has(h)) return 'assets/' + existing.get(h).replace(/^assets\//, '');
	const name = path.basename(rel);
	fs.copyFileSync(p, path.join(IMG_DIR, name));
	existing.set(h, name);
	return 'assets/' + name;
}

/* ---------------- icon library ---------------- */
const cp = require('child_process');
const PHP = process.env.PHP || 'C:/Users/USER/AppData/Local/Programs/php/php.exe';
let LIB = null;
function loadLib() {
	if (LIB) return LIB;
	const php = process.env.PHP || 'C:/Users/USER/AppData/Roaming/Local/lightning-services/php-8.2.30+1/bin/win64/php.exe';
	const code = "<?php define('ABSPATH','/');define('NEXORA_ELE_PATH'," + JSON.stringify(ROOT + '/') + ");function __($s){return $s;}function esc_html__($s){return $s;}require NEXORA_ELE_PATH.'widgets/ph-ob-lib/lib.php';echo json_encode(nexora_ph_ob_icon_paths());";
	const f = path.join(process.env.TEMP || '/tmp', 'ph-tpl-lib.php');
	fs.writeFileSync(f, code);
	const paths = JSON.parse(cp.execFileSync(php, ['-d', 'extension_dir=' + path.dirname(php) + '/ext', '-d', 'extension=mbstring', f], { encoding: 'utf8' }));
	const nm = (x) => x.replace(/\s+/g, ' ').replace(/> </g, '><').trim();
	LIB = new Map(Object.entries(paths).map(([k, v]) => [nm(v), k]));
	return LIB;
}
function ser(n) {
	if (n.t === 'text' || n.t === 'comment') return n.v;
	let out = '<' + n.tag + n.attrs.map((a) => ' ' + a.k + (a.v === null ? '' : '="' + a.v + '"')).join('') + (n.selfClose ? ' />' : '>');
	if (VOID.has(n.name) || n.selfClose) return out;
	return out + n.children.map(ser).join('') + '</' + n.tag + '>';
}

/* ---------------- label heuristics ---------------- */
function labelFor(el, kind, parent, nth) {
	const c = classes(el);
	const pc = parent ? classes(parent) : [];
	const tag = el.name;
	if (kind === 'href') return 'Link';
	if (kind === 'src') return 'Image';
	if (kind === 'alt') return 'Image alt';
	if (c.includes('tag') || pc.includes('tag')) return 'Eyebrow';
	if (c.includes('grad-text') || pc.includes('grad-text')) return 'Highlight';
	if (/^h[1-2]$/.test(tag) || (parent && /^h[1-2]$/.test(parent.name))) return 'Heading';
	if (/^h[3-6]$/.test(tag) || (parent && /^h[3-6]$/.test(parent.name))) return 'Title';
	if (c.includes('lead') || pc.includes('lead')) return 'Description';
	if (tag === 'p') return 'Text';
	if (tag === 'a' || (parent && parent.name === 'a')) return 'Button label';
	if (tag === 'b' || tag === 'strong' || tag === 'figcaption') return 'Label';
	if (tag === 'li') return 'Item';
	if (tag === 'summary') return 'Question';
	return 'Text';
}

/* ---------------- compile ---------------- */
function Scope() { return { fields: [], ids: 0, labels: {}, markers: [] }; }
function addField(scope, type, def, label) {
	const id = 'f' + ++scope.ids;
	scope.labels[label] = (scope.labels[label] || 0) + 1;
	const n = scope.labels[label];
	scope.fields.push({ id, label: n > 1 ? label + ' ' + n : label, type, default: def, group: scope.group });
	return id;
}

function openTag(el, scope, ctx) {
	let out = '<' + el.tag;
	const ei = ctx.item ? (scope.ei = (scope.ei || 0) + 1) : 0;
	if (ctx.item && !scope.attrMap) scope.attrMap = {};
	for (const a of el.attrs) {
		let v = a.v;
		if (v === null) { out += ' ' + a.k; continue; }
		if (a.k === 'href' && el.name === 'a') {
			const id = addField(scope, 'url', v, labelFor(el, 'href'));
			out += ' href="{{@' + id + '}}"';
			continue;
		}
		if (a.k === 'src' && el.name === 'img') {
			const rel = /^assets\//.test(v) ? mapAsset(v) : v;
			const id = addField(scope, 'image', rel, labelFor(el, 'src'));
			out += ' src="{{@' + id + '}}"';
			continue;
		}
		if (a.k === 'alt' && el.name === 'img') {
			const id = addField(scope, 'text', decode(v), labelFor(el, 'alt'));
			out += ' alt="{{' + id + '}}"';
			continue;
		}
		if (ctx.item && (a.k === 'class' || a.k === 'style' || a.k === 'open' || a.k === 'for' || a.k === 'aria-hidden' || el.name === 'svg')) {
			const key = ei + ':' + a.k;
			scope.markers.push(key);
			scope.attrMap[key] = v;
			out += ' ' + a.k + '="\u0001' + key + '\u0002"';
			continue;
		}
		out += ' ' + a.k + '="' + v + '"';
	}
	if (ctx.item) {
		for (const kind of ['class', 'style', 'aria-hidden']) {
			if (el.attrs.some((a) => a.k === kind)) continue;
			const key = ei + ':' + kind;
			scope.markers.push(key);
			scope.attrMap[key] = undefined;
			out += '\u0003' + key + '\u0004';
		}
	}
	return out + (el.selfClose ? ' />' : '>');
}

function emitNode(n, scope, ctx, parent) {
	if (n.t === 'comment') return '';
	if (n.t === 'text') {
		if (ctx.raw || !n.v.trim()) return n.v;
		const m = /^(\s*)([\s\S]*?)(\s*)$/.exec(n.v);
		const lab = labelFor(parent || { name: '', attrs: [] }, 'text', ctx.grand, 0);
		const id = addField(scope, m[2].length > 90 || m[2].includes('\n') ? 'textarea' : 'text', decode(m[2]), lab);
		return m[1] + '{{' + id + '}}' + m[3];
	}
	if (n.name === 'svg' && !ctx.raw) {
		const innerRaw = n.children.map(ser).join('').replace(/\s+/g, ' ').replace(/> </g, '><').trim();
		const key = !ctx.noIcon && /viewBox="0 0 24 24"/.test(n.attrs.map((a) => a.k + '="' + a.v + '"').join(' ')) ? loadLib().get(innerRaw) : undefined;
		let o = openTag(n, scope, ctx);
		if (key) {
			const id = addField(scope, 'icon', key, 'Icon');
			return o + '{{~' + id + '}}</svg>';
		}
		if (ctx.item) {
			const ei = scope.ei;
			const mk = ei + ':__inner';
			scope.markers.push(mk);
			scope.attrMap[mk] = n.children.map(ser).join('');
			return o + '\u0001' + mk + '\u0002</svg>';
		}
		return o + n.children.map(ser).join('') + '</svg>';
	}
	const raw = ctx.raw || RAW_TEXT.has(n.name);
	const prevGroup = scope.group;
	const cl = classes(n).join(' ');
	if (GROUP && !ctx.item && GROUP.test(cl)) {
		// same key (last class: n3, p1) = same panel section, so a step and its caption are edited together
		const gc = cl.replace(/\bspan\d\b/g, '');
		const key = /\b[a-z]+\d+\b/.test(gc) ? /\b[a-z]+\d+\b/.exec(gc)[0] : 'g' + scope.groups.size;
		if (!scope.groups.has(key)) scope.groups.set(key, groupName(n));
		else if (args.grouplast) scope.groups.set(key, groupName(n));
		scope.group = key;
	}
	let out = openTag(n, scope, ctx);
	if (VOID.has(n.name) || n.selfClose) { scope.group = prevGroup; return out; }
	if (args.loop && cl.split(' ').includes(args.loop)) {
		const els = n.children.filter((c) => c.t === 'el');
		if (els.length % 2 || ser(els[0]) !== ser(els[els.length / 2])) throw new Error('loop halves differ');
		n = Object.assign({}, n, { children: n.children.slice(0, n.children.indexOf(els[els.length / 2])) });
		const half = emitChildren(n, scope, Object.assign({}, ctx, { raw, grand: parent }));
		scope.group = prevGroup;
		return out + half + half + '</' + n.tag + '>';
	}
	out += emitChildren(n, scope, Object.assign({}, ctx, { raw, grand: parent }));
	scope.group = prevGroup;
	return out + '</' + n.tag + '>';
}

function groupName(n) {
	const find = (e, t) => { for (const c of e.children || []) { if (c.t !== 'el') continue; if (t(c)) return c; const r = RAW_TEXT.has(c.name) ? null : find(c, t); if (r) return r; } return null; };
	const txt = (e) => (e.t === 'text' ? e.v : e.t === 'el' && !RAW_TEXT.has(e.name) ? e.children.map(txt).join(' ') : '');
	const el = find(n, (c) => classes(c).some((x) => /^(sb-k|cq-l)$/.test(x))) || find(n, (c) => /^h[3-4]$/.test(c.name)) || find(n, (c) => c.name === 'b') || n;
	return decode(txt(el)).replace(/\s+/g, ' ').trim().slice(0, 40);
}

function emitChildren(node, scope, ctx) {
	const kids = node.children;
	let out = '';
	let i = 0;
	while (i < kids.length) {
		const k = kids[i];
		if (!ctx.raw && !ctx.noRepeat && !(NOREP && NOREP.test(classes(node).join(' '))) && k.t === 'el' && sig(k) && hasSlot(k)) {
			// consecutive sibling elements with the same signature (whitespace between is allowed)
			let j = i, last = i;
			const s0 = sig(k);
			const seps = [];
			let cur = i;
			const run = [i];
			while (true) {
				let nx = cur + 1, sepText = '';
				while (nx < kids.length && (kids[nx].t === 'comment' || (kids[nx].t === 'text' && !kids[nx].v.trim()))) { if (kids[nx].t === 'text') sepText += kids[nx].v; nx++; }
				if (nx < kids.length && kids[nx].t === 'el' && sig(kids[nx]) === s0) { run.push(nx); seps.push(sepText); cur = nx; } else break;
			}
			if (run.length >= 2) {
				const rid = 'r' + (++ctx.rep.n);
				const items = [];
				const strs = [];
				const build = (noIcon) => {
					items.length = 0; strs.length = 0;
					for (const idx of run) {
						const sc = Scope();
						const body = emitNode(kids[idx], sc, { item: true, rep: ctx.rep, noRepeat: true, noIcon, grand: node }, node);
						items.push(sc); strs.push(body);
					}
				};
				const savedN = ctx.rep.n;
				build(false);
				const sameShape = () => items.every((it) => it.fields.length === items[0].fields.length && it.fields.every((f, i) => f.type === items[0].fields[i].type) && it.markers.length === items[0].markers.length);
				// A short and a long copy of the same field: one textarea, not a different shape.
				if (items.every((it) => it.fields.length === items[0].fields.length)) items[0].fields.forEach((f, i) => { const t = items.map((it) => it.fields[i].type); if (t.includes('text') && t.includes('textarea') && t.every((x) => /^text/.test(x))) items.forEach((it) => { it.fields[i].type = 'textarea'; }); });
				if (!sameShape()) build(true);
				// variable attributes (class/style/open) that differ between rows become hidden row fields
				let tpl = strs[0];
				const vfields = [];
				items[0].markers.forEach((key, m) => {
					const vals = items.map((it) => (it.attrMap ? it.attrMap[key] : undefined));
					const mark = '\u0001' + key + '\u0002';
					const abs = '\u0003' + key + '\u0004';
					const attrName = key.split(':')[1];
					if (vals.every((v) => v === undefined)) tpl = tpl.split(abs).join('');
					else if (vals.every((v) => v === vals[0])) tpl = tpl.split(mark).join(vals[0]);
					else if (attrName === '__inner') {
						const id = 'v' + m;
						tpl = tpl.split(mark).join('{{{' + id + '}}}');
						vfields.push({ id, label: 'Icon markup ' + (vfields.length + 1), type: 'hidden', defaults: vals });
					} else if (vals.some((v) => v === undefined)) {
						const id = 'v' + m;
						tpl = tpl.split(' ' + attrName + '="' + mark + '"').join(' {{{' + id + '}}}').split(abs).join(' {{{' + id + '}}}');
						vfields.push({ id, label: 'Attribute ' + (vfields.length + 1), type: 'hidden', defaults: vals.map((v) => (v === undefined ? '' : attrName + '="' + v + '"')) });
					} else {
						const id = 'v' + m;
						tpl = tpl.split(mark).join('{{' + id + '}}');
						vfields.push({ id, label: 'Style ' + (vfields.length + 1), type: 'hidden', defaults: vals });
					}
				});
				const fields = items[0].fields.map((f) => ({ id: f.id, label: f.label, type: f.type }));
				const rows = items.map((it, ri) => {
					const r = {};
					for (const f of it.fields) r[f.id] = f.default;
					for (const vf of vfields) r[vf.id] = vf.defaults[ri];
					return r;
				});
				ctx.rep.list.push({ id: rid, fields: fields.concat(vfields.map((v) => ({ id: v.id, label: v.label, type: 'hidden' }))), rows, sep: seps[0] || '', group: scope.group });
				out += '{{#' + rid + '}}' + tpl + (seps.some((x) => x) ? ' ' : '') + '{{/' + rid + '}}';
				i = run[run.length - 1] + 1;
				continue;
			}
		}
		out += emitNode(k, scope, ctx, node);
		i++;
	}
	return out;
}

function main() {
	const src = fs.readFileSync(args.design, 'utf8');
	const re = /<(section|footer|header)\b[^>]*>/g;
	let m; const ix = [];
	while ((m = re.exec(src))) ix.push(m.index);
	const text = (h) => h.replace(/<script[\s\S]*?<\/script>|<style[\s\S]*?<\/style>/g, '').replace(/<[^>]+>/g, ' ').replace(/&amp;/g, '&').replace(/\s+/g, ' ').trim();
	const rx = new RegExp(args.find, 'i');
	let sec = null;
	ix.forEach((i, k) => { if (!sec && rx.test(text(src.slice(i, k + 1 < ix.length ? ix[k + 1] : i + 80000)).slice(0, 400))) sec = src.slice(i, k + 1 < ix.length ? ix[k + 1] : i + 80000); });
	if (!sec) { console.error('section not found: ' + args.find); process.exit(1); }
	const cut = sec.search(/<!--\s*\d+[^>]*-->\s*$/);
	if (cut > 0) sec = sec.slice(0, cut);
	sec = sec.replace(/\s+$/, '');
	const root = parse(sec);
	const el = root.children.find((c) => c.t === 'el');
	const scope = Scope();
	scope.groups = new Map();
	const rep = { n: 0, list: [] };
	const html = emitNode(el, scope, { rep }, null);

	// readable labels: generic names get a hint of the copy they edit
	const hint = (v) => String(v).replace(/\s+/g, ' ').trim().slice(0, 26) + (String(v).trim().length > 26 ? '…' : '');
	for (const f of scope.fields) {
		if ((f.type === 'text' || f.type === 'textarea') && /^(Text|Item|Label|Title|Button label|Question|Eyebrow|Heading|Highlight|Description)( \d+)?$/.test(f.label) && f.default && !/^(Eyebrow|Heading|Highlight|Description)$/.test(f.label)) f.label += ' · ' + hint(f.default);
		if (f.type === 'icon') f.label = f.label.replace(/ \d+$/, '') + ' (' + f.id + ')';
	}
	// schema
	const sectionNames = (args.sections || '').split(',').map((s) => s.trim()).filter(Boolean);
	const sections = [];
	const own = scope.fields.filter((f) => !f.group);
	if (own.length) sections.push({ label: sectionNames.shift() || 'Content', fields: own.map((f) => ({ id: f.id, label: f.label, type: f.type, default: f.default })) });
	const byGroup = (g) => rep.list.filter((r) => r.group === g);
	const pushRep = (r, name) => {
		sections.push({ label: name || sectionNames.shift() || 'List · ' + hint((r.rows[0] && Object.values(r.rows[0]).find((v) => typeof v === 'string' && v.length > 3 && !/^(\w+=|(\.\/)?assets\/)/.test(v) && !/[:;{}]/.test(v))) || r.id), repeater: { id: r.id, label: 'Items', fields: r.fields, rows: r.rows } });
	};
	byGroup(undefined).forEach((r) => pushRep(r));
	for (const [g, name] of scope.groups) {
		const gf = scope.fields.filter((f) => f.group === g);
		if (gf.length) sections.push({ label: name, fields: gf.map((f) => ({ id: f.id, label: f.label, type: f.type, default: f.default })) });
		byGroup(g).forEach((r, i, a) => pushRep(r, name + ' · items' + (a.length > 1 ? ' ' + (i + 1) : '')));
	}
	const design = /^(em|lgem)$/.test(args.key) ? 'em' : /^(at|atc|lgat)$/.test(args.key) ? 'at' : /^(hs|hsc|lghs)$/.test(args.key) ? 'hs' : /^(gt|fn|lggt|lgfn)$/.test(args.key) ? 'gt' : /^(aw|lgaw)$/.test(args.key) ? 'aw' : '';
	const out = Object.assign({ key: args.key, wrap: args.wrap || '', design }, args.append ? { append: args.append.split(',') } : {}, { sections });
	const dir = path.resolve(ROOT, args.out);
	fs.mkdirSync(dir, { recursive: true });
	fs.writeFileSync(path.join(dir, args.key + '.html'), html + '\n');
	fs.writeFileSync(path.join(dir, args.key + '.json'), JSON.stringify(out, null, 1) + '\n');
	const nf = scope.fields.length, nr = rep.list.length;
	console.log(`${args.key}: ${nf} fields, ${nr} repeaters (${rep.list.map((r) => r.id + 'x' + r.rows.length + '/' + r.fields.length + 'f').join(', ')}) -> ${path.relative(ROOT, dir)}`);
}
main();
