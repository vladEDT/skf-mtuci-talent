import { refDebounced } from '@vueuse/core';

import { shortlists } from '@/entities/shortlist';

export function useShare() {
  const toast = useToast();
  const target = ref<number>();
  const open = ref(false);
  const recipient = ref<number>();
  const query = ref('');
  const term = refDebounced(query, 220);
  const busy = ref(false);
  const failed = ref(false);
  const { data, status } = useAsyncData(
    'recipients',
    async () => {
      if (!open.value) return [];
      const users = await shortlists.recipients(term.value);
      return users.map(user => ({
        id: user.id,
        label: [user.first_name, user.last_name, user.email].filter(Boolean).join(' '),
      }));
    },
    { watch: [term, open], immediate: false }
  );
  function start(id: number) {
    target.value = id;
    query.value = '';
    recipient.value = undefined;
    open.value = true;
    failed.value = false;
  }
  async function share() {
    if (!target.value || !recipient.value || busy.value) return;
    busy.value = true;
    try {
      await shortlists.share(target.value, recipient.value);
      open.value = false;
      toast.add({ title: 'Сотруднику отправлено уведомление', color: 'success' });
    } catch {
      failed.value = true;
    } finally {
      busy.value = false;
    }
  }
  return { start, share, open, query, recipient, data, status, busy, failed };
}
