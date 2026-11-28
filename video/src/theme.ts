import '@fontsource/young-serif/latin-400.css';
import '@fontsource/inter/latin-400.css';
import '@fontsource/inter/latin-500.css';
import '@fontsource/inter/latin-600.css';
import '@fontsource/inter/latin-700.css';
export const serif = "'Young Serif', Georgia, serif";
export const sans = "'Inter', system-ui, sans-serif";
export const C = {
  forest: '#0F3822', forestDeep: '#04140C', padi: '#2E7D4F', gabah: '#F2B544', gabahSoft: '#FFD97A',
  ink: '#14301F', secondary: '#3E5446', canvas: '#FBFCF7',
};
export const ease = (t: number) => (t <= 0 ? 0 : t >= 1 ? 1 : t * t * (3 - 2 * t));
