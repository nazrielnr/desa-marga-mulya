import { ctxOpen } from './lib.mjs';
const {browser,ctx}=await ctxOpen(1);
const p=await ctx.newPage();
p.on('pageerror',e=>console.log('ERR',e.message));
for (const [n,u] of [['home','/'],['profil','/profil'],['info','/informasi'],['layanan','/layanan'],['kabar','/kabar'],['potensi','/potensi'],['galeri','/galeri'],['kontak','/kontak']]){
  await p.goto('http://127.0.0.1:8123'+u,{waitUntil:'networkidle'});
  const h=await p.evaluate(async()=>{let H=document.documentElement.scrollHeight;for(let y=0;y<H;y+=500){window.scrollTo(0,y);await new Promise(r=>setTimeout(r,120));H=document.documentElement.scrollHeight}window.scrollTo(0,0);return H});
  console.log(n,h);
  await p.screenshot({path:`/tmp/ex-${n}.png`,fullPage:true});
}
await browser.close();
