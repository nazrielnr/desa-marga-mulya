import { ctxOpen } from './lib.mjs'; import { recordScene } from './rec.mjs';
const {browser,ctx}=await ctxOpen(2);
await recordScene(ctx,{id:'test',url:'/',steps:[
 {sel:'.mm-hero__judul',hold:1.5,title:'Hero',desc:'x'},
 {y:1500,scroll:2500,hold:1},
 {sel:'.mm-kisah',scroll:2500,hold:1.5,title:'Kisah',desc:'y'}]});
await browser.close();
