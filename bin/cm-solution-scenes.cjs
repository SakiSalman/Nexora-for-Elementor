// Run from the plugin root: node bin/cm-solution-scenes.cjs (needs dist/Content Marketing/goldens/cm-solution.html from bin/ob-css-diff.mjs cm)
// Generates widgets/ph-cm-solution/{scenes.php, defaults.php} from the CM4 SOLUTION golden.
// Every visible text node inside the four sticky-panel scenes becomes a control (sN_i), and the bar widths
// of scene 1 become number controls; the scene markup itself stays byte-identical.
const fs = require('fs')
// shared icon library (widgets/ph-ob-lib/lib.php): inner markup => key
const lib = {}
for (const m of fs.readFileSync('widgets/ph-ob-lib/lib.php', 'utf8').matchAll(/'([a-z]+)'\s*=> '(<(?:path|circle|rect|ellipse)[^']*)'/g)) lib[m[2].trim()] = m[1]
const g = fs.readFileSync('dist/Content Marketing/goldens/cm-solution.html', 'utf8')
const a = g.indexOf('<div class="cs-stage">') + '<div class="cs-stage">'.length
const b = g.indexOf('</div></div></div><div class="cs-steps">')
const stage = g.slice(a, b)
const scenes = stage.split(/(?=<div class="cz-sc cz\d" data-k="\d">)/).filter(Boolean)
const names = ['Relevance', 'Authority', 'Pipeline', 'Visibility']
const dec = (s) => s.replace(/&amp;/g, '&').replace(/&lt;/g, '<').replace(/&gt;/g, '>').replace(/&quot;/g, '"').replace(/&#0?39;/g, "'")
const php = (v) => "'" + String(v).replace(/\\/g, '\\\\').replace(/'/g, "\\'") + "'"
const fields = []
const out = scenes.map((html, si) => {
  let i = 0
  // protect svgs
  const svgs = []
  html = html.replace(/<svg[\s\S]*?<\/svg>/g, (m) => { svgs.push(m); return '\u0000' + (svgs.length - 1) + '\u0000' })
  html = html.replace(/(width: )(\d+)(%; animation-delay)/g, (m, p1, w, p3) => {
    const id = 's' + (si + 1) + '_bar' + (++i)
    fields.push({ id, scene: si, label: names[si] + ' · bar ' + i + ' (%)', def: w, type: 'number' })
    return p1 + "<?php echo $n( '" + id + "' ); ?>" + p3
  })
  let k = 0
  // text after a tag, or right after an inline svg (icon + label)
  html = html.replace(/(>|\u0000\d+\u0000)([^<>\u0000]*[^\s<>\u0000][^<>\u0000]*)(?=<)/g, (m, pre, text) => {
    const id = 's' + (si + 1) + '_' + (++k)
    fields.push({ id, scene: si, label: names[si] + ' · ' + (dec(text).length > 34 ? dec(text).slice(0, 34) + '…' : dec(text)), def: dec(text), type: text.length > 60 ? 'textarea' : 'text' })
    return pre + "<?php echo $s( '" + id + "' ); ?>"
  })
  let ic = 0
  html = html.replace(/\u0000(\d+)\u0000/g, (m, n) => {
    const svg = svgs[+n]
    const f = svg.match(/^<svg width="(\d+)" height="\d+" viewBox="0 0 24 24" fill="none" stroke="([^"]+)" stroke-width="([^"]+)" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">([\s\S]*)<\/svg>$/)
    const key = f && lib[f[4].trim()]
    if (!key || key === 'check') return svg
    const id = 's' + (si + 1) + '_icon' + (++ic)
    fields.push({ id, scene: si, label: names[si] + ' · icon ' + ic, def: key, type: 'icon' })
    return "<?php echo $ic( '" + id + "', " + f[1] + ", '" + f[2] + "', '" + f[3] + "' ); ?>"
  })
  return html
})
const scenesPhp = `<?php
/**
 * CM Solution sticky-panel scenes (generated from the CM4 SOLUTION golden by the build script).
 * Each scene matches one step by position; every text node is a control (sN_i).
 *
 * @var callable $s Text helper.
 * @var callable $n Number helper.
 * @var callable $ic Icon helper (field id, size, stroke, stroke width).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
${out.map((h) => "\tstatic function () use ( $s, $n, $ic ) {\n\t\t?>" + h + '<?php\n\t},').join('\n')}
);
`
fs.writeFileSync('widgets/ph-cm-solution/scenes.php', scenesPhp)
fs.writeFileSync('widgets/ph-cm-solution/scene-fields.php', `<?php
/**
 * Scene text fields for CM Solution (generated with scenes.php): id => [ scene index, label, default, type ].
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
${fields.map((f) => '\t' + php(f.id) + ' => array( ' + f.scene + ', ' + php(f.label) + ', ' + php(f.def) + ', ' + php(f.type) + ' ),').join('\n')}
);
`)
console.log(scenes.length + ' scenes, ' + fields.length + ' fields')
