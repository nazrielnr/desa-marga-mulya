import { ctxOpen } from './lib.mjs'; import { recordScene, login } from './rec.mjs'; import { scenes } from './storyboard.mjs';
import fs from 'node:fs';
const only = process.argv.slice(2);
const todo = scenes.filter(s=>!only.length||only.includes(s.id));
const {browser,ctx}=await ctxOpen(2);
const lp=await ctx.newPage(); await login(lp); await lp.close();
const {ctx:ctx2}= { ctx: await browser.newContext({ viewport:{width:1280,height:720}, deviceScaleFactor:2, locale:'id-ID' }) };
for(const s of todo){
  try { await recordScene(s.fresh?ctx2:ctx, s);
    const j=`../public/clips/${s.id}.json`; const d=JSON.parse(fs.readFileSync(j)); d.label=s.label; d.group=s.group; fs.writeFileSync(j,JSON.stringify(d,null,1));
  } catch(e){ console.log('GAGAL',s.id,e.message.split('\n')[0]); }
}
await browser.close();
