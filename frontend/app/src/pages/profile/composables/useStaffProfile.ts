import { useObjectUrl } from '@vueuse/core';
import { z } from 'zod';

import { useSession } from '@/entities/session';
import { useServerErrors } from '@/shared/composables/useServerErrors';

export function useStaffProfile() {
  const session = useSession();
  const toast = useToast();
  const account = computed(() => session.user);
  const state = reactive({
    first_name: '',
    last_name: '',
    position: '',
    department: '',
    avatar: null as File | null,
  });
  const preview = useObjectUrl(computed(() => state.avatar ?? undefined));
  const removed = ref(false);
  const editing = ref(false);
  const busy = ref(false);
  const failure = ref('');
  const { errors, clear, apply } = useServerErrors(state);
  const required = z.string().trim().min(1, 'Заполните поле.').max(70, 'До 70 символов.');
  const schema = z.object({
    first_name: required,
    last_name: required,
    position: z.string().max(120, 'До 120 символов.'),
    department: z.string().max(160, 'До 160 символов.'),
    avatar: z
      .file()
      .max(2097152, 'Максимум 2 МБ.')
      .mime(['image/jpeg', 'image/png', 'image/webp'], 'Выберите JPG, PNG или WebP.')
      .nullable(),
  });
  function edit() {
    const user = account.value;
    if (!user) return;
    Object.assign(state, {
      first_name: user.first_name ?? '',
      last_name: user.last_name ?? '',
      position: user.position ?? '',
      department: user.department ?? '',
      avatar: null,
    });
    removed.value = false;
    failure.value = '';
    clear();
    editing.value = true;
  }
  function pick(event: Event) {
    const input = event.target as HTMLInputElement;
    if (input.files?.[0]) state.avatar = input.files[0];
    input.value = '';
  }
  function remove() {
    removed.value = true;
    state.avatar = null;
  }
  async function save() {
    if (busy.value) return;
    busy.value = true;
    failure.value = '';
    clear();
    const form = new FormData();
    for (const [key, value] of Object.entries(state)) if (value !== null) form.set(key, value);
    if (removed.value && !state.avatar) form.set('remove_avatar', '1');
    try {
      await session.saveProfile(form);
      editing.value = false;
      toast.add({ title: 'Профиль обновлён', color: 'success' });
    } catch (error) {
      if (!apply(error)) failure.value = 'Не удалось сохранить данные. Попробуйте ещё раз.';
    } finally {
      busy.value = false;
    }
  }
  return {
    account,
    state,
    editing,
    busy,
    failure,
    preview,
    removed,
    edit,
    pick,
    remove,
    save,
    schema,
    errors,
  };
}
