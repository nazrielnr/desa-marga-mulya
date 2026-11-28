import React from 'react';
import {ThreeCanvas} from '@remotion/three';
import * as THREE from 'three';

// "Si Padi" — maskot gabah emas dengan tunas padi. Semua gerak ditentukan oleh frame (deterministik).
type Props = {
  frame: number; aimX: number; aimY: number; // arah bidik di layar (y ke bawah)
  size?: number; point?: boolean; wave?: boolean; happy?: number;
};

const GOLD = '#F4B93F', GOLD_L = '#FFE08A', LEAF = '#2E7D4F', LEAF_L = '#58BE78', FOOT = '#E58A2B';

const Arm: React.FC<{side: 1 | -1; angle: number}> = ({side, angle}) => (
  <group position={[side * 66, -8, 4]} rotation={[0, 0, angle]}>
    <mesh position={[0, 20, 0]}>
      <capsuleGeometry args={[9.5, 30, 8, 16]} />
      <meshStandardMaterial color={GOLD} roughness={0.45} />
    </mesh>
    <mesh position={[0, 48, 0]} scale={[1, 1.05, 1]}>
      <sphereGeometry args={[13, 24, 24]} />
      <meshStandardMaterial color={GOLD_L} roughness={0.4} />
    </mesh>
  </group>
);

const Leaf: React.FC<{rot: number; len: number; color: string; sway: number}> = ({rot, len, color, sway}) => (
  <group position={[0, 70, 0]} rotation={[0, 0, rot + sway]}>
    <mesh position={[0, len / 2, 0]} scale={[1, len / 16, 0.3]}>
      <sphereGeometry args={[8.5, 20, 20]} />
      <meshStandardMaterial color={color} roughness={0.5} />
    </mesh>
  </group>
);

const Body: React.FC<Props> = ({frame, aimX, aimY, point = true, wave = false, happy = 0}) => {
  const len = Math.hypot(aimX, aimY) || 1;
  const dx = aimX / len, dy = -aimY / len; // y ke atas untuk three
  const bob = Math.sin(frame / 11) * 5;
  const blink = (frame % 96) < 5 ? 0.12 : 1;
  const pointSide: 1 | -1 = dx >= 0 ? 1 : -1;
  const aim = Math.atan2(dy, dx) - Math.PI / 2;
  const relaxed = (s: number) => s * (0.55 + Math.sin(frame / 14) * 0.06);
  const waving = (s: number) => s * (2.5 + Math.sin(frame / 4.5) * 0.35);
  const sway = Math.sin(frame / 16) * 0.12;
  const pupil = {x: dx * 5.5, y: dy * 4.5};
  const rightAngle = point ? (pointSide === 1 ? aim : relaxed(-1)) : wave ? waving(-1) : relaxed(-1);
  const leftAngle = point ? (pointSide === -1 ? aim : relaxed(1)) : wave ? waving(1) : relaxed(1);
  return (
    <group position={[0, bob - 6, 0]} rotation={[0.04, THREE.MathUtils.clamp(dx, -1, 1) * 0.42, Math.sin(frame / 20) * 0.035]}>
      {/* tunas */}
      <Leaf rot={-0.75} len={44} color={LEAF} sway={sway} />
      <Leaf rot={0.7} len={40} color={LEAF_L} sway={-sway} />
      <Leaf rot={0.0} len={54} color={LEAF} sway={sway * 0.6} />
      {/* badan */}
      <mesh scale={[1, 1.08, 0.95]}>
        <sphereGeometry args={[70, 56, 56]} />
        <meshStandardMaterial color={GOLD} roughness={0.38} metalness={0.04} />
      </mesh>
      {/* mata */}
      {[-1, 1].map((s) => (
        <group key={s} position={[s * 26, 20, 56]} scale={[1, blink, 1]}>
          <mesh scale={[1, 1.1, 0.6]}><sphereGeometry args={[15, 28, 28]} /><meshStandardMaterial color="#ffffff" roughness={0.3} /></mesh>
          <mesh position={[pupil.x, pupil.y, 7]}><sphereGeometry args={[8.5, 20, 20]} /><meshStandardMaterial color="#1B2B1F" roughness={0.2} /></mesh>
          <mesh position={[pupil.x + 3, pupil.y + 3.5, 14]}><sphereGeometry args={[2.8, 12, 12]} /><meshBasicMaterial color="#ffffff" /></mesh>
        </group>
      ))}
      {/* pipi & senyum */}
      {[-1, 1].map((s) => (
        <mesh key={s} position={[s * 48, -2, 46]} scale={[1, 0.7, 0.25]}><sphereGeometry args={[10, 20, 20]} /><meshStandardMaterial color="#F58E7E" roughness={0.6} /></mesh>
      ))}
      <mesh position={[0, -4 + happy * 3, 63]} rotation={[0, 0, Math.PI]}>
        <torusGeometry args={[14 + happy * 4, 3.2, 12, 32, Math.PI]} />
        <meshStandardMaterial color="#7A3418" roughness={0.5} />
      </mesh>
      {/* lengan */}
      <Arm side={1} angle={rightAngle} />
      <Arm side={-1} angle={leftAngle} />
      {/* kaki */}
      {[-1, 1].map((s) => (
        <mesh key={s} position={[s * 28, -76, 12]} scale={[1.15, 0.7, 1.2]}><sphereGeometry args={[16, 24, 24]} /><meshStandardMaterial color={FOOT} roughness={0.5} /></mesh>
      ))}
    </group>
  );
};

export const Mascot: React.FC<Props> = (p) => {
  const size = p.size ?? 340;
  return (
    <ThreeCanvas
      width={size}
      height={size}
      orthographic
      camera={{zoom: size / 300, position: [0, 0, 700], near: 0.1, far: 3000}}
      style={{width: size, height: size}}
    >
      <ambientLight intensity={1.25} />
      <directionalLight position={[160, 260, 420]} intensity={2.1} />
      <directionalLight position={[-260, -80, 220]} intensity={0.7} color="#bfe8ff" />
      <Body {...p} />
    </ThreeCanvas>
  );
};
