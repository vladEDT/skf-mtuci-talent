import type { Facets } from '@/entities/student';

export interface SearchPanelProps {
  facets: Facets;
}
export interface SearchPanelEmits {
  submit: [];
}
