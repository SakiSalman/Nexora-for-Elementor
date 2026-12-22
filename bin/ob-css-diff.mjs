/* Outbound Marketing (OB) delta CSS.
   Classifies every design CSS rule used by the five OB sections and writes one scoped delta file per target.
   Same buckets as bin/ce-css-diff.mjs: identical-to-PH rules are skipped, reset-level rules stay in nexora-ph-shared,
   everything else is copied in design source order with the target scope prefixed.
   Template-style targets (problem, brand) are scoped under their host widget plus the .ob-tpl wrapper,
   so the host widget's default style never sees them.
   Run: node bin/ob-css-diff.mjs   (also writes each widgets/ph-ob-{slug}/markup.html golden slice) */

import fs from 'fs'
import path from 'path'
import {
  ROOT, parseCss, walkRules, collectKeyframes, splitSelector, classesOf, convertIds, anchorsOf,
  normalizeSelector, normalizeBody, normalizeRule, markupClasses, markupIds
} from './ce-lib.mjs'

const PROSPECTS = path.join(ROOT, 'assets', 'images', 'prospects')
const W = (slug) => path.join(ROOT, 'widgets', slug, 'markup.html')

/* Design exports. Run: node bin/ob-css-diff.mjs [ob|abm]
   newVs: copy only rules that mention at least one class missing from that golden markup (template styles and
   new visual types reuse the host widget CSS and only add what is new).
   For abm the golden slices go to dist/ABM Services/goldens/ (parity reference only). */
const CONFIGS = {
  ob: { dir: 'Outbound Marketing', file: 'OutboundMarketing.dc.html', page: [1389, 1888], prefix: 'ob-', targets: null },
  abm: {
    dir: 'ABM Services', file: 'ABMServices.dc.html', page: [1559, 1975], prefix: 'abm-',
    targets: [
      { slug: 'abm-hero', start: 1614, end: 1640, scope: '.nexora-ph-ob-hero .abm-tpl', newVs: W('ph-ob-hero') },
      { slug: 'abm-solution', start: 1664, end: 1684, scope: '.nexora-ph-ob-solution .abm-tpl', newVs: W('ph-ob-solution') },
      { slug: 'abm-expertise', start: 1707, end: 1730, scope: '.nexora-ph-impact .ob-tpl', newVs: W('ph-ob-brand') },
      { slug: 'abm-process', start: 1731, end: 1844, scope: '.nexora-ph-ce-process', newVs: W('ph-ce-process') },
      { slug: 'abm-tech', start: 1845, end: 1852, scope: '.nexora-ph-abm-tech' },
      { slug: 'abm-models', start: 1853, end: 1870, scope: '.nexora-ph-abm-models' },
      { slug: 'abm-why', start: 1871, end: 1881, scope: '.nexora-ph-ce-why', newVs: W('ph-ce-why') },
      { slug: 'abm-approach', start: 1882, end: 1900, scope: '.nexora-ph-approach .abm-tpl', newVs: W('ph-approach') },
      { slug: 'abm-partners', start: 1938, end: 1950, scope: '.nexora-ph-partners .abm-tpl', newVs: W('ph-partners') },
      { slug: 'abm-faq', start: 1951, end: 1963, scope: '.nexora-ph-faq .abm-tpl', newVs: W('ph-faq') },
      { slug: 'abm-cta', start: 1964, end: 1974, scope: '.nexora-ph-cta .abm-tpl', newVs: W('ph-cta') }
    ]
  }
}
CONFIGS.cm = {
  dir: 'Content Marketing', file: 'ContentMarketing.dc.html', page: [2205, 2565], prefix: 'cm-',
  targets: [
    { slug: 'cm-hero', start: 2260, end: 2294, scope: '.nexora-ph-ob-hero .cm-tpl', newVs: W('ph-ob-hero') },
    { slug: 'cm-problem', start: 2295, end: 2304, scope: '.nexora-ph-ce-problem .cm-tpl', newVs: W('ph-ce-problem') },
    { slug: 'cm-solution', start: 2305, end: 2308, scope: '.nexora-ph-cm-solution' },
    { slug: 'cm-gtm', start: 2330, end: 2340, scope: '.nexora-ph-cm-gtm' },
    { slug: 'cm-results', start: 2454, end: 2462, scope: '.nexora-ph-cm-results' },
    { slug: 'cm-brand', start: 2463, end: 2481, scope: '.nexora-ph-cm-brand' },
    { slug: 'cm-tech', start: 2482, end: 2488, scope: '.nexora-ph-abm-tech .cm-tpl', newVs: path.join(ROOT, 'dist', 'ABM Services', 'goldens', 'abm-tech.html'),
      /* dark section: nexora-ph-shared forces .tag / .lead colors with !important through these variables */
      extra: '.nexora-ph-abm-tech .cm-tpl .cm-tech{--ph-lead:#C9D3DC;--ph-link:#FFC2A6}' },
    { slug: 'cm-compare', start: 2489, end: 2495, scope: '.nexora-ph-cm-compare' }
  ]
}
const CFG = CONFIGS[process.argv[2] || 'ob']
const TEMPLATE = path.join(ROOT, 'dist', CFG.dir, CFG.file)
const ASSETS = path.join(ROOT, 'dist', CFG.dir, 'assets')

/* 1-based inclusive line ranges in OutboundMarketing.dc.html */
const OB_TARGETS = [
  { slug: 'ob-hero', start: 1444, end: 1484, scope: '.nexora-ph-ob-hero' },
  { slug: 'ob-problem', start: 1487, end: 1507, scope: '.nexora-ph-ce-problem .ob-tpl' },
  { slug: 'ob-solution', start: 1510, end: 1533, scope: '.nexora-ph-ob-solution' },
  { slug: 'ob-brand', start: 1556, end: 1579, scope: '.nexora-ph-impact .ob-tpl' },
  { slug: 'ob-metrics', start: 1722, end: 1739, scope: '.nexora-ph-ob-metrics' }
]
const TARGETS = CFG.targets || OB_TARGETS

/* runtime classes the design script toggles (not visible in static markup) */
const DYNAMIC = { 'ob-brand': ['on', 'auto'], 'ob-problem': ['on', 'in'], 'ob-hero': ['ph-off'], 'abm-expertise': ['on', 'auto'], 'abm-hero': ['ph-off'], 'abm-tech': ['ph-off'], 'abm-models': ['ph-off'], 'abm-solution': ['ph-off'], 'cm-solution': ['on', 'ph-off'], 'cm-hero': ['ph-off'], 'cm-gtm': ['ph-off'], 'cm-results': ['ph-off'], 'cm-brand': ['ph-off'], 'cm-tech': ['ph-off'], 'cm-compare': ['ph-off'], 'cm-problem': ['ph-off'] }

const text = fs.readFileSync(TEMPLATE, 'utf8')
const lines = text.split(/\r?\n/)
const slice = (t) => lines.slice(t.start - 1, t.end).join('\n')

const styleBlocks = () => {
  const head = text.slice(0, text.indexOf('</helmet>'))
  const out = []
  const re = /<style>([\s\S]*?)<\/style>/g
  let m
  while ((m = re.exec(head))) out.push(m[1])
  return out.join('\n')
}

/* Only nexora-ph-shared.css is guaranteed to load next to an OB widget; rules that exist only in
   another PH widget file (e.g. the logo chip in nexora-ph-hero.css) must be copied. */
const phCss = () => fs.readFileSync(path.join(ROOT, "assets", "css", "nexora-ph-shared.css"), "utf8")

const collectRules = (nodes) => {
  const list = []
  for (const node of nodes) {
    if (node.type === 'rule') list.push(node)
    else if (node.nodes) list.push(...collectRules(node.nodes))
  }
  return list
}

const templateNodes = parseCss(styleBlocks())
const phNodes = parseCss(phCss())
const phRules = new Set()
const phSelectors = new Set()
walkRules(phNodes, (rule) => {
  phRules.add(normalizeRule(rule.selector, rule.body))
  for (const part of splitSelector(normalizeSelector(rule.selector))) phSelectors.add(part)
})
const phKeyframes = collectKeyframes(phNodes)
const templateKeyframes = collectKeyframes(templateNodes)

const markWrappers = (nodes, wrapper) => {
  for (const node of nodes) {
    if (node.type === 'rule') node._wrapper = wrapper
    else if (node.nodes) markWrappers(node.nodes, node)
  }
}
markWrappers(templateNodes, null)
const ruleList = collectRules(templateNodes)

/* golden slices use the plugin image names (assets/<friendly>), like the CE goldens */
import crypto from "crypto"
const md5 = (f) => crypto.createHash("md5").update(fs.readFileSync(f)).digest("hex")
const NEW_IMAGES = { "432229f628ee904101d5afec1f018126.png": "tool-icon-ob-01.png", "354e79acb37bc24f1404bd19958f425a.png": "tool-icon-ob-02.png", "352006bfb9931a64b50574017bee0a31.png": "tool-icon-ob-03.png" }
const byContent = {}
for (const f of fs.readdirSync(PROSPECTS)) byContent[md5(path.join(PROSPECTS, f))] = f
const friendly = (file) => NEW_IMAGES[file] || (fs.existsSync(path.join(ASSETS, file)) ? byContent[md5(path.join(ASSETS, file))] : null)
const rewrite = (html) => html.replace(/\.\/assets\/([0-9a-f]{32}\.[a-z0-9]+)/g, (whole, file) => { const n = friendly(file); if (!n) console.log("UNMAPPED " + file); return n ? "assets/" + n : whole })

const targets = TARGETS.map((t) => {
  const html = rewrite(slice(t))
  const base = t.newVs && fs.existsSync(t.newVs) ? new Set(markupClasses(fs.readFileSync(t.newVs, 'utf8'))) : null
  return { ...t, html, base, used: new Set([...markupClasses(html), ...(DYNAMIC[t.slug] || [])]), anchors: new Set(markupIds(html)), emit: [] }
})

const pageMarkup = lines.slice(CFG.page[0], CFG.page[1]).join('\n')
const pageClasses = new Set(markupClasses(pageMarkup))
const universe = new Set()
for (const t of targets) for (const c of t.used) universe.add(c)
const foreign = new Set([...pageClasses].filter((c) => !universe.has(c)))

const cssOnly = new Set()
{
  const seen = new Set()
  const re = /\.([A-Za-z0-9_-]+)/g
  let m
  const all = styleBlocks() + phCss()
  while ((m = re.exec(all))) seen.add(m[1])
  for (const c of seen) if (!pageClasses.has(c) && !universe.has(c)) cssOnly.add(c)
}

/* stricter than CE: every class in the selector part must appear in this section (or its runtime classes) */
const isUsed = (t, part) => {
  const anchors = anchorsOf(part)
  for (const a of anchors) if (!t.anchors.has(a)) return false
  const classes = classesOf(part)
  if (!classes.length && !anchors.length) return false
  for (const c of classes) if (!t.used.has(c)) return false
  if (t.base && !classes.some((c) => !t.base.has(c))) return false
  return true
}

const referenced = (body) => {
  const names = []
  for (const m of body.matchAll(/animation(?:-name)?\s*:\s*([^;]+)/gi)) {
    for (const token of m[1].split(',')) {
      for (const word of token.trim().split(/\s+/)) if (templateKeyframes[word] && !names.includes(word)) names.push(word)
    }
  }
  return names
}

const renames = {}
const counts = { ph: 0, global: 0, copied: 0, unused: 0 }

for (const rule of ruleList) {
  const converted = convertIds(rule.selector)
  const parts = splitSelector(converted)
  if (parts.every((p) => !classesOf(p).length && !anchorsOf(p).length)) { counts.global++; continue }
  if (phRules.has(normalizeRule(converted, rule.body))) { counts.ph++; continue }
  let taken = false
  for (const t of targets) {
    const mine = parts.filter((p) => isUsed(t, p))
    if (!mine.length) continue
    taken = true
    let body = rule.body
    for (const name of referenced(body)) {
      const ph = phKeyframes[name]
      if (ph && normalizeBody(ph.body) === normalizeBody(templateKeyframes[name].body)) continue
      if (!renames[name]) renames[name] = CFG.prefix + name
    }
    for (const [a, b] of Object.entries(renames)) body = body.replace(new RegExp('(^|[;\\s,(:])' + a + '(?=\\s|[;.(,]|$)', 'g'), '$1' + b)
    t.emit.push({ node: rule, text: mine.map((p) => t.scope + ' ' + p).join(',\n') + '{' + body + '}' })
  }
  if (taken) counts.copied++
  else counts.unused++
}

const rebuild = (emit) => {
  const out = []
  let i = 0
  while (i < emit.length) {
    const e = emit[i]
    if (!e.node._wrapper) { out.push(e.text); i++; continue }
    const inner = []
    let j = i
    while (j < emit.length && emit[j].node._wrapper === e.node._wrapper) { inner.push(emit[j].text); j++ }
    out.push(e.node._wrapper.query + '{' + inner.join('') + '}')
    i = j
  }
  return out.join('\n')
}

for (const t of targets) {
  const need = new Set()
  for (const e of t.emit) for (const n of referenced(e.node.body)) need.add(n)
  const kf = []
  for (const n of need) {
    const ph = phKeyframes[n]
    if (ph && !renames[n]) continue
    kf.push('@keyframes ' + (renames[n] || n) + '{' + templateKeyframes[n].body + '}')
  }
  const header = '/* ' + t.slug + ' delta CSS. Generated by bin/ob-css-diff.mjs from dist/' + CFG.dir + '/' + CFG.file + (t.base ? ' (only rules for classes the host widget does not have)' : '') + '.\n' +
    '   Every selector is scoped with ' + t.scope + ' so nothing leaks to other widgets. */'
  const css = header + '\n' + rebuild(t.emit) + (kf.length ? '\n' + kf.join('\n') + '\n' : '\n') + (t.extra ? t.extra + '\n' : '')
  fs.writeFileSync(path.join(ROOT, 'assets', 'css', 'nexora-ph-' + t.slug + '.css'), css, 'utf8')
  const dir = CFG.targets ? path.join(ROOT, 'dist', CFG.dir, 'goldens') : path.join(ROOT, 'widgets', 'ph-' + t.slug)
  fs.mkdirSync(dir, { recursive: true })
  fs.writeFileSync(CFG.targets ? path.join(dir, t.slug + '.html') : path.join(dir, 'markup.html'), t.html + '\n', 'utf8')
  console.log(t.slug.padEnd(12) + String(t.emit.length).padStart(4) + ' rules  ' + kf.length + ' keyframes  ' + Buffer.byteLength(css) + ' bytes')
}

console.log('rules: copied ' + counts.copied + ', identical-to-PH ' + counts.ph + ', global ' + counts.global + ', unused ' + counts.unused)
console.log('keyframe renames: ' + (Object.entries(renames).map(([a, b]) => a + '->' + b).join(', ') || 'none'))
