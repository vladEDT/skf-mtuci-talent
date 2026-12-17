import type { Shortlist } from '@/entities/shortlist';

export interface SaveShortlistProps {
  ids: number[];
  preset?: number;
  editing?: Shortlist;
}
export interface SaveShortlistEmits {
  saved: [list: Shortlist];
}
