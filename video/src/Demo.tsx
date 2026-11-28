import React, {useMemo} from 'react';
import {AbsoluteFill, Audio, OffthreadVideo, Sequence, interpolate, spring, staticFile, useCurrentFrame, useVideoConfig} from 'remotion';
import plan from './plan.json';
import {C, ease, sans, serif} from './theme';
import {CARD_SIZE, RAMP, WIN, cameraAt, frameRect, mascotAt, mascotKeys, placeCard, weight, type SceneT} from './camera';
import {Mascot} from './Mascot';
import {VillageBackdrop} from './Village';

const scenes = plan.scenes as unknown as SceneT[];

const Backdrop: React.FC = () => <VillageBackdrop />;

const Progress: React.FC = () => {
  const f = useCurrentFrame();
  return (
    <div style={{position: 'absolute', left: 0, bottom: 0, height: 5, width: `${(f / plan.total) * 100}%`, background: `linear-gradient(90deg, ${C.padi}, ${C.gabah})`}} />
  );
};

const BrowserFrame: React.FC<{children: React.ReactNode}> = ({children}) => (
  <div style={{position: 'absolute', left: 0, top: 0, width: 1920, height: 1080, overflow: 'hidden', background: '#f4f6ef'}}>{children}</div>
);

const Highlight: React.FC<{scene: SceneT; f: number}> = ({scene, f}) => {
  const cam = cameraAt(scene, f);
  if (!cam.mark || cam.w < 0.01) return null;
  const r = cam.mark.rect, pad = 8, kk = cam.k;
  const bw = 4.5 / kk;
  const pulse = 1 + Math.sin(f / 5) * 0.25;
  const draw = ease((f - (cam.mark.in - RAMP)) / (RAMP + 4));
  return (
    <div style={{position: 'absolute', left: r.x - pad, top: r.y - pad, width: r.w + pad * 2, height: r.h + pad * 2, borderRadius: 16 / kk * 1.2,
      boxShadow: `0 0 0 ${bw}px ${C.gabah}, 0 0 ${26 / kk * pulse}px ${6 / kk}px rgba(242,181,68,.7), 0 0 0 5000px rgba(6,22,13,${0.52 * cam.w})`,
      opacity: draw}} />
  );
};

const Overlay: React.FC<{scene: SceneT; f: number}> = ({scene, f}) => {
  const {fps} = useVideoConfig();
  const keys = useMemo(() => mascotKeys(scene), [scene]);
  const m = mascotAt(keys, f);
  const active = scene.marks.find((k) => f >= k.in - 8 && f <= k.out + 10) ?? null;
  const cur = scene.marks.reduce((b, k) => (weight(k, f) > weight(b, f) ? k : b), scene.marks[0]);
  const w = weight(cur, f);
  const fr = frameRect(cur);
  const card = placeCard(fr);
  const size = 340 * m.sc;
  // beam dari tangan ke tepi persegi
  const len = Math.hypot(m.ax, m.ay) || 1;
  const hx = m.x + (m.ax / len) * 120 * m.sc, hy = m.y + (m.ay / len) * 120 * m.sc;
  const tx = Math.min(fr.x + fr.w, Math.max(fr.x, hx)), ty = Math.min(fr.y + fr.h, Math.max(fr.y, hy));
  const inside = hx > fr.x && hx < fr.x + fr.w && hy > fr.y && hy < fr.y + fr.h;
  const pop = active ? spring({frame: f - (active.in - 4), fps, config: {damping: 13, stiffness: 140}}) : 0;
  const cardOpacity = active ? Math.min(1, ease((f - (active.in - 6)) / 8)) * (1 - ease((f - active.out) / 8)) : 0;
  return (
    <>
      {w > 0.05 && !inside && (
        <svg width={1920} height={1080} style={{position: 'absolute', left: 0, top: 0, pointerEvents: 'none', opacity: ease(w * 1.4)}}>
          <defs><filter id="gl"><feGaussianBlur stdDeviation="3" /></filter></defs>
          <line x1={hx} y1={hy} x2={tx} y2={ty} stroke={C.gabah} strokeWidth={7} strokeLinecap="round" strokeDasharray="1 16" strokeDashoffset={-f * 1.6} filter="url(#gl)" />
          <line x1={hx} y1={hy} x2={tx} y2={ty} stroke="#fff" strokeWidth={4.5} strokeLinecap="round" strokeDasharray="1 16" strokeDashoffset={-f * 1.6} />
          <circle cx={tx} cy={ty} r={9 + Math.sin(f / 4) * 3} fill={C.gabah} stroke="#fff" strokeWidth={3} />
        </svg>
      )}
      {active && cardOpacity > 0.01 && (
        <div style={{position: 'absolute', left: card.x, top: card.y, width: CARD_SIZE.w, height: CARD_SIZE.h, opacity: cardOpacity,
          transform: `scale(${0.92 + 0.08 * pop}) translateY(${(1 - pop) * 24}px)`, transformOrigin: '50% 100%'}}>
          <div style={{position: 'absolute', left: 150, top: 14, right: 0, bottom: 14, borderRadius: 30, background: 'rgba(251,252,247,.97)',
            boxShadow: '0 24px 60px rgba(0,0,0,.4), 0 0 0 2px rgba(242,181,68,.9)', padding: '22px 34px 22px 74px', fontFamily: sans, display: 'flex', flexDirection: 'column', justifyContent: 'center'}}>
            <div style={{fontFamily: serif, fontSize: 40, color: C.ink, lineHeight: 1.12, marginTop: 8}}>{active.title}</div>
            <div style={{fontSize: 23, color: C.secondary, lineHeight: 1.32, marginTop: 6, fontWeight: 500}}>{active.desc}</div>
          </div>
        </div>
      )}
      <div style={{position: 'absolute', left: m.x - size / 2, top: m.y - size / 2, width: size, height: size, filter: 'drop-shadow(0 18px 18px rgba(0,0,0,.35))'}}>
        <Mascot frame={f} aimX={m.ax} aimY={m.ay} size={Math.round(size)} point={w > 0.2} wave={w <= 0.2} happy={w} />
      </div>
    </>
  );
};

const SceneView: React.FC<{scene: SceneT}> = ({scene}) => {
  const f = useCurrentFrame();
  const fade = interpolate(f, [0, plan.fade, scene.frames - plan.fade, scene.frames], [0, 1, 1, 0], {extrapolateLeft: 'clamp', extrapolateRight: 'clamp'});
  const cam = cameraAt(scene, f);
  return (
    <AbsoluteFill style={{opacity: fade}}>
      <BrowserFrame>
        <div style={{position: 'absolute', left: 0, top: 0, width: 1280, height: 720, transformOrigin: '0 0', transform: `translate(${cam.tx}px, ${cam.ty}px) scale(${cam.k})`, willChange: 'transform'}}>
          {scene.segs.map((s, i) => (
            <Sequence key={i} from={s.o0} durationInFrames={Math.max(1, s.o1 - s.o0)} layout="none">
              <OffthreadVideo src={staticFile(scene.clip)} startFrom={Math.round(s.c0 * plan.fps)} playbackRate={s.rate} muted style={{position: 'absolute', left: 0, top: 0, width: 1280, height: 720}} />
            </Sequence>
          ))}
          <Highlight scene={scene} f={f} />
        </div>
      </BrowserFrame>
      <Overlay scene={scene} f={f} />
    </AbsoluteFill>
  );
};

const Chip: React.FC<{children: React.ReactNode; delay: number; accent?: boolean}> = ({children, delay, accent}) => {
  const f = useCurrentFrame(); const {fps} = useVideoConfig();
  const p = spring({frame: f - delay, fps, config: {damping: 14}});
  return <span style={{display: 'inline-block', opacity: p, transform: `translateY(${(1 - p) * 20}px)`, fontFamily: sans, fontWeight: 600, fontSize: 28, color: accent ? '#4A2E00' : '#E8F5EC', background: accent ? C.gabah : 'rgba(255,255,255,.12)', border: accent ? 'none' : '1.5px solid rgba(255,255,255,.28)', padding: '10px 22px', borderRadius: 99, marginRight: 14, marginBottom: 14}}>{children}</span>;
};

const Intro: React.FC = () => {
  const f = useCurrentFrame(); const {fps} = useVideoConfig();
  const t = spring({frame: f - 6, fps, config: {damping: 16}});
  const m = spring({frame: f - 14, fps, config: {damping: 11, stiffness: 90}});
  const fadeOut = interpolate(f, [plan.intro - 10, plan.intro], [1, 0], {extrapolateLeft: 'clamp'});
  return (
    <AbsoluteFill style={{opacity: fadeOut}}>
      <div style={{position: 'absolute', left: 140, top: 250, fontFamily: sans}}>
        <div style={{opacity: t, transform: `translateY(${(1 - t) * 50}px)`, fontFamily: serif, fontSize: 150, color: '#fff', lineHeight: 1.0, marginTop: 0}}>Desa<br />Marga Mulya</div>
        <div style={{opacity: ease((f - 40) / 20), fontSize: 38, color: '#CFE8D8', marginTop: 26, fontWeight: 500}}>Situs desa &amp; CMS dalam satu paket.</div>
        <div style={{marginTop: 36}}>
          <Chip delay={62}>9 halaman publik</Chip><Chip delay={70}>12 menu CMS</Chip><Chip delay={78} accent>PHP · MySQL · tanpa framework</Chip>
        </div>
      </div>
      <div style={{position: 'absolute', left: 1180, top: 190, width: 700, height: 700, transform: `scale(${0.3 + 0.7 * m}) translateY(${Math.sin(f / 14) * 6}px)`, opacity: m, filter: 'drop-shadow(0 30px 30px rgba(0,0,0,.4))'}}>
        <Mascot frame={f} aimX={-0.5} aimY={0.2} size={700} point={false} wave happy={1} />
      </div>
    </AbsoluteFill>
  );
};

const Chapter: React.FC = () => {
  const f = useCurrentFrame(); const {fps} = useVideoConfig();
  const t = spring({frame: f - 4, fps, config: {damping: 15}});
  const o = interpolate(f, [0, 8, plan.chapterFrames - 8, plan.chapterFrames], [0, 1, 1, 0]);
  return (
    <AbsoluteFill style={{opacity: o}}>
      <div style={{position: 'absolute', left: 160, top: 360, fontFamily: sans, transform: `translateY(${(1 - t) * 30}px)`}}>
        <div style={{fontFamily: serif, fontSize: 120, color: '#fff', marginTop: 8}}>CMS Admin</div>
        <div style={{fontSize: 38, color: '#CFE8D8', marginTop: 12, fontWeight: 500}}>Kelola seluruh isi situs — tanpa menyentuh kode.</div>
      </div>
      <div style={{position: 'absolute', left: 1260, top: 250, filter: 'drop-shadow(0 30px 30px rgba(0,0,0,.4))', transform: `scale(${0.6 + 0.4 * t})`}}>
        <Mascot frame={f} aimX={-1} aimY={0} size={560} point={false} wave happy={1} />
      </div>
    </AbsoluteFill>
  );
};

const Outro: React.FC = () => {
  const f = useCurrentFrame(); const {fps} = useVideoConfig();
  const t = spring({frame: f - 4, fps, config: {damping: 15}});
  const o = interpolate(f, [0, 10, plan.outro - 24, plan.outro], [0, 1, 1, 0]);
  const pages = ['Beranda', 'Profil', 'Data Desa', 'Layanan', 'Kabar', 'Potensi & UMKM', 'Galeri', 'Kontak'];
  const cms = ['Kabar', 'Galeri', 'Menu Sorotan', 'Agenda', 'Layanan', 'UMKM', 'Potensi', 'Aparatur', 'Statistik', 'Halaman', 'Pesan', 'Pengaturan'];
  return (
    <AbsoluteFill style={{opacity: o}}>
      <div style={{position: 'absolute', left: 140, top: 150, width: 1150, fontFamily: sans}}>
        <div style={{fontFamily: serif, fontSize: 96, color: '#fff', lineHeight: 1.05, marginTop: 10, opacity: t, transform: `translateY(${(1 - t) * 30}px)`}}>Satu CMS,<br />seluruh isi situs.</div>
        <div style={{marginTop: 44}}>{pages.map((p, i) => <Chip key={p} delay={20 + i * 3}>{p}</Chip>)}</div>
        <div style={{marginTop: 10}}>{cms.map((p, i) => <Chip key={p} delay={44 + i * 3} accent>{p}</Chip>)}</div>
      </div>
      <div style={{position: 'absolute', left: 1330, top: 260, filter: 'drop-shadow(0 30px 30px rgba(0,0,0,.4))', transform: `scale(${0.5 + 0.5 * t})`}}>
        <Mascot frame={f} aimX={-1} aimY={0.1} size={520} point={false} wave happy={1} />
      </div>
      <div style={{position: 'absolute', left: 0, right: 0, bottom: 34, textAlign: 'center', fontFamily: sans, fontSize: 19, color: 'rgba(255,255,255,.6)'}}>
        Musik: “Carefree” — Kevin MacLeod (incompetech.com) · Lisensi CC BY 4.0
      </div>
    </AbsoluteFill>
  );
};

export const Demo: React.FC = () => {
  const {durationInFrames} = useVideoConfig();
  return (
    <AbsoluteFill style={{background: C.forestDeep}}>
      <Backdrop />
      <Audio src={staticFile('audio/carefree.mp3')} volume={(f) => interpolate(f, [0, 36, durationInFrames - 90, durationInFrames], [0, 0.85, 0.85, 0], {extrapolateLeft: 'clamp', extrapolateRight: 'clamp'})} />
      <Sequence from={0} durationInFrames={plan.intro}><Intro /></Sequence>
      {scenes.map((s) => (
        <Sequence key={s.id} from={s.start} durationInFrames={s.frames}><SceneView scene={s} /></Sequence>
      ))}
      {plan.chapterAt !== null && <Sequence from={plan.chapterAt} durationInFrames={plan.chapterFrames}><Chapter /></Sequence>}
      <Sequence from={plan.outroAt} durationInFrames={plan.outro}><Outro /></Sequence>
      <Progress />
    </AbsoluteFill>
  );
};
