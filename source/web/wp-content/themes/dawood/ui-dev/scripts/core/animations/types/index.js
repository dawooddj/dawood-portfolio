/**
 * Animation types decide WHAT triggers the animation and HOW items are sequenced.
 *   individual - each item is its own trigger (default)
 *   group      - the container triggers one timeline; items play in order, each with its own tween
 *   stagger    - the container triggers one tween over all items with a stagger
 *   batch      - items that enter the viewport together animate together (grids, long lists)
 */
export { default as individual } from './individual';
export { default as group } from './group';
export { default as stagger } from './stagger';
export { default as batch } from './batch';
