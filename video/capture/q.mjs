import { ctxOpen } from './lib.mjs';
const {browser,ctx}=await ctxOpen(1); const p=await ctx.newPage();
await p.goto('http://127.0.0.1:8123/informasi',{waitUntil:'networkidle'});
console.log(await p.evaluate(()=>[...document.querySelectorAll('section.dt-bagian')].map(s=>s.id+'|'+(s.querySelector('h2')||{}).innerText).join('\n')));
console.log(await p.evaluate(()=>{const e=document.querySelector('.dt-cincin');return e.parentElement.className+'|'+e.parentElement.getBoundingClientRect().height}));
await p.goto('http://127.0.0.1:8123/potensi',{waitUntil:'networkidle'});
console.log(await p.evaluate(()=>{const i=document.querySelector('input[placeholder^="Ketik nama"]');let e=i,o=[];for(let k=0;k<4;k++){o.push(e.tagName+'.'+e.className.slice(0,40)+'|'+Math.round(e.getBoundingClientRect().height));e=e.parentElement}return o.join('\n')}));
await browser.close();
