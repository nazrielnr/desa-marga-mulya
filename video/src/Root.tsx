import {Composition} from 'remotion';
import {Demo} from './Demo';
import plan from './plan.json';

export const Root: React.FC = () => (
  <Composition id="Demo" component={Demo} durationInFrames={plan.total} fps={plan.fps} width={1920} height={1080} />
);
