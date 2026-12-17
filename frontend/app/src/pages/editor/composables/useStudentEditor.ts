import type { DirectoryKind } from '@/entities/student';

import { useSession } from '@/entities/session';
import { students } from '@/entities/student';

import { editorValues, prepareForm } from '../lib/studentForm';

export function useStudentEditor() {
  const session = useSession();

  const id = Number(useRoute().params.id || 0);

  const request = useAsyncData('edit-' + id, () => (id ? students.get(id) : Promise.resolve(null)));
  const back = id ? '/students/' + id : session.home;
  const busy = ref(false);
  const error = ref('');

  const values = reactive(editorValues());
  watch(request.data, student => Object.assign(values, editorValues(student)), { immediate: true });
  function suggestions(kind: DirectoryKind) {
    return (query: string) => students.suggest(kind, query);
  }
  async function submit(e: Event) {
    const body = new FormData(e.target as HTMLFormElement);
    error.value = prepareForm(body, values);
    if (error.value) return;
    busy.value = true;
    try {
      const saved = await students.save(id, body);
      if (session.user) session.user.profile_id = saved.id;
      clearNuxtData(['student-' + id, 'edit-' + id]);
      await navigateTo('/students/' + saved.id);
    } catch {
      error.value = 'Не удалось сохранить. Проверьте поля, повторы навыков и формат PDF.';
    } finally {
      busy.value = false;
    }
  }

  return { id, back, request, values, submit, busy, error, suggestions };
}
