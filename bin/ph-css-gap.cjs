#!/usr/bin/env node
/* Dev tool: classes used by a tpl preset (or any html file) that the design styles but the plugin CSS lacks.
 * node bin/ph-css-gap.cjs <design.dc.html> <tpl.html> [<tpl.html> ...] */
const fs=require('fs'),path=require('path');
const ROOT=path.resolve(__dirname,'..');
let [,,design,...files]=process.argv;let scope='',emit='';{const i=files.indexOf('--scope');if(i>=0){scope=files[i+1];files.splice(i,2)}const j=files.indexOf('--emit');if(j>=0){emit=files[j+1];files.splice(j,2)}}
const src=fs.readFileSync(design,'utf8');
const css=[...src.matchAll(/<style[^>]*>([\s\S]*?)<\/style>/g)].map(m=>m[1]).join('\n');
function rules(c,media=''){const out=[];let i=0;while(i<c.length){const o=c.indexOf('{',i);if(o<0)break;const sel=c.slice(i,o).trim();let d=1,j=o+1;while(j<c.length&&d>0){if(c[j]==='{')d++;else if(c[j]==='}')d--;j++}const body=c.slice(o+1,j-1);if(sel.startsWith('@media')||sel.startsWith('@supports'))out.push(...rules(body,sel));else if(!sel.startsWith('@'))out.push({sel,body,media});else out.push({sel,body,media,at:1});i=j}return out}
const R=rules(css.replace(/\/\*[\s\S]*?\*\//g,''));
const plug=fs.readdirSync(path.join(ROOT,'assets/css')).map(f=>fs.readFileSync(path.join(ROOT,'assets/css',f),'utf8')).join('\n');
const has=c=>new RegExp('\\.'+c.replace(/[-]/g,'\\-')+'(?![\\w-])').test(plug);
const used=new Set();for(const f of files){let h=fs.readFileSync(f,'utf8');const jf=f.replace(/\.html$/,'.json');if(fs.existsSync(jf)){const j=JSON.parse(fs.readFileSync(jf,'utf8'));const walk=o=>{if(typeof o==='string'){if(/^[\w\-. ]+$/.test(o))o.split(/\s+/).forEach(c=>used.add(c))}else if(o&&typeof o==='object')Object.values(o).forEach(walk)};for(const sec of j.sections||[])if(sec.repeater)for(const r of sec.repeater.rows)walk(r)}for(const m of h.matchAll(/class="([^"]*)"/g))m[1].split(/\s+/).forEach(c=>c&&!/[{}]/.test(c)&&used.add(c))}
let n=0;const emitRules=[];
for(const c of [...used].sort()){if(has(c))continue;const rs=R.filter(r=>!r.at&&new RegExp('\\.'+c.replace(/[-]/g,'\\-')+'(?![\\w-])').test(r.sel));if(!rs.length)continue;n++;for(const r of rs)emitRules.push(r);console.log('MISSING .'+c+' ('+rs.length+' rules)');for(const r of rs.slice(0,6))console.log('   '+(r.media?r.media+' ':'')+r.sel.slice(0,110)+' {'+r.body.replace(/\s+/g,' ').slice(0,200)+'}')}
if(process.env.HSP){for(const r of R){if(!r.at&&/\.hsp\b/.test(r.sel)&&[...used].some(c=>c&&new RegExp('\\.'+c.replace(/[-]/g,'\\-')+'(?![\\w-])').test(r.sel))&&!emitRules.includes(r))emitRules.push(r)}}
if(emit&&emitRules.length){const seen=new Set();const out=[];for(const r of emitRules){const k=r.media+'|'+r.sel+'|'+r.body;if(seen.has(k))continue;seen.add(k);const sel=r.sel.split(',').map(x=>scope+' '+x.trim()).join(',');const rule=sel+'{'+r.body.trim()+'}';out.push(r.media?r.media+'{'+rule+'}':rule)}fs.writeFileSync(emit,'/* Generated from the design CSS: classes the tpl presets use that the widget stylesheet lacked. */\n'+out.join('\n')+'\n');console.log('wrote '+emit+' ('+out.length+' rules)')}
console.log(n?n+' class(es) styled by the design but missing in plugin CSS':'CSS OK: every styled class exists in plugin CSS');
