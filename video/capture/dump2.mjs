import { ctxOpen } from './lib.mjs'; import { login } from './rec.mjs';
const {browser,ctx}=await ctxOpen(1);
const p=await ctx.newPage();
const adm=process.argv[2]==='adm';
if(adm) await login(p);
const urls=process.argv.slice(3);
for(const u of urls){
 await p.goto('http://127.0.0.1:8123'+u,{waitUntil:'networkidle'});
 await p.evaluate(async()=>{for(let y=0;y<document.documentElement.scrollHeight;y+=400){scrollTo(0,y);await new Promise(r=>setTimeout(r,60))}scrollTo(0,0)});
 const r=await p.evaluate(()=>{const seen=new Set();const out=[];
  for(const e of document.querySelectorAll('body *')){const c=(e.className&&e.className.split?e.className.split(' ')[0]:'');
   if(!c||seen.has(c)||/^(mm-nav|mm-menu|[a-z]+-(\d|\[))/.test(c)||/^(flex|grid|text-|bg-|p-|m-|w-|h-|rounded|border|font|items|justify|gap|space|relative|absolute|fixed|hidden|block|inline|overflow|px|py|mt|mb|max|min|sm|md|lg|container|truncate|shadow|transition|cursor|object|aspect|z-|top-|left-|right-|col|row|order|self|opacity|underline|uppercase|leading|tracking|whitespace|sr-only|mx|my|pt|pb|pl|pr)/.test(c)) continue;
   const b=e.getBoundingClientRect(); if(b.width<140||b.height<40||b.height>900) continue; seen.add(c);
   out.push(`${Math.round(b.top+scrollY)}|${Math.round(b.left)}|${Math.round(b.width)}x${Math.round(b.height)}|${e.tagName.toLowerCase()}.${c}|${(e.innerText||'').slice(0,35).replace(/\n/g,' ')}`)}
  return out.sort((a,b)=>parseInt(a)-parseInt(b)).slice(0,60)});
 console.log('##',u,'\n'+r.join('\n'));
}
await browser.close();
