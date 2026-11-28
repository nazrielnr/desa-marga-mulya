import { ctxOpen } from './lib.mjs'; import { login } from './rec.mjs';
const {browser,ctx}=await ctxOpen(1);
const p=await ctx.newPage(); await login(p);
for(const [n,u] of [['dash','/admin'],['edit','/admin/berita/1/ubah'],['stat','/admin/statistik'],['set','/admin/pengaturan'],['pesan','/admin/pesan'],['masuk','/admin/masuk']]){
 if(n==='masuk'){await p.goto('http://127.0.0.1:8123/admin/keluar');}
 await p.goto('http://127.0.0.1:8123'+u,{waitUntil:'networkidle'});await p.waitForTimeout(500);
 await p.screenshot({path:`/tmp/adm-${n}.png`,fullPage:n!=='dash'&&n!=='masuk'});}
await browser.close();
