import type { Shortlist } from '@/entities/shortlist';

export interface SaveShortlistProps {
  ids: number[];
  preset?: number;
  initial?: { company: string; title: string };
  editing?: Shortlist;
}
export interface SaveShortlistEmits {
  saved: [list: Shortlist];
}
