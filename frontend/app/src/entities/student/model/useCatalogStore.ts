import type { Filters } from './types';

export const emptyFilters = (): Filters => ({
  q: '',
  sort: '',
  job_status: [],
  activity: [],
  tags: [],
  course: [],
  study_group: [],
  program: [],
});
export const useCatalogStore = defineStore('catalog', () => {
  const filters = ref(emptyFilters());
  const selected = ref<number[]>([]);
  return { filters, selected };
});
