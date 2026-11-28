// Merekam satu adegan: scroll halus + jeda pada elemen, hasilnya mp4 + json (waktu & posisi elemen).
import { ctxOpen } from './lib.mjs';
import fs from 'node:fs'; import { execFileSync } from 'node:child_process';
const BASE='http://127.0.0.1:8123', W=1280, H=720, FPS=30;
const OUT='../public/clips';
fs.mkdirSync(OUT,{recursive:true});

export async function login(page){
  await page.goto(BASE+'/admin/masuk');
  await page.fill('input[name=email]','admin@margamulya.desa.id');
  await page.fill('input[type=password]','margamulya2026');
  await Promise.all([page.waitForNavigation(),page.click('button[type=submit]')]);
}
const sleep=ms=>new Promise(r=>setTimeout(r,ms));

export async function recordScene(ctx, scene){
  const page = await ctx.newPage();
  page.on('dialog',d=>d.dismiss());
  await page.goto(BASE+scene.url,{waitUntil:'networkidle'});
  if (scene.pre) await scene.pre(page);
  await sleep(scene.settle ?? 1200);
  const cdp = await ctx.newCDPSession(page);
  const frames=[]; const dir=`/tmp/frames-${scene.id}`; fs.rmSync(dir,{recursive:true,force:true}); fs.mkdirSync(dir,{recursive:true});
  let n=0;
  cdp.on('Page.screencastFrame', async ev=>{
    const f=`${dir}/${String(n++).padStart(6,'0')}.jpg`;
    fs.writeFileSync(f, Buffer.from(ev.data,'base64'));
    frames.push({f,t:ev.metadata.timestamp});
    cdp.send('Page.screencastFrameAck',{sessionId:ev.sessionId}).catch(()=>{});
  });
  await cdp.send('Page.startScreencast',{format:'jpeg',quality:88,maxWidth:W*2,maxHeight:H*2,everyNthFrame:1});
  await sleep(500);
  const t0=Date.now()/1000;
  const marks=[];
  const L=(sel,pick)=>{const l=page.locator(sel); return pick==='last'?l.last():l.first()};
  for (const st of scene.steps){
    try{
    if (st.click) { await L(st.click).click({timeout:4000}); await page.waitForLoadState('load').catch(()=>{}); await sleep(st.after??600); }
    if (st.type) { await L(st.type[0]).click(); await page.keyboard.type(st.type[1], {delay:st.delay??40}); }
    if (st.key) { await page.keyboard.press(st.key); await sleep(400); }
    if (st.eval) { await page.evaluate(st.eval); await sleep(300); }
    if (st.sel || st.y!==undefined){
      const h = st.sel ? await L(st.sel,st.pick).elementHandle({timeout:4000}).catch(()=>null) : null;
      if (st.sel && !h) console.log('  ! tidak ketemu', scene.id, st.sel);
      await page.evaluate(({h,y,align,dur,off})=>new Promise(res=>{
        let target=y??0;
        if(h){const r=h.getBoundingClientRect();
          target = align==='top' ? scrollY+r.top-(innerHeight*0.18) : scrollY+r.top+r.height/2-innerHeight/2+(off||0); }
        target=Math.max(0,Math.min(target,document.documentElement.scrollHeight-innerHeight));
        const s=scrollY, d=target-s, t0=performance.now(), D=Math.max(1,dur);
        const e=t=>t<.5?4*t*t*t:1-Math.pow(-2*t+2,3)/2;
        (function f(now){const k=Math.min(1,(now-t0)/D);scrollTo(0,s+d*e(k));k<1?requestAnimationFrame(f):res()})(t0);
      }),{h,y:st.y,align:st.align||'center',dur:st.scroll??1300,off:st.off});
    }
    await sleep(st.settle??450);
    const tStart=Date.now()/1000-t0;
    let rect=null;
    const rs = st.rect||st.sel;
    if (rs && (st.title)) { const bb=await L(rs,st.rpick||st.pick).boundingBox({timeout:3000}).catch(()=>null); if(bb) rect={x:bb.x,y:bb.y,w:bb.width,h:bb.height}; else console.log('  ! rect kosong',scene.id,rs); }
    if (st.title && rect) marks.push({title:st.title,desc:st.desc,rect,t:tStart,hold:st.hold??2.2,side:st.side,zoom:st.zoom});
    await sleep((st.hold??0)*1000);
    }catch(e){ console.log('  ! langkah gagal',scene.id,JSON.stringify(st).slice(0,80),e.message.split('\n')[0]); }
  }
  await sleep(300);
  const tEnd=Date.now()/1000-t0;
  await cdp.send('Page.stopScreencast');
  await page.close();
  // rakit frame ke CFR 30fps
  const list=frames.map(x=>x);
  const base=list[0].t;
  let txt='';
  for(let i=0;i<list.length;i++){
    const dur=(i<list.length-1? list[i+1].t-list[i].t : Math.max(0.1,(t0+tEnd+0.25)-list[i].t));
    txt+=`file '${list[i].f}'\nduration ${Math.max(0.001,dur).toFixed(4)}\n`;
  }
  txt+=`file '${list[list.length-1].f}'\n`;
  fs.writeFileSync(`${dir}/list.txt`,txt);
  // offset: waktu video 0 = frame pertama; t0 mulai setelah 500ms
  const off=t0-base;
  for(const m of marks) m.t=m.t+off;
  execFileSync('ffmpeg',['-y','-v','error','-f','concat','-safe','0','-i',`${dir}/list.txt`,'-vf',`fps=${FPS},scale=${W*2}:${H*2}:flags=lanczos,format=yuv420p`,'-c:v','libx264','-crf','17','-preset','medium','-movflags','+faststart',`${OUT}/${scene.id}.mp4`]);
  const dur=Math.max(list[list.length-1].t-base,t0+tEnd-base)+0.25;
  fs.writeFileSync(`${OUT}/${scene.id}.json`,JSON.stringify({id:scene.id,duration:dur,fps:FPS,w:W,h:H,marks},null,1));
  console.log(scene.id,'frames',frames.length,'dur',dur.toFixed(1),'fps~',(frames.length/dur).toFixed(1),'marks',marks.length);
}
