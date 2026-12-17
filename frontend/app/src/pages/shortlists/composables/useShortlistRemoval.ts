import type { Shortlist } from '@/entities/shortlist';
import type { Candidate, PendingRemoval } from '../model/types';

import { shortlists } from '@/entities/shortlist';

export function useShortlistRemoval(refresh: () => Promise<void>) {
  const modal = ref(false);
  const busy = ref(false);
  const toast = useToast();
  const pending = ref<PendingRemoval>();
  function confirmRemove(list: Shortlist, student?: Candidate) {
    pending.value = { list, student };
    modal.value = true;
  }
  async function remove() {
    if (!pending.value) return;
    const { list, student } = pending.value;
    busy.value = true;
    try {
      if (student) await shortlists.remove(list.id, student.id);
      else await shortlists.destroy(list.id);
      await refresh();
      if (!student) await navigateTo('/shortlists', { replace: true });
    } catch {
      toast.add({ title: 'Не удалось обновить подборку', color: 'error' });
    } finally {
      busy.value = false;
    }
  }

  return { modal, busy, pending, confirmRemove, remove };
}
