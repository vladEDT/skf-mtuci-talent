import type { Shortlist } from '@/entities/shortlist';

export type Candidate = Pick<Shortlist['students'][number], 'id' | 'name'>;
export interface PendingRemoval {
  list: Shortlist;
  student?: Candidate;
}
