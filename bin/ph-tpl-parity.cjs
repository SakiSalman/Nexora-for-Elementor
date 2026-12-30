#!/usr/bin/env node
/* Dev tool: render a tpl preset with its defaults and compare with the design section it came from.
 * node bin/ph-tpl-parity.cjs <design.dc.html> "<find regex>" <widget-dir> <key>  [settings.json] */
const fs=require('fs'),path=require('path'),cp=require('child_process');
const [,,design,find,dir,key,settings]=process.argv;
const ROOT=path.resolve(__dirname,'..');
const PHP=process.env.PHP||'C:/Users/USER/AppData/Roaming/Local/lightning-services/php-8.2.30+1/bin/win64/php.exe';
const src=fs.readFileSync(design,'utf8');
const re=/<(section|footer|header)\b[^>]*>/g;let m,ix=[];while((m=re.exec(src)))ix.push(m.index);
const text=h=>h.replace(/<script[\s\S]*?<\/script>|<style[\s\S]*?<\/style>/g,'').replace(/<[^>]+>/g,' ').replace(/&amp;/g,'&').replace(/\s+/g,' ').trim();
let sec=null;ix.forEach((i,k)=>{if(!sec&&new RegExp(find,'i').test(text(src.slice(i,k+1<ix.length?ix[k+1]:i+80000)).slice(0,400)))sec=src.slice(i,k+1<ix.length?ix[k+1]:i+80000)});
if(!sec){console.log('design section not found');process.exit(2)}
const cut=sec.search(/<!--\s*\d+[^>]*-->\s*$/);if(cut>0)sec=sec.slice(0,cut);
const php=`<?php define('ABSPATH','/');define('NEXORA_ELE_PATH',${JSON.stringify(ROOT+'/')});define('NEXORA_ELE_URL','http://site.test/p/');
function esc_html($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}function esc_attr($s){return esc_html($s);}function esc_url($s){return (string)$s;}
require NEXORA_ELE_PATH.'includes/ph-tpl.php';$s=${settings?`json_decode(file_get_contents(${JSON.stringify(settings)}),true)`:'[]'};echo nexora_ph_tpl_html(${JSON.stringify(dir)},${JSON.stringify(key)},$s);`;
const f=process.env.TEMP+'/tplpar.php';fs.writeFileSync(f,php);
const out=cp.execFileSync(PHP,['-d','extension_dir='+path.dirname(PHP)+'/ext','-d','extension=mbstring',f],{encoding:'utf8',maxBuffer:1e8});
const dec=s=>s.replace(/&nbsp;/g,'\u00a0').replace(/&lt;/g,'<').replace(/&gt;/g,'>').replace(/&quot;/g,'"').replace(/&#0?39;|&#x27;/g,"'").replace(/&amp;/g,'&');
const norm=h=>dec(h.replace(/<!--[\s\S]*?-->/g,'').replace(/^\s*<div class="[^"]*">(?=\s*<(section|footer))/,'').replace(/<\/div>\s*$/,m=>m)).replace(/(?:\.\/)?assets\/[^"')\s]+/g,'assets/X').replace(/\s*(style|class)="([^"]*)"/g,(m,k,v)=>' '+k+'="'+v.replace(/\s+/g,' ').replace(/\s*([:;,])\s*/g,'$1').trim()+'"').replace(/\s+/g,' ').replace(/<([a-zA-Z][\w-]*)((?: [\w:@.-]+(?:="[^"]*")?)+)>/g,(m,t,a)=>'<'+t+' '+(a.match(/[\w:@.-]+(?:="[^"]*")?/g)||[]).sort().join(' ')+'>').replace(/> </g,'><').replace(/ \/>/g,'>').replace(/\s+>/g,'>').replace(/<(\w+)([^>]*?) ?\/>/g,'<$1$2>').trim();
const wrap=JSON.parse(fs.readFileSync(path.join(ROOT,'widgets',dir,'tpl',key+'.json'),'utf8')).wrap;
// the design scope wrapper (nx-svc) and schema.wrap are not part of the design section
const inner=(h,open)=>{h=h.trim();return h.startsWith(open)?h.slice(h.indexOf('>')+1).replace(/<\/div>\s*$/,''):h;};
let body=inner(out,'<div class="nx-svc');if(wrap)body=inner(body,'<div class="'+wrap+'">');
let a=norm(body.replace(/ !important/g,'')),b=norm(sec);
if(a===b){console.log('TPL PARITY OK '+dir+'/'+key+' ('+a.length+' chars)');process.exit(0)}
let i=0;while(a[i]===b[i])i++;console.log('DIFF '+dir+'/'+key+' @'+i+' (out '+a.length+' / design '+b.length+')\nOUT  '+a.slice(Math.max(0,i-140),i+160)+'\nDSGN '+b.slice(Math.max(0,i-140),i+160));process.exit(1);
