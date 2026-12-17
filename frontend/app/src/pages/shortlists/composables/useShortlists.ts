import type { Shortlist } from '@/entities/shortlist';

import { refDebounced } from '@vueuse/core';

import { shortlists } from '@/entities/shortlist';

export function useShortlists() {
  const route = useRoute();
  const q = ref('');
  const editing = ref(false);
  const term = refDebounced(q, 220);
  const request = useAsyncData('shortlists', () => shortlists.list(term.value), {
    watch: [term],
    dedupe: 'cancel',
  });
  const filtered = computed(() => request.data.value ?? []);
  const active = computed(
    () => filtered.value.find(s => s.id === Number(route.query.list)) ?? filtered.value[0]
  );
  function choose(id: number) {
    return navigateTo({ path: '/shortlists', query: { list: id } }, { replace: true });
  }
  async function saved(list: Shortlist) {
    q.value = '';
    await request.refresh();
    await choose(list.id);
  }
  const activeIds = computed(() => active.value?.students.map(s => s.id) ?? []);
  return { q, editing, filtered, active, choose, saved, request, activeIds };
}
