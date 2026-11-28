import React from 'react';
import {AbsoluteFill, useCurrentFrame} from 'remotion';

// Ilustrasi desa: sawah berundak, rumah, balai desa berbendera, dan warga yang beraktivitas.
const SKIN = ['#8A5A3B', '#A87349', '#C08A5E', '#7A4E34'];

type P = {x: number; y: number; s?: number; skin?: number; shirt: string; pants: string; hat?: 'caping' | 'peci' | 'hijab' | 'none'; hatColor?: string; item?: 'cangkul' | 'bakul' | 'layangan' | 'karung' | 'none'; flip?: boolean; ph?: number};

const Person: React.FC<P> = ({x, y, s = 1, skin = 0, shirt, pants, hat = 'none', hatColor = '#E9C46A', item = 'none', flip, ph = 0}) => {
  const f = useCurrentFrame();
  const sway = Math.sin((f + ph * 20) / 18) * 1.6;
  const step = Math.sin((f + ph * 20) / 9) * 3;
  const sk = SKIN[skin % SKIN.length];
  return (
    <g transform={`translate(${x} ${y}) scale(${(flip ? -1 : 1) * s} ${s})`}>
      <ellipse cx={0} cy={2} rx={34} ry={8} fill="rgba(0,0,0,.22)" />
      <g transform={`rotate(${sway} 0 0)`}>
        {/* kaki */}
        <rect x={-14 + step * 0.2} y={-62} width={11} height={62} rx={5} fill={pants} />
        <rect x={3 - step * 0.2} y={-62} width={11} height={62} rx={5} fill={pants} />
        <ellipse cx={-9} cy={0} rx={10} ry={5} fill="#3b2a20" />
        <ellipse cx={9} cy={0} rx={10} ry={5} fill="#3b2a20" />
        {/* badan */}
        <path d="M-24 -62 Q-26 -128 -14 -138 L14 -138 Q26 -128 24 -62 Z" fill={shirt} />
        {/* lengan */}
        <rect x={-34} y={-134} width={11} height={56} rx={5.5} fill={shirt} transform={`rotate(${12 + sway} -28 -132)`} />
        <rect x={23} y={-134} width={11} height={56} rx={5.5} fill={shirt} transform={`rotate(${-12 - sway} 28 -132)`} />
        {/* leher & kepala */}
        <rect x={-5} y={-148} width={10} height={14} fill={sk} />
        <circle cx={0} cy={-160} r={19} fill={sk} />
        <circle cx={-6} cy={-161} r={2} fill="#2a1a12" /><circle cx={7} cy={-161} r={2} fill="#2a1a12" />
        <path d="M-6 -152 Q0 -148 6 -152" stroke="#5a2f1c" strokeWidth={2} fill="none" strokeLinecap="round" />
        {hat === 'caping' && <path d="M-44 -168 L0 -206 L44 -168 Q0 -158 -44 -168Z" fill={hatColor} stroke="#B98B2F" strokeWidth={2} />}
        {hat === 'peci' && <path d="M-18 -170 Q0 -188 18 -170 L18 -176 Q0 -194 -18 -176Z" fill="#1d1d1d" />}
        {hat === 'hijab' && <path d="M-22 -160 Q-24 -186 0 -186 Q24 -186 22 -160 Q26 -140 14 -134 L-14 -134 Q-26 -140 -22 -160Z M-12 -170 Q0 -178 12 -170 L12 -154 Q0 -148 -12 -154Z" fill={hatColor} fillRule="evenodd" />}
        {hat === 'none' && <path d="M-19 -165 Q0 -186 19 -165 Q10 -176 0 -176 Q-10 -176 -19 -165Z" fill="#1d1511" />}
        {/* barang */}
        {item === 'cangkul' && (<g transform="rotate(-18 30 -110)"><rect x={34} y={-190} width={5} height={150} fill="#7a5230" /><path d="M20 -194 L52 -194 L48 -176 L24 -176Z" fill="#8a929a" /></g>)}
        {item === 'bakul' && (<g><path d="M-52 -92 Q-30 -60 -8 -92Z" fill="#C98F3E" stroke="#8a5a1f" strokeWidth={2} /><ellipse cx={-30} cy={-94} rx={24} ry={7} fill="#E2B15C" /><circle cx={-36} cy={-102} r={7} fill="#E44D3A" /><circle cx={-24} cy={-102} r={7} fill="#F2B544" /></g>)}
        {item === 'karung' && (<g transform="rotate(8 0 -120)"><path d="M-34 -178 Q-14 -196 10 -180 L12 -130 Q-12 -122 -34 -132Z" fill="#E9DDB8" stroke="#bfae7d" strokeWidth={2} /><path d="M-26 -160 H4" stroke="#bfae7d" strokeWidth={2} /></g>)}
        {item === 'layangan' && (<g transform={`rotate(${Math.sin(f / 14) * 5} 22 -230)`}><path d="M22 -330 L48 -296 L22 -262 L-4 -296Z" fill="#E44D3A" stroke="#fff" strokeWidth={2} /><path d="M22 -330 V-262 M-4 -296 H48" stroke="#fff" strokeWidth={1.5} /><path d="M22 -262 Q60 -200 28 -138" stroke="#fff" strokeWidth={1.5} fill="none" /></g>)}
      </g>
    </g>
  );
};

const Palm: React.FC<{x: number; y: number; s?: number; ph?: number}> = ({x, y, s = 1, ph = 0}) => {
  const f = useCurrentFrame();
  const sw = Math.sin((f + ph) / 40) * 2.5;
  return (
    <g transform={`translate(${x} ${y}) scale(${s})`}>
      <path d="M0 0 Q14 -120 -6 -250" stroke="#6b4a2f" strokeWidth={13} fill="none" strokeLinecap="round" />
      <g transform={`translate(-6 -250) rotate(${sw})`}>
        {[-70, -35, 0, 35, 70, 110, -110].map((a) => (
          <path key={a} d="M0 0 Q60 -34 130 6 Q70 -8 0 6Z" fill="#2f7d4b" transform={`rotate(${a - 90})`} />
        ))}
        <circle cx={0} cy={4} r={9} fill="#8a5a2b" />
      </g>
    </g>
  );
};

const House: React.FC<{x: number; y: number; s?: number; roof?: string; wall?: string}> = ({x, y, s = 1, roof = '#C4552D', wall = '#F3E3C0'}) => (
  <g transform={`translate(${x} ${y}) scale(${s})`}>
    <rect x={-60} y={-70} width={120} height={70} fill={wall} />
    <path d="M-76 -68 L0 -128 L76 -68Z" fill={roof} />
    <rect x={-14} y={-46} width={28} height={46} fill="#8A5A3B" /><rect x={-48} y={-54} width={22} height={22} fill="#7FB6C8" /><rect x={26} y={-54} width={22} height={22} fill="#7FB6C8" />
  </g>
);

export const VillageBackdrop: React.FC<{scrim?: boolean}> = ({scrim = true}) => {
  const f = useCurrentFrame();
  const cloud = (x: number, y: number, s: number, sp: number) => {
    const cx = ((x + f * sp) % 2300) - 200;
    return <g transform={`translate(${cx} ${y}) scale(${s})`} fill="rgba(255,244,222,.85)"><ellipse cx={0} cy={0} rx={90} ry={26} /><ellipse cx={-40} cy={-16} rx={44} ry={26} /><ellipse cx={30} cy={-22} rx={52} ry={30} /></g>;
  };
  const birds = [0, 1, 2].map((i) => {
    const bx = ((300 + i * 90 + f * 1.6) % 2100) - 100, by = 210 + i * 34 + Math.sin((f + i * 10) / 12) * 6;
    return <path key={i} d={`M${bx - 14} ${by} Q${bx - 7} ${by - 9} ${bx} ${by} Q${bx + 7} ${by - 9} ${bx + 14} ${by}`} stroke="#3a2a22" strokeWidth={3} fill="none" strokeLinecap="round" />;
  });
  return (
    <AbsoluteFill>
      <svg width={1920} height={1080} viewBox="0 0 1920 1080">
        <defs>
          <linearGradient id="sky" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stopColor="#27566A" /><stop offset=".45" stopColor="#E99A5B" /><stop offset=".72" stopColor="#FFD9A0" /></linearGradient>
          <radialGradient id="sun"><stop offset="0" stopColor="#FFF3C4" /><stop offset=".4" stopColor="#FFD27A" /><stop offset="1" stopColor="rgba(255,210,122,0)" /></radialGradient>
          <linearGradient id="ground" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stopColor="#3C8A56" /><stop offset="1" stopColor="#1B5A38" /></linearGradient>
        </defs>
        <rect width={1920} height={1080} fill="url(#sky)" />
        <circle cx={1480} cy={560} r={300} fill="url(#sun)" />
        <circle cx={1480} cy={560} r={92} fill="#FFE9A8" />
        {cloud(100, 170, 1.2, 0.35)}{cloud(900, 120, 0.9, 0.25)}{cloud(1500, 250, 1.4, 0.18)}
        {birds}
        {/* bukit */}
        <path d="M0 640 Q240 470 520 600 Q760 700 1000 560 Q1280 400 1560 560 Q1780 660 1920 560 V1080 H0Z" fill="#5E9470" />
        <path d="M0 700 Q300 560 640 680 Q900 760 1200 650 Q1560 540 1920 690 V1080 H0Z" fill="#3F7C57" />
        {/* sawah berundak */}
        {[0, 1, 2, 3, 4].map((i) => (
          <path key={i} d={`M0 ${735 + i * 48} Q480 ${690 + i * 48} 960 ${735 + i * 48} T1920 ${725 + i * 48} V1080 H0Z`} fill={['#7EBD6A', '#5FA85A', '#E3C45E', '#4F9A55', '#3C8A56'][i]} opacity={0.96} />
        ))}
        {[0, 1, 2, 3].map((i) => <path key={i} d={`M0 ${760 + i * 48} Q480 ${714 + i * 48} 960 ${760 + i * 48} T1920 ${750 + i * 48}`} stroke="rgba(255,255,255,.18)" strokeWidth={3} fill="none" />)}
        {/* balai desa + bendera */}
        <g transform="translate(330 745)">
          <rect x={-120} y={-80} width={240} height={80} fill="#F6EBD0" /><path d="M-140 -78 L0 -150 L140 -78Z" fill="#B8472A" />
          <rect x={-90} y={-58} width={30} height={58} fill="#7a4a2a" /><rect x={-24} y={-58} width={48} height={58} fill="#7a4a2a" /><rect x={60} y={-58} width={30} height={58} fill="#7a4a2a" />
          <rect x={-2} y={-250} width={5} height={110} fill="#8a8a8a" /><rect x={3} y={-248} width={50 + Math.sin(f / 8) * 4} height={13} fill="#E1302A" /><rect x={3} y={-235} width={50 + Math.sin(f / 8) * 4} height={13} fill="#fff" />
        </g>
        <House x={640} y={760} s={0.85} /><House x={1130} y={742} s={0.7} roof="#8F3E26" wall="#FFEBC4" /><House x={1700} y={770} s={0.9} roof="#B8472A" wall="#EAD9B0" />
        <Palm x={90} y={800} s={1.15} ph={0} /><Palm x={820} y={780} s={0.95} ph={30} /><Palm x={1320} y={790} s={1.05} ph={60} /><Palm x={1860} y={810} s={1.2} ph={90} />
        {/* tanah depan + jalan */}
        <path d="M0 930 Q480 890 960 930 T1920 920 V1080 H0Z" fill="url(#ground)" />
        <path d="M-40 1010 Q480 930 1000 975 T1960 940 V1000 Q1500 1010 1000 1030 T-40 1080Z" fill="#E6CF9C" opacity={0.85} />
        {/* warga */}
        <Person x={170} y={985} s={0.95} skin={1} shirt="#3E7C5A" pants="#2f3a4a" hat="caping" item="cangkul" ph={0} />
        <Person x={340} y={1000} s={0.82} skin={0} shirt="#D95D7A" pants="#7a3b52" hat="hijab" hatColor="#F2B544" item="bakul" ph={1} />
        <Person x={500} y={1020} s={0.55} skin={2} shirt="#4A90C2" pants="#33415c" item="layangan" ph={2} />
        <Person x={600} y={1015} s={0.5} skin={3} shirt="#F2B544" pants="#33415c" hat="hijab" hatColor="#E86A92" ph={3} />
        <Person x={1010} y={1000} s={0.9} skin={2} shirt="#ffffff" pants="#1f2a44" hat="peci" ph={4} />
        <Person x={1180} y={990} s={0.95} skin={0} shirt="#C98F3E" pants="#4a3a2a" hat="caping" item="karung" flip ph={5} />
        <Person x={1380} y={1010} s={0.8} skin={1} shirt="#7C5CC4" pants="#3a2f5a" hat="hijab" hatColor="#CFE8D8" ph={6} />
        <Person x={1560} y={995} s={0.95} skin={3} shirt="#2F7D4F" pants="#3a2f24" hat="none" flip ph={7} />
        <Person x={1740} y={1015} s={0.7} skin={2} shirt="#E86A4A" pants="#2f3a4a" ph={8} />
        <Person x={1840} y={1030} s={0.5} skin={0} shirt="#F2B544" pants="#2f3a4a" ph={9} />
      </svg>
      {scrim && <AbsoluteFill style={{background: 'linear-gradient(90deg, rgba(4,20,12,.93) 0%, rgba(4,20,12,.82) 45%, rgba(4,20,12,.25) 72%, rgba(4,20,12,0) 100%)'}} />}
    </AbsoluteFill>
  );
};
