import { ctxOpen } from './lib.mjs';
const {browser,ctx}=await ctxOpen(1);
const p=await ctx.newPage();
const dump=async(u)=>{await p.goto('http://127.0.0.1:8123'+u,{waitUntil:'networkidle'});
 console.log('##',u, await p.evaluate(()=>document.documentElement.scrollHeight));
 const r=await p.evaluate(()=>[...document.querySelectorAll('main h1,main h2,main section[class],main form,main table,.mm-hero,header,nav,aside,main>div>section')].slice(0,40).map(e=>{const b=e.getBoundingClientRect();return `${e.tagName.toLowerCase()}.${(e.className+'').split(' ')[0]}|${Math.round(b.top+scrollY)}|${Math.round(b.height)}|${(e.innerText||'').slice(0,40).replace(/\n/g,' ')}`}));
 console.log(r.join('\n'))};
for (const u of ['/','/profil','/informasi','/layanan','/kabar','/potensi','/galeri','/kontak']) await dump(u);
await p.goto('http://127.0.0.1:8123/kabar');
console.log(await p.evaluate(()=>[...document.querySelectorAll('a[href^="/kabar/"]')].slice(0,2).map(a=>a.getAttribute('href'))));
// login
await p.goto('http://127.0.0.1:8123/admin/masuk');
await p.fill('input[name=email]','admin@margamulya.desa.id');await p.fill('input[name=sandi],input[type=password]','margamulya2026');
await Promise.all([p.waitForNavigation(),p.click('button[type=submit]')]);
console.log(p.url());
console.log(await p.evaluate(()=>[...document.querySelectorAll('aside a, nav a')].map(a=>a.getAttribute('href')+':'+a.innerText.trim().slice(0,20)).join(' ; ')));
await browser.close();
