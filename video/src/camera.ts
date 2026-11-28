import {ease} from './theme';

export type Rect = {x: number; y: number; w: number; h: number};
export type Mark = {title: string; desc: string; rect: Rect; zoom?: number; in: number; out: number};
export type Seg = {c0: number; c1: number; o0: number; o1: number; rate: number};
export type SceneT = {
  id: string; label: string; group: string; path: string | null; clip: string; frames: number; start: number;
  segs: Seg[]; marks: Mark[];
};

// Jendela peramban di dalam bingkai 1920x1080
export const WIN = {x: 0, y: 0, w: 1920, bar: 0, cw: 1920, ch: 1080, k: 1.5};
export const RAMP = 18;

export function markZoom(m: Mark): number {
  if (m.zoom) return Math.max(1.04, m.zoom);
  const fit = Math.min((1280 * 0.7) / m.rect.w, (720 * 0.46) / m.rect.h);
  return Math.min(1.65, Math.max(1.1, fit));
}

export function weight(m: Mark, f: number): number {
  const a = ease((f - (m.in - RAMP)) / RAMP);
  const b = 1 - ease((f - m.out) / RAMP);
  return a * b;
}

function offsets(s: number, fx: number, fy: number) {
  const k = WIN.k * s;
  const tx = Math.min(0, Math.max(WIN.cw - k * 1280, WIN.cw / 2 - k * fx));
  const ty = Math.min(0, Math.max(WIN.ch - k * 720, WIN.ch * 0.40 - k * fy));
  return {tx, ty, k};
}

export function cameraAt(scene: SceneT, f: number) {
  let best: Mark | null = null, bw = 0;
  for (const m of scene.marks) { const w = weight(m, f); if (w > bw) { bw = w; best = m; } }
  if (!best) return {s: 1, tx: 0, ty: 0, k: WIN.k, w: 0, mark: null as Mark | null};
  const z = 1 + (markZoom(best) - 1) * bw;
  const o = offsets(z, best.rect.x + best.rect.w / 2, best.rect.y + best.rect.h / 2);
  return {s: z, ...o, w: bw, mark: best};
}

// posisi persegi sorotan dalam koordinat bingkai penuh, saat kamera penuh pada penanda
export function frameRect(m: Mark): Rect {
  const z = markZoom(m);
  const o = offsets(z, m.rect.x + m.rect.w / 2, m.rect.y + m.rect.h / 2);
  return {
    x: WIN.x + o.tx + o.k * m.rect.x, y: WIN.y + WIN.bar + o.ty + o.k * m.rect.y,
    w: o.k * m.rect.w, h: o.k * m.rect.h,
  };
}

const CARD = {w: 790, h: 190};
export const CARD_SIZE = CARD;
const corners = [
  {id: 'BR', x: 1920 - 80 - CARD.w, y: 1080 - 70 - CARD.h},
  {id: 'BL', x: 80, y: 1080 - 70 - CARD.h},
  {id: 'TR', x: 1920 - 80 - CARD.w, y: 50},
  {id: 'TL', x: 80, y: 50},
];

export function placeCard(r: Rect) {
  const pad = 24;
  const rx0 = Math.max(r.x, 0) - pad, ry0 = Math.max(r.y, 0) - pad, rx1 = Math.min(r.x + r.w, 1920) + pad, ry1 = Math.min(r.y + r.h, 1080) + pad;
  let best = corners[0], bs = Infinity;
  for (const c of corners) {
    const ox = Math.max(0, Math.min(c.x + CARD.w, rx1) - Math.max(c.x, rx0));
    const oy = Math.max(0, Math.min(c.y + CARD.h, ry1) - Math.max(c.y, ry0));
    const cx = c.x + CARD.w / 2, cy = c.y + CARD.h / 2;
    const dist = Math.hypot(cx - (r.x + r.w / 2), cy - (r.y + r.h / 2));
    const sc = ox * oy - dist * 0.01 + (c.id[0] === 'T' ? 400 : 0);
    if (sc < bs) { bs = sc; best = c; }
  }
  return best;
}

// Lintasan maskot: posisi (pusat) dan titik bidik per frame
export type Key = {f: number; x: number; y: number; ax: number; ay: number; sc: number};
export const IDLE = {x: 1830, y: 960};
export function mascotKeys(scene: SceneT): Key[] {
  const keys: Key[] = [{f: 0, x: IDLE.x, y: IDLE.y, ax: -1, ay: 0.3, sc: 0.62}];
  scene.marks.forEach((m, i) => {
    const r = frameRect(m);
    const c = placeCard(r);
    const mx = c.x + 95, my = c.y + CARD.h / 2;
    const ax = r.x + r.w / 2 - mx, ay = r.y + r.h / 2 - my;
    keys.push({f: m.in - 6, x: mx, y: my, ax, ay, sc: 1});
    keys.push({f: m.out, x: mx, y: my, ax, ay, sc: 1});
    const next = scene.marks[i + 1];
    if (!next || next.in - m.out > 70) {
      keys.push({f: m.out + 22, x: IDLE.x, y: IDLE.y, ax: -1, ay: 0.3, sc: 0.62});
      if (next) keys.push({f: next.in - 26, x: IDLE.x, y: IDLE.y, ax: -1, ay: 0.3, sc: 0.62});
    }
  });
  return keys;
}
export function mascotAt(keys: Key[], f: number): Key {
  if (f <= keys[0].f) return keys[0];
  for (let i = 0; i < keys.length - 1; i++) {
    const a = keys[i], b = keys[i + 1];
    if (f >= a.f && f <= b.f) {
      const t = ease((f - a.f) / Math.max(1, b.f - a.f));
      const arc = Math.sin(t * Math.PI) * -26; // lengkung terbang
      return {f, x: a.x + (b.x - a.x) * t, y: a.y + (b.y - a.y) * t + arc, ax: a.ax + (b.ax - a.ax) * t, ay: a.ay + (b.ay - a.ay) * t, sc: a.sc + (b.sc - a.sc) * t};
    }
  }
  return keys[keys.length - 1];
}
