import { createRequire } from 'node:module';
const { chromium } = createRequire(import.meta.url)(process.env.PW_PATH || 'playwright');
import fs from 'node:fs';
const tw = { pub: fs.readFileSync('tw.pub.css','utf8'), adm: fs.readFileSync('tw.adm.css','utf8') };
const chartjs = fs.readFileSync('../node_modules/chart.js/dist/chart.umd.js','utf8');
const lenis = fs.readFileSync('../node_modules/lenis/dist/lenis.min.js','utf8');
export async function ctxOpen(dsf=2){
  const browser = await chromium.launch();
  const ctx = await browser.newContext({ viewport:{width:1280,height:720}, deviceScaleFactor:dsf, locale:'id-ID' });
  return {browser, ctx};
}
