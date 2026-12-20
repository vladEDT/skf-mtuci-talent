import { shortlists } from '@/entities/shortlist';

export function useSharedList() {
  const id = Number(useRoute().params.id);
  const request = useAsyncData('shared-' + id, () => shortlists.shared(id));
  const busy = ref(false);
  const toast = useToast();
  async function copy() {
    if (busy.value) return;
    busy.value = true;
    try {
      const list = await shortlists.copy(id);
      clearNuxtData('shortlists');
      toast.add({ title: 'Копия сохранена', color: 'success' });
      await navigateTo('/shortlists?list=' + list.id);
    } catch {
      toast.add({ title: 'Не удалось сохранить копию. Обновите подборку.', color: 'error' });
    } finally {
      busy.value = false;
    }
  }
  return { id, request, copy, busy };
}
