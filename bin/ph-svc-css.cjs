#!/usr/bin/env node
/* Dev tool: build assets/css/nexora-ph-svc.css, the design CSS for every tpl preset.
 * Per design (em / at / hs): keep the rules whose classes/ids all occur in that design's presets, scope them under
 * ".nexora-ph .nx-<design>" and namespace the keyframes. Nothing outside the wrapper is touched.
 * The Go-To-Market and Fintech pages share one design (the Fintech CSS is the GTM CSS plus its own additions), so both use the
 * scope .nx-gt and their own file, assets/css/nexora-ph-svc-gt.css: nexora-ph-svc.css does not change because of them.
 * node bin/ph-svc-css.cjs */
const fs = require('fs'), path = require('path');
const ROOT = path.resolve(__dirname, '..');
const D = 'C:/Users/USER/Downloads/';
const DESIGNS = {
	em: D + 'Service page Email Marketing-html (1)/EmailMarketing.dc.html',
	at: D + 'Service page Attio CRM Setup (new)-html (1)/AttioCRM.dc.html',
	hs: D + 'Service page HubSpot CRM Consulting (new)-html/HubSpotCRM.dc.html',
	gt: D + 'Service page Fintech Lead Generation (new)-html/FintechLeadGen.dc.html',
	aw: D + 'Service page AI Workflow Automation-html (2)/AIWorkflowServices.dc.html',
};
const designOf = (key) => (/^(em|lgem)$/.test(key) ? 'em' : /^(at|atc|lgat)$/.test(key) ? 'at' : /^(hs|hsc|lghs)$/.test(key) ? 'hs' : /^(gt|fn|lggt|lgfn)$/.test(key) ? 'gt' : /^(aw|lgaw)$/.test(key) ? 'aw' : null);

/* ---- used tokens per design ---- */
const used = { em: new Set(), at: new Set(), hs: new Set(), gt: new Set(), aw: new Set() };
for (const d of fs.readdirSync(path.join(ROOT, 'widgets'))) {
	const t = path.join(ROOT, 'widgets', d, 'tpl');
	if (!fs.existsSync(t)) continue;
	for (const f of fs.readdirSync(t)) {
		const m = /^(.+)\.html$/.exec(f); if (!m) continue;
		const des = designOf(m[1]); if (!des) continue;
		const html = fs.readFileSync(path.join(t, f), 'utf8');
		for (const x of html.matchAll(/class="([^"]*)"/g)) x[1].split(/\s+/).forEach((c) => c && !/[{}]/.test(c) && used[des].add('.' + c));
		for (const x of html.matchAll(/\bid="([^"{}]+)"/g)) used[des].add('#' + x[1]);
		const j = JSON.parse(fs.readFileSync(path.join(t, m[1] + '.json'), 'utf8'));
		if (j.wrap) j.wrap.split(/\s+/).forEach((c) => used[des].add('.' + c));
		const walk = (o) => { if (typeof o === 'string') { for (const x of o.matchAll(/class="([^"]*)"/g)) x[1].split(/\s+/).forEach((c) => c && used[des].add('.' + c)); for (const x of o.matchAll(/\bid="([^"]*)"/g)) used[des].add('#' + x[1]); if (/^[\w\- ]+$/.test(o)) o.split(/\s+/).forEach((c) => c && used[des].add('.' + c)); } else if (o && typeof o === 'object') Object.values(o).forEach(walk); };
		walk(j.sections);
	}
}

// Plain plugin widgets that also render inside the .nx-<design> wrapper (stories 'crm' header).
for (const f of ['widgets/ph-stories/markup.html', 'widgets/ph-cases/markup.html']) { const html = fs.readFileSync(path.join(ROOT, f), 'utf8'); for (const des of f.includes('ph-cases') ? ['gt'] : ['em', 'at', 'hs', 'gt', 'aw']) { if (des !== 'gt' && des !== 'aw') used[des].add('.hsp'); for (const x of html.matchAll(/class="([^"]*)"/g)) x[1].split(/\s+/).forEach((c) => c && !/[{}]/.test(c) && used[des].add('.' + c)); for (const x of html.matchAll(/\bid="([^"{}]+)"/g)) used[des].add('#' + x[1]); } }

/* ---- css parsing ---- */
function parse(c, media = '') {
	const out = []; let i = 0;
	while (i < c.length) {
		const o = c.indexOf('{', i); if (o < 0) break;
		const sel = c.slice(i, o).trim(); let dd = 1, j = o + 1;
		while (j < c.length && dd > 0) { if (c[j] === '{') dd++; else if (c[j] === '}') dd--; j++; }
		const body = c.slice(o + 1, j - 1);
		if (/^@(media|supports)/.test(sel)) out.push(...parse(body, sel));
		else if (/^@keyframes/.test(sel)) out.push({ kf: sel.replace(/^@keyframes\s+/, '').trim(), body });
		else if (!sel.startsWith('@')) out.push({ sel, body, media });
		i = j;
	}
	return out;
}
function splitList(s) { const r = []; let d = 0, cur = ''; for (const ch of s) { if ('([' .includes(ch)) d++; if (')]'.includes(ch)) d--; if (ch === ',' && d === 0) { r.push(cur); cur = ''; } else cur += ch; } if (cur.trim()) r.push(cur); return r.map((x) => x.trim()).filter(Boolean); }
function splitDecls(b) { const r = []; let d = 0, q = '', cur = ''; for (const ch of b) { if (q) { if (ch === q) q = ''; } else if (ch === '"' || ch === "'") q = ch; else if (ch === '(') d++; else if (ch === ')') d--; if (ch === ';' && d === 0 && !q) { if (cur.trim()) r.push(cur.trim()); cur = ''; } else cur += ch; } if (cur.trim()) r.push(cur.trim()); return r; }
function keep(sel, u) {
	const s = sel.replace(/:not\([^)]*\)/g, '').replace(/\[[^\]]*\]/g, '');
	for (const m of s.matchAll(/\.(-?[_a-zA-Z][\w-]*)/g)) if (!u.has('.' + m[1])) return false;
	for (const m of s.matchAll(/#([_a-zA-Z][\w-]*)/g)) if (!u.has('#' + m[1])) return false;
	return true;
}

// Properties the plugin's shared CSS forces with !important, per class: the design value must be forced too.
const IMP = fs.existsSync(path.join(__dirname, 'ph-svc-important.json')) ? JSON.parse(fs.readFileSync(path.join(__dirname, 'ph-svc-important.json'), 'utf8')) : {};
let totalOut = '';
const stats = {};
const out = ['/* Service-page template presets (Email Marketing, Attio CRM Setup, HubSpot CRM Consulting).\n * Generated by bin/ph-svc-css.cjs from the design CSS: only rules the presets can match, scoped under .nx-<design>. */'];
let gtOut = '', awOut = '';
for (const des of ['em', 'at', 'hs', 'gt', 'aw']) {
	const src = fs.readFileSync(DESIGNS[des], 'utf8');
	const css = [...src.matchAll(/<style[^>]*>([\s\S]*?)<\/style>/g)].map((m) => m[1]).join('\n').replace(/\/\*[\s\S]*?\*\//g, '');
	const rules = parse(css);
	const scope = '.nexora-ph.nexora-ph .nx-svc.nx-' + des + '.nx-svc.nx-' + des; // extra classes: outrank the plugin's per-widget selectors
	const kfs = new Map(); rules.filter((r) => r.kf).forEach((r) => kfs.set(r.kf, r.body));
	const kept = []; const needKf = new Set();
	for (const r of rules) {
		if (r.kf) continue;
		const sels = splitList(r.sel).filter((s) => keep(s, used[des]));
		if (!sels.length) continue;
		let body = r.body;
		const mapped = sels.map((s) => {
			if (/^(html|body|:root)\b/.test(s)) { const rest = s.replace(/^(html|body|:root)/, ''); return scope + rest; }
			if (s === '*' || s === '*, *::before, *::after') return scope + ' *';
			return scope + ' ' + s;
		});
		if (sels.some((s) => /^(html|body|:root)$/.test(s))) body = body.replace(/(^|;)\s*background(-color)?\s*:[^;]*/g, '$1');
		body = body.replace(/(animation(?:-name)?\s*:)([^;}]*)/g, (m0, p, v) => p + v.replace(/[\w-]+/g, (w) => { if (kfs.has(w)) { needKf.add(w); return 'nxs-' + w; } return w; }));
		// ids are renamed per element by render_section (id="x-uid" data-ph-anchor="x")
		const finalSel = mapped.join(',').replace(/\[for="?([\w-]+)"?\]/g, '[for^="$1-"]').replace(/#([_a-zA-Z][\w-]*)/g, '[data-ph-anchor="$1"][data-ph-anchor="$1"][data-ph-anchor="$1"][data-ph-anchor="$1"]');
		// Declarations the design itself marks !important go into a second, more specific rule so they keep beating the forced ones.
		let impBody = '';
		{ const ds = splitDecls(body); const nat = ds.filter((x) => /!important\s*$/.test(x)); if (nat.length && nat.length < 99) { impBody = nat.join(';'); body = ds.filter((x) => !/!important\s*$/.test(x)).join(';'); } }
		const impProps = new Set();
		for (const sp of sels) { const last = sp.split(/[\s>+~]+/).filter(Boolean).pop() || ''; for (const m of last.matchAll(/\.(-?[_a-zA-Z][\w-]*)/g)) (IMP[m[1]] || []).forEach((p) => impProps.add(p)); }
		if (impProps.size) body = body.replace(/(^|;)\s*([\w-]+)\s*:\s*([^;]*?)\s*(?=;|$)/g, (m0, p, prop, val) => (impProps.has(prop) && !/!important/.test(val) ? p + prop + ':' + val + '!important' : m0));
		if (body.trim()) kept.push({ sel: finalSel, body: body.trim(), media: r.media });
		if (impBody) kept.push({ sel: finalSel.split(scope).join(scope + ':not(.nxi):not(.nxi):not(.nxi):not(.nxi):not(.nxi)'), body: impBody, media: r.media });
	}
	// Headings start from the page's own font, not from the theme or Elementor kit heading style (kits print ".elementor-kit-N h3").
	// It comes first and :where() adds no specificity, so every heading rule of the design still wins.
	let txt = scope + ' :where(h1,h2,h3,h4,h5,h6){font-family:inherit;font-style:normal;font-weight:700;line-height:inherit;letter-spacing:inherit;text-transform:none;text-decoration:none}\n';
	let curMedia = null;
	for (const k of kept) {
		if (k.media !== curMedia) { if (curMedia) txt += '}\n'; if (k.media) txt += k.media + '{'; curMedia = k.media; }
		txt += k.sel + '{' + k.body + '}\n';
	}
	if (curMedia) txt += '}\n';
	for (const w of needKf) txt += '@keyframes nxs-' + w + '{' + kfs.get(w).trim() + '}\n';
	// The design sets 1fr 1.35fr 1fr inline on every testimonial slide (the plugin's stories markup has no inline style).
	txt += scope + ' .ts-nav{margin-top:0}\n';
	txt += '@media (min-width:1025px){' + scope + ' .ts-slide{grid-template-columns:minmax(0,1fr) minmax(0,1.35fr) minmax(0,1fr)}}\n';
	// Inline-styled white-on-dark buttons: the plugin's shared !important button colour would otherwise beat the inline style.
	txt += scope + ' a.btn.btn-white[style*="color: #FFFFFF"],' + scope + ' a.btn.btn-white[style*="color:#FFFFFF"]{color:#FFFFFF!important}\n';
	// Problem cards: fully opaque once the card is inside the viewport, so the last card on a phone never stays half faded.
	txt += '@supports (animation-timeline: view()){' + scope + ' .aw-pi.reveal{animation-name:nxs-pi-rise;animation-range:entry 0% entry 100%}}\n';
	txt += '@keyframes nxs-pi-rise{from{opacity:.6;transform:translateY(24px)}to{opacity:1;transform:none}}\n';
	// overflow:hidden makes each section the scroll container of view(), so a reveal never follows the page scroll and
	// elements low in a section stay half faded. clip still clips the decorations without being a scroll container.
	txt += scope + ' .sec.sec.sec{overflow:clip}\n';
	// Problem, service, why, list growth and tech stack cards on tablet and phone: no scroll fade at all, the text is always fully visible.
	const noFadeCards = ['.aw-pi', '.hv-card', '.at-sv', '.hs-sc', '.lg-c', '.aw-ly'].map((card) => scope + ' ' + card + '.reveal').join(',');
	txt += '@media (max-width:1024px){' + noFadeCards + '{animation:none;opacity:1;transform:none}}\n';
	// Below 980px a phone shows the design's 980px layout scaled down (no viewport meta). The flow board and the flow chips
	// keep that look: laid out at the design's 900px width with its 980px rules, then zoomed to the wrap's content width.
	// The zoom uses vw minus the wrap padding, not cqw: Chrome sizes the Elementor flex item around a cqw zoom (and any
	// container-type inside it) as if unzoomed, which leaves a tall blank gap under the section.
	if (des === 'em') txt += '@media (max-width:979px){'
		+ scope + ' .em-flow .f3a,' + scope + ' .em-flow .f3-types{width:900px;max-width:none;zoom:tan(atan2(100vw - 80px,900px))}'
		+ scope + ' .em-flow .f3a{padding:40px 40px 96px}'
		+ scope + ' .em-flow .f3a-tilt{transform:perspective(1800px) rotateX(10deg) rotateY(-7deg);animation:nxs-f3aw 9s ease-in-out infinite}'
		+ scope + ' .em-flow .f3a .i3-badge.f3b1{display:flex;top:-18px;left:-10px;bottom:auto}'
		+ scope + ' .em-flow .f3a .i3-badge.f3b2{display:flex}'
		+ scope + ' .em-flow .f3-out{left:auto;right:3%;transform:none;animation:nxs-i3fl 7s ease-in-out infinite -1.5s}'
		+ scope + ' .em-flow .b1-can{zoom:1;height:420px}'
		+ scope + ' .em-flow .b1-meta,' + scope + ' .em-flow .b1-btn{display:inline-block}'
		+ scope + ' .em-flow .f3-k b{font-size:13.5px}}\n'
		+ '@media (max-width:760px){' + scope + ' .em-flow .f3a,' + scope + ' .em-flow .f3-types{zoom:tan(atan2(100vw - 36px,900px))}}\n';
	// Same scaled look for the optimization section: heading, one row of compact tabs and the tilted signal card with
	// its tags, laid out at 760px plus the design's 40px side padding and zoomed to the full-width section.
	if (des === 'em') txt += '@media (max-width:979px){'
		+ scope + ' .em-opt>.wrap{width:840px;max-width:none;padding:0 40px;box-sizing:border-box;zoom:tan(atan2(100vw,840px))}'
		+ scope + ' .em-opt .et-pane.p3{display:none}'
		+ scope + ' .em-opt .et-tl{flex-wrap:nowrap;width:100%;justify-content:space-between}'
		+ scope + ' .em-opt .et-tb{padding:10px 14px;font-size:13px}'
		+ scope + ' .em-opt .o3-card{left:6%;width:80%;transform:perspective(1200px) rotateY(-12deg) rotateX(8deg);animation:nxs-o3f 7s ease-in-out infinite}'
		+ scope + ' .em-opt .o3-sig{grid-template-columns:28px 104px minmax(0,1fr) 58px}'
		+ scope + ' .em-opt .o3-tag{display:block}'
		+ scope + ' .em-opt .o3a .i3-badge.ob1{bottom:6%}'
		+ scope + ' .em-opt .i3-badge b{font-size:14.5px}'
		+ scope + ' .em-opt .i3-tile{width:52px;height:52px}}\n';
	// The design has no viewport meta, so phones show its desktop layout scaled down: the solution tabs stay on one row
	// and the mockup title fits on one line. Keep that look on a real mobile viewport.
	if (des === 'hs') txt += '@media (max-width:760px){' + scope + ' .hsp .at-tabs{gap:6px}' + scope + ' .hsp .at-tab{flex:1 1 0;min-width:0;display:flex;align-items:center;justify-content:center;padding:10px 4px 14px;font-size:clamp(10.5px,3vw,13px);line-height:1.25}' + scope + ' .hsp .at-mbar b{font-size:11.5px}}\n';
	// Hero company table: two columns are hidden on phones, but the design's five-column grid for .nv stayed on, so the stage
	// badges sat on top of the scores. Three real columns there; the bar leaves room for its number, so they never meet.
	if (des === 'at') txt += '@media (max-width:640px){'
		+ scope + ' .at-mbody.nv .at-mth,' + scope + ' .at-mbody.nv .at-mtr{grid-template-columns:minmax(0,1.25fr) minmax(0,.85fr) minmax(0,1fr);gap:10px}'
		+ scope + ' .at-mbody.nv .at-mco{min-width:0}'
		+ scope + ' .at-mbody.nv .at-mco i{flex:none}}\n'
		+ '@media (max-width:640px),(min-width:1024.02px) and (max-width:1180px){' + scope + ' .at-mbody.nv .at-sc2{gap:6px;padding-right:24px}}\n'
		+ '@media (max-width:480px){' + scope + ' .at-mbody.nv .at-mth,' + scope + ' .at-mbody.nv .at-mtr{grid-template-columns:minmax(0,1fr) minmax(0,.72fr) 88px;gap:8px;padding-left:8px;padding-right:6px}'
		+ scope + ' .at-mbody.nv .at-mth{font-size:10.5px;letter-spacing:.03em}'
		+ scope + ' .at-mbody.nv .at-mco{gap:7px;font-size:12px}'
		+ scope + ' .at-mbody.nv .at-stg{padding:4px 7px;font-size:11px;white-space:nowrap}}\n'
		+ '@media (max-width:359px){' + scope + ' .at-mbody.nv .at-mth,' + scope + ' .at-mbody.nv .at-mtr{grid-template-columns:minmax(0,1fr) 44px 84px;gap:6px}'
		+ scope + ' .at-mbody.nv .at-mco{gap:6px;font-size:11.5px}'
		+ scope + ' .at-mbody.nv .at-mco i{width:22px;height:22px;font-size:11px}'
		+ scope + ' .at-mbody.nv .at-sc2{gap:5px;padding-right:22px}}\n';
	// Hand-written phone layout of the Attio architecture section, kept in its own source file.
	if (des === 'at') txt += fs.readFileSync(path.join(__dirname, 'ph-svc-at-extra.css'), 'utf8').replace(/\r\n/g, '\n').replace(/\/\*[\s\S]*?\*\/\n?/g, '').replace(/&/g, scope);
	stats[des] = { rules: kept.length, kf: needKf.size, kb: Math.round(txt.length / 1024), used: used[des].size };
	if (des === 'gt') { gtOut = txt; continue; }
	if (des === 'aw') { awOut = txt; continue; }
	out.push('\n/* ---- ' + des + ' ---- */\n' + txt);
}
fs.writeFileSync(path.join(ROOT, 'assets/css/nexora-ph-svc.css'), out.join('\n'));
// Hand-written additions for the gt/fn presets (phone usability), kept in their own source file.
const gtExtra = fs.readFileSync(path.join(__dirname, 'ph-svc-gt-extra.css'), 'utf8').replace(/\r\n/g, '\n').replace(/\/\*[\s\S]*?\*\/\n?/g, '').replace(/&/g, '.nexora-ph.nexora-ph .nx-svc.nx-gt.nx-svc.nx-gt');
fs.writeFileSync(path.join(ROOT, 'assets/css/nexora-ph-svc-gt.css'), '/* Service-page template presets (Go-To-Market Services, Fintech Lead Generation).\n * Generated by bin/ph-svc-css.cjs: only rules the presets can match, scoped under .nx-gt. */\n' + gtOut + gtExtra);
// AI Workflow Automation page: own scope (.nx-aw) and own file, so no other stylesheet changes because of it.
const awExtra = fs.readFileSync(path.join(__dirname, 'ph-svc-aw-extra.css'), 'utf8').replace(/\r\n/g, '\n').replace(/\/\*[\s\S]*?\*\/\n?/g, '').replace(/&/g, '.nexora-ph.nexora-ph .nx-svc.nx-aw.nx-svc.nx-aw');
fs.writeFileSync(path.join(ROOT, 'assets/css/nexora-ph-svc-aw.css'), '/* Service-page template presets (AI Workflow Automation).\n * Generated by bin/ph-svc-css.cjs: only rules the presets can match, scoped under .nx-aw. */\n' + awOut + awExtra);
const phpMap = Object.keys(IMP).sort().map((k) => "\t'" + k + "' => array( " + [...IMP[k]].sort().map((p) => "'" + p + "'").join(', ') + ' ),').join('\n');
fs.writeFileSync(path.join(ROOT, 'includes/ph-svc-map.php'), "<?php\n/**\n * Generated by bin/ph-svc-css.cjs (source: bin/ph-svc-important.json).\n * Properties the shared plugin CSS forces with !important, per class. The design's inline values for them are made\n * !important too, so the inline value keeps winning as it does in the design.\n */\n\nif ( ! defined( 'ABSPATH' ) ) {\n\texit;\n}\n\nreturn array(\n" + phpMap + "\n);\n");
console.log(JSON.stringify(stats), Math.round(out.join('').length / 1024) + ' KB');
