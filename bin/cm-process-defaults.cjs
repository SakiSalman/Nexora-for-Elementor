// Generates widgets/ph-ce-process/defaults-cm.php and dist/Content Marketing/goldens/cm-process.html from the CM7 PROCESS design section.
const fs = require('fs')
const F = 'dist/Content Marketing/ContentMarketing.dc.html'
const lines = fs.readFileSync(F, 'utf8').split(/\r?\n/)
const s = lines.findIndex((l) => l.startsWith('<!-- CM7 '))
const e = lines.findIndex((l) => l.startsWith('<!-- CM8 '))
const sec = lines.slice(s + 1, e).join('\n').trim()
fs.writeFileSync('dist/Content Marketing/goldens/cm-process.html', sec + '\n')

const dec = (x) => x.replace(/&amp;/g, '&').replace(/&lt;/g, '<').replace(/&gt;/g, '>').replace(/&quot;/g, '"').replace(/&#0?39;/g, "'")
const php = (v) => String(v).includes('\n')
  ? '"' + String(v).replace(/\\/g, '\\\\').replace(/"/g, '\\"').replace(/\$/g, '\\$').replace(/\n/g, '\\n') + '"'
  : "'" + String(v).replace(/\\/g, '\\\\').replace(/'/g, "\\'") + "'"
const inner = (svg) => svg.replace(/^<svg[^>]*>/, '').replace(/<\/svg>$/, '').trim()
const ce = {}
for (const m of fs.readFileSync('widgets/ph-ce-lib/icons.php', 'utf8').matchAll(/'([0-9a-f]{10})' => '(<svg.*?<\/svg>)'/g)) ce[m[2].replace(/\\'/g, "'")] = m[1]
const ob = {}
for (const m of fs.readFileSync('widgets/ph-ob-lib/lib.php', 'utf8').matchAll(/'([a-z]+)'\s*=> '(<(?:path|circle|rect|ellipse)[^']*)'/g)) ob[m[2].trim()] = m[1]
const icon = (svg) => {
  if (ce[svg]) return ce[svg]
  const k = ob[inner(svg)]
  if (!k) throw new Error('unknown icon ' + svg.slice(0, 200))
  return 'ob:' + k
}
const one = (re, t, l) => { const m = t.match(re); if (!m) throw new Error('no ' + l); return m }

const head = one(/<span class="tag">(.*?)<\/span><h2 class="h2">(.*?) <br class="h2br"><span class="grad-text">(.*?)<\/span><\/h2><p class="lead">(.*?)<\/p>/, sec, 'head')
const arts = sec.split('<article ').slice(1)
const steps = arts.map((a, i) => {
  const r = { _id: 'cmstep' + (i + 1) }
  r.process_card_bg = one(/--bg: (#[0-9A-Fa-f]+)/, a, 'bg')[1]
  r.process_step_label = dec(one(/<em>\d+<\/em>(.*?)<\/span>/, a, 'label')[1])
  r.process_step_title_tag = 'h3'
  r.process_step_title = dec(one(/<h3>(.*?)<\/h3>/, a, 'title')[1])
  r.process_step_desc = dec(one(/<\/h3>\n<p>(.*?)<\/p>/, a, 'desc')[1])
  const meta = one(/<div class="stk-meta"><div><span>(.*?)<\/span><b>(.*?)<\/b><\/div><div><span>(.*?)<\/span><b>(.*?)<\/b>/, a, 'meta')
  r.process_step_meta1_label = dec(meta[1]); r.process_step_tools = dec(meta[2])
  r.process_step_meta2_label = dec(meta[3]); r.process_step_timeline = dec(meta[4])
  const out = one(/<div class="stk-out"><span class="icon"[^>]*>(<svg.*?<\/svg>)<\/span><div><small>(.*?)<\/small><b>(.*?)<\/b>/, a, 'out')
  r.process_step_outcome_label = dec(out[2]); r.process_step_outcome = dec(out[3]); r.process_step_icon = icon(out[1])
  if (a.includes('class="ce-v1"')) {
    r.process_visual = 'v1'
    const c = [...a.matchAll(/<div class="ce-v1-col[^"]*"><span class="ce-vl">(.*?)<\/span><b>(.*?)<\/b><small>(.*?)<\/small>/g)]
    Object.assign(r, { process_v1_market_label: dec(c[0][1]), process_v1_market_value: dec(c[0][2]), process_v1_market_unit: dec(c[0][3]), process_v1_chips: [...a.matchAll(/class="fw-chip"[^>]*>(.*?)<\/span>/g)].map((m) => dec(m[1])).join('\n'), process_v1_list_label: dec(c[1][1]), process_v1_list_value: dec(c[1][2]), process_v1_list_unit: dec(c[1][3]) })
  } else if (a.includes('class="ce-v2"')) {
    r.process_visual = 'v2'
    r.process_v2_auth = [...a.matchAll(/<span class="fw-sync">(.*?)<\/span>/g)].map((m) => dec(m[1])).join('\n')
    r.process_v2_rows = [...a.matchAll(/<div class="ce-v2-row[^"]*"><span>(.*?)<\/span>.*?<em>(.*?)<\/em>/g)].map((m) => dec(m[1]) + ' | ' + dec(m[2])).join('\n')
  } else if (a.includes('class="ce-v3"')) {
    r.process_visual = 'v3'
    const sj = one(/<span class="ce-vl"[^>]*>(.*?)<\/span><span>(.*?) <b>(.*?)<\/b><\/span><\/div><p>(.*?)<\/p><p[^>]*>(.*?)<\/p>/, a, 'v3')
    const mark = (x) => dec(x.replace(/<mark>(.*?)<\/mark>/g, '[[$1]]'))
    Object.assign(r, { process_v3_counter: dec(sj[1]), process_v3_subject_label: dec(sj[2]), process_v3_subject: dec(sj[3]), process_v3_body: mark(sj[4]), process_v3_body2: mark(sj[5]) })
    r.process_v3_steps = [...one(/<div class="ce-v3-seq">(.*?)<\/div>/, a, 'seq')[1].matchAll(/<span( class="on")?>(.*?)<small>(.*?)<\/small><\/span>/g)].map((m) => dec(m[2]) + ' | ' + dec(m[3]) + (m[1] ? ' | on' : '')).join('\n')
  } else if (a.includes('class="fw-board"')) {
    r.process_visual = 'v4'
    r.process_v4_columns = [...a.matchAll(/<div class="fw-col"><span class="fw-colh"><span[^>]*><\/span>(.*?)<\/span>(.*?)<\/div>(?=<div class="fw-col">|\n)/g)].map((m) => [dec(m[1]), ...[...m[2].matchAll(/<div class="fw-mini"[^>]*>(.*?)<\/div>/g)].map((x) => dec(x[1]))].join(' | ')).join('\n')
    const mv = one(/<div class="fw-mover"><span[^>]*><\/span>(.*?)<span class="fw-tag">(.*?)<\/span>/, a, 'mover')
    r.process_v4_mover_text = dec(mv[1]); r.process_v4_mover_tag = dec(mv[2])
  } else {
    r.process_visual = 'v5'
    r.process_v5_bars = [...a.matchAll(/height: (\d+)%/g)].map((m) => m[1]).join('\n')
    r.process_v5_labels = [...a.matchAll(/<small>(.*?)<\/small>/g)].slice(1).map((m) => dec(m[1])).filter((x, k, arr) => true).join('\n')
    const sd = one(/<div class="ce-v5-side"><span class="ce-vl">(.*?)<\/span><b class="grad-text">(.*?)<\/b>(.*?)<\/div>/, a, 'v5side')
    r.process_v5_label = dec(sd[1]); r.process_v5_value = dec(sd[2])
    r.process_v5_chips = [...sd[3].matchAll(/<span class="fw-sync">(.*?)<\/span>/g)].map((m) => dec(m[1])).join('\n')
  }
  const cards = [...a.matchAll(/<div class="fw-card"><span class="fw-ic">(<svg.*?<\/svg>)<\/span><h4>(.*?)<\/h4><p>(.*?)<\/p><\/div>/g)]
  for (let f = 1; f <= 3; f++) {
    const c = cards[f - 1]
    r['process_f' + f + '_icon'] = c ? icon(c[1]) : 'dc5a359c62'
    r['process_f' + f + '_title_tag'] = 'h4'
    r['process_f' + f + '_title'] = c ? dec(c[2]) : ''
    r['process_f' + f + '_desc'] = c ? dec(c[3]) : ''
  }
  return r
})
// v5 labels: the stat label small tags come first in the stk-left (What you get) — recompute from the chart only
steps.forEach((r, i) => {
  if (r.process_visual === 'v5') r.process_v5_labels = [...one(/<div class="ce-v5-x">(.*?)<\/div>/, arts[i], 'x')[1].matchAll(/<small>(.*?)<\/small>/g)].map((m) => dec(m[1])).join('\n')
})
const vis = {}
for (const r of steps) {
  if (vis[r.process_visual]) continue
  vis[r.process_visual] = Object.fromEntries(Object.entries(r).filter(([k]) => k.startsWith('process_' + r.process_visual + '_')))
}
const arr = (o, ind) => 'array(\n' + Object.entries(o).map(([k, v]) => ind + '\t' + php(k) + ' => ' + php(v) + ',').join('\n') + '\n' + ind + ')'
const out = `<?php
/**
 * Content Marketing preset for CE Process (Template style "Content Marketing"): the CM7 PROCESS design copy.
 * Generated from dist/Content Marketing/ContentMarketing.dc.html by bin/cm-process-defaults.cjs.
 * Same shape as nexora_ph_ce_process_defaults(); visuals missing here fall back to the Cold Email ones.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'nexora_ph_ce_process_defaults_cm' ) ) {
	/**
	 * The Content Marketing design defaults.
	 *
	 * @return array<string, mixed>
	 */
	function nexora_ph_ce_process_defaults_cm(): array {
		if ( ! function_exists( 'nexora_ph_ce_process_defaults' ) ) {
			require_once __DIR__ . '/defaults.php';
		}
		$ce = nexora_ph_ce_process_defaults();

		return array(
			'heading_tag'     => 'h2',
			'eyebrow'         => ${php(dec(head[1]))},
			'heading'         => ${php(dec(head[2]))},
			'highlight'       => ${php(dec(head[3]))},
			'highlight_break' => 'yes',
			'description'     => ${php(dec(head[4]))},
			'steps'           => array(
${steps.map((r) => '\t\t\t\t' + arr(r, '\t\t\t\t') + ',').join('\n')}
			),
			'visual_defaults' => array_merge(
				$ce['visual_defaults'],
				array(
${Object.entries(vis).map(([k, v]) => '\t\t\t\t\t' + php(k) + ' => ' + arr(v, '\t\t\t\t\t') + ',').join('\n')}
				)
			),
		);
	}
}
`
fs.writeFileSync('widgets/ph-ce-process/defaults-cm.php', out)
console.log(steps.length + ' steps:', steps.map((r) => r.process_visual + '/' + r.process_step_icon + '/' + r.process_f1_icon + ',' + r.process_f2_icon).join('  '))
