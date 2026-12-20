import type { Facets } from '@/entities/student';

export interface SearchPanelProps {
  facets: Facets;
  loading?: boolean;
}
export interface SearchPanelEmits {
  submit: [];
}
