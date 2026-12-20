import type { DirectoryKind } from '@/entities/student';
import type { ApiError } from '@/shared/api';
import type { EditorExtras, EditorWarnings } from '../model/fields';
import type { Entry, Section } from '../model/portfolio';

import { useSession } from '@/entities/session';
import { students } from '@/entities/student';
import { useServerErrors } from '@/shared/composables/useServerErrors';

import { entry, portfolioOf, thisMonth, validateEntries } from '../lib/portfolio';
import { editorValues, onlyJobStatusChanged, prepareForm } from '../lib/studentForm';
import { validateProfile } from '../lib/validation';

export function useStudentEditor() {
  const session = useSession();
  const id = Number(useRoute().params.id || 0);
  const request = useAsyncData('edit-' + id, () => (id ? students.get(id) : Promise.resolve(null)));
  const back = id && session.unlocked ? '/students/' + id : session.home;
  const busy = ref(false);
  const error = ref('');
  const warnings = reactive<EditorWarnings>({});
  const extras = reactive<EditorExtras>({
    resume: null,
    avatar: null,
    download_allowed: false,
  });
  const values = reactive(editorValues());
  const portfolio = reactive(portfolioOf());
  const month = thisMonth();
  function add(section: Section) {
    portfolio[section.key].push(entry(section));
  }
  function remove(section: Section, i: number) {
    portfolio[section.key].splice(i, 1);
  }
  const state = reactive({ ...toRefs(portfolio), ...toRefs(values), ...toRefs(extras) });
  const { errors, apply, clear } = useServerErrors(state);
  let initial: FormData | undefined;
  watch(
    request.data,
    student => {
      Object.assign(values, editorValues(student));
      Object.assign(portfolio, portfolioOf(student));
      extras.download_allowed = !!student?.download_allowed;
      initial = student ? prepareForm(values, extras, portfolio) : undefined;
    },
    { immediate: true }
  );
  function suggestions(kind: DirectoryKind) {
    return (query: string) => students.suggest(kind, query);
  }
  function removeDiploma(row: Entry) {
    row.diploma = null;
    Reflect.deleteProperty(row.values, 'diploma');
  }
  function validate() {
    return [
      ...validateProfile(values, extras, !request.data.value?.resume_url, warnings),
      ...validateEntries(portfolio),
    ];
  }
  async function submit() {
    if (busy.value) return;
    clear();
    error.value = '';
    const body = prepareForm(values, extras, portfolio);
    const files = [...body.values()].filter((item): item is File => typeof item !== 'string');
    if (
      files.length > 17 ||
      files.reduce((sum, file) => sum + file.size, 0) > 30 * 1024 * 1024 ||
      portfolio.events.filter(r => r.diploma).length > 15
    ) {
      error.value =
        'За одно сохранение можно загрузить до 15 дипломов и до 30 МБ файлов. Добавьте остальные после сохранения.';
      return;
    }
    busy.value = true;
    try {
      if (initial && session.unlocked && onlyJobStatusChanged(initial, body)) {
        await students.setJobStatus(values.job_status);
        clearNuxtData(['student-' + id, 'edit-' + id, 'my-dashboard']);
        await navigateTo(back);
        return;
      }
      const saved = await students.save(id, body);
      if (session.user)
        Object.assign(session.user, {
          profile_id: saved.id,
          profile_status: saved.moderation_status,
          profile_reason: saved.moderation_reason,
          avatar: saved.avatar,
          name: saved.name,
        });
      clearNuxtData(['student-' + id, 'edit-' + id, 'my-dashboard']);
      await navigateTo(session.unlocked ? '/students/' + saved.id : '/profile');
    } catch (e) {
      if (Object.keys((e as ApiError).data?.errors ?? {}).some(key => key.startsWith('diplomas'))) {
        error.value = 'Проверьте дипломы. Поддерживаются PDF, JPG, PNG и WebP до 5 МБ на файл.';
      } else if (!apply(e)) error.value = 'Не удалось сохранить профиль. Попробуйте ещё раз.';
    } finally {
      busy.value = false;
    }
  }
  return {
    id,
    hasHeader: computed(() => session.unlocked),
    portfolio,
    add,
    remove,
    removeDiploma,
    month,
    back,
    request,
    values,
    extras,
    state,
    warnings,
    errors,
    validate,
    submit,
    busy,
    error,
    suggestions,
  };
}
