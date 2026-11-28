import fs from 'node:fs'; import {execFileSync} from 'node:child_process';
for(const f of fs.readdirSync('../public/clips').filter(x=>x.endsWith('.json'))){
  const id=f.replace('.json',''); const dir=`/tmp/frames-${id}`;
  if(!fs.existsSync(dir+'/list.txt')) {console.log('skip',id);continue;}
  execFileSync('ffmpeg',['-y','-v','error','-f','concat','-safe','0','-i',`${dir}/list.txt`,'-vf','fps=30,scale=2560:1440:flags=lanczos,format=yuv420p','-c:v','libx264','-crf','18','-preset','fast','-g','30','-movflags','+faststart',`../public/clips/${id}.mp4`]);
  console.log('ok',id);
}
