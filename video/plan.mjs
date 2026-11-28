// Menyusun linimasa: klip rekaman -> segmen (dipercepat saat perjalanan scroll, normal saat jeda/penjelasan).
import fs from 'node:fs';
const FPS=30, TARGET=Number(process.argv[2]||178), INTRO=170, CHAP=70, OUTRO=170, FADE=7;
const order=['home','profil','informasi','layanan','kabar','kabar-detail','potensi','galeri','kontak',
 'cms-masuk','cms-berita','cms-edit','cms-galeri','cms-kartu','cms-agenda','cms-umkm','cms-potensi','cms-aparatur','cms-statistik','cms-layanan','cms-halaman','cms-pesan','cms-pengaturan'];
const paths={home:'/',profil:'/profil',informasi:'/informasi',layanan:'/layanan',kabar:'/kabar','kabar-detail':'/kabar/puskesmas-keliling-45-warga',potensi:'/potensi',galeri:'/galeri',kontak:'/kontak'};
const clips=order.filter(id=>fs.existsSync(`public/clips/${id}.json`)).map(id=>JSON.parse(fs.readFileSync(`public/clips/${id}.json`)));
const sceneBudgetTotal=TARGET*FPS-INTRO-CHAP-OUTRO;
function build(H,v){
  return clips.map(c=>{
    const m=c.marks, segs=[]; let o=0;
    const lead=Math.min(0.45, m[0].t);
    let cur=Math.max(0,m[0].t-lead);
    const marks=[];
    m.forEach((k,i)=>{
      // travel: cur -> k.t
      const travelClip=Math.max(0,k.t-cur);
      let tf=Math.round(travelClip*FPS/v); if(i>0) tf=Math.max(tf,36); else tf=Math.round(lead*FPS);
      if(tf>0 && travelClip>0.02){ segs.push({c0:cur,c1:k.t,o0:o,o1:o+tf,rate:travelClip*FPS/tf}); o+=tf; }
      else if(travelClip>0.02){ /* none */ }
      const shown=Math.min(k.hold,H); const hf=Math.round(shown*FPS);
      segs.push({c0:k.t,c1:k.t+shown,o0:o,o1:o+hf,rate:1});
      const R=k.rect, x0=Math.max(0,R.x), y0=Math.max(0,R.y), x1=Math.min(1280,R.x+R.w), y1=Math.min(720,R.y+R.h);
      marks.push({title:k.title,desc:k.desc,rect:{x:x0,y:y0,w:x1-x0,h:y1-y0},zoom:k.zoom,in:o,out:o+hf});
      o+=hf; cur=k.t+shown;
    });
    // ekor
    const tail=Math.min(c.duration-cur, 0.5);
    if(tail>0.05){ const tf=Math.round(tail*FPS); segs.push({c0:cur,c1:cur+tail,o0:o,o1:o+tf,rate:1}); o+=tf; }
    return {id:c.id,label:c.label,group:c.group,path:paths[c.id]||null,clip:`clips/${c.id}.mp4`,frames:o,segs,marks,w:c.w,h:c.h};
  });
}
let H=2.2, v=1.6, best;
for(let it=0;it<60;it++){
  const sc=build(H,v); const tot=sc.reduce((a,s)=>a+s.frames,0);
  if(tot<=sceneBudgetTotal){best=sc;break;}
  v=Math.min(v+0.08,3.0); if(v>=3.0){H=Math.max(1.5,H-0.1);}
  best=sc;
}
let start=INTRO; const out=[]; let chapterAt=null;
for(const s of best){
  if(s.group==='cms' && chapterAt===null){ chapterAt=start; start+=CHAP; }
  out.push({...s,start}); start+=s.frames;
}
const total=start+OUTRO;
fs.writeFileSync('src/plan.json',JSON.stringify({fps:FPS,total,intro:INTRO,chapterAt,chapterFrames:CHAP,outroAt:start,outro:OUTRO,fade:FADE,scenes:out},null,1));
console.log('H',H,'v',v.toFixed(2),'total',total,(total/FPS).toFixed(1)+'s','scenes',out.length);
