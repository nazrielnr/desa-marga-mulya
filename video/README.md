# Video demo Desa Marga Mulya (Remotion)

Alur: `capture/` merekam situs lokal (Playwright + CDP screencast) → `public/clips/*.mp4|json`;
`plan.mjs` menyusun linimasa (`src/plan.json`); Remotion + three.js (maskot "Si Padi") merender `out/demo.mp4`.

```bash
npm i
# situs berjalan di 127.0.0.1:8123 (lihat README utama), lalu:
cd capture && PW_PATH=<path playwright> node run.mjs && node reenc.mjs && cd ..
node plan.mjs && npx remotion render src/index.ts Demo out/demo.mp4 --gl=angle
```

Musik: "Carefree" — Kevin MacLeod (incompetech.com), CC BY 4.0.
