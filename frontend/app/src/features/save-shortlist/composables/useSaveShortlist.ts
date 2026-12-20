import type { Shortlist } from '@/entities/shortlist';
import type { SaveShortlistProps } from '../model/SaveShortlist';

import { z } from 'zod';

import { shortlists } from '@/entities/shortlist';
import { useServerErrors } from '@/shared/composables/useServerErrors';

export function useSaveShortlist(
  props: SaveShortlistProps,
  open: Ref<boolean>,
  onSaved: (list: Shortlist) => void
) {
  const company = ref('');
  const title = ref('');
  const target = ref('');
  const existing = ref(false);
  const state = reactive({ company, title, target });
  const schema = computed(() =>
    existing.value
      ? z.object({ target: z.string().min(1, 'Выберите подборку.') })
      : z.object({
          company: z.string().trim().min(1, 'Укажите компанию.'),
          title: z.string().trim().min(1, 'Укажите название подборки.'),
        })
  );
  const { errors, apply, clear } = useServerErrors(state);
  watch(existing, clear);
  const choices = ref<Shortlist[]>([]);
  const busy = ref(false);
  const error = ref('');
  const toast = useToast();
  const loadingChoices = ref(false);
  watch(open, async (value, _, onCleanup) => {
    let current = true;
    onCleanup(() => {
      current = false;
    });
    loadingChoices.value = false;
    if (!value) return;
    clear();
    choices.value = [];
    company.value = props.editing?.company ?? props.initial?.company ?? '';
    title.value = props.editing?.title ?? props.initial?.title ?? '';
    existing.value = false;
    target.value = '';
    error.value = '';
    if (!props.editing) {
      try {
        loadingChoices.value = true;
        const lists = await shortlists.list();
        if (!current) return;
        choices.value = lists;
        if (props.preset && choices.value.some(c => c.id === props.preset)) {
          target.value = String(props.preset);
          existing.value = true;
        }
      } catch {
        if (current) error.value = 'Список подборок не загрузился. Можно создать новую.';
      } finally {
        if (current) loadingChoices.value = false;
      }
    }
  });
  async function submit() {
    busy.value = true;
    error.value = '';
    const details = { company: company.value.trim(), title: title.value.trim() };
    try {
      const { data } = props.editing
        ? await shortlists.rename(props.editing.id, details)
        : existing.value
          ? await shortlists.append(Number(target.value), props.ids)
          : await shortlists.create(details, props.ids);
      open.value = false;
      onSaved(data);
      toast.add({
        title: 'Подборка сохранена',
        description: data.company + ' · ' + data.title,
        color: 'success',
        actions: [{ label: 'Открыть', onClick: () => navigateTo('/shortlists?list=' + data.id) }],
      });
    } catch (e) {
      if (!apply(e))
        error.value = 'Не удалось сохранить. Проверьте поля и обновите список кандидатов.';
    } finally {
      busy.value = false;
    }
  }
  const options = computed(() =>
    choices.value.map(c => ({ label: c.company + ' · ' + c.title, value: String(c.id) }))
  );
  return {
    state,
    schema,
    errors,
    company,
    title,
    target,
    existing,
    loadingChoices,
    choices,
    busy,
    error,
    submit,
    options,
  };
}
