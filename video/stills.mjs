import fs from 'node:fs'; import {execSync} from 'node:child_process';
const plan=JSON.parse(fs.readFileSync('src/plan.json'));
const want=process.argv.slice(2); // id:markIndex
for(const w of want){const [id,mi]=w.split(':'); const s=plan.scenes.find(x=>x.id===id); const m=s.marks[+mi||0];
  const f=s.start+m.in+Math.round((m.out-m.in)*0.7);
  execSync(`npx remotion still src/index.ts Demo out/st-${id}-${mi||0}.png --frame=${f} --gl=angle`,{stdio:'ignore'}); console.log('ok',id,mi,f);}
