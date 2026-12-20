import type { Vacancy } from '@/entities/vacancy';
import type { ApiError } from '@/shared/api';

import { refDebounced } from '@vueuse/core';

import { useSession } from '@/entities/session';
import { students } from '@/entities/student';
import { vacancies } from '@/entities/vacancy';

import { applicationLink, vacancyForm } from '../lib/vacancy';

export function useVacancies() {
  const session = useSession();
  const manager = computed(() => !!session.user?.can_manage_vacancies && session.staff);
  const query = ref('');
  const search = refDebounced(query, 300);
  const format = ref<string[]>([]);
  const kind = ref<string[]>([]);
  const route = useRoute();
  const tab = ref(!manager.value && route.query.recommended === '1' ? 'recommended' : 'published');
  const warning = ref('');
  async function suggestSkills(q: string) {
    const [skills, tools] = await Promise.all([
      students.suggest('skills', q),
      students.suggest('tools', q),
    ]);
    return [...new Set([...skills, ...tools])];
  }
  const page = ref(1);
  const filtered = computed(() => !!(query.value || format.value.length || kind.value.length));
  watch(
    [search, format, kind, tab],
    () => {
      page.value = 1;
    },
    { flush: 'sync' }
  );
  const filters = computed(() => ({
    q: search.value.trim(),
    kind: kind.value,
    format: format.value,
    status: tab.value === 'draft' ? 'draft' : 'published',
    recommended: tab.value === 'recommended' ? '1' : '0',
    page: String(page.value),
  }));
  const request = useAsyncData(
    'vacancies-' + session.user?.id,
    (_, { signal }) => vacancies.list(filters.value, signal),
    { watch: [filters], dedupe: 'cancel' }
  );
  const selected = ref<Vacancy>();
  const editing = ref(false);
  const logo = ref<File>();
  const removeLogo = ref(false);
  function toggleLogoRemoval() {
    removeLogo.value = !removeLogo.value;
    delete errors.value.logo;
  }
  const detail = ref(false);
  const confirming = ref(false);
  const saving = ref(false);
  const toast = useToast();
  const errors = ref<Record<string, string[]>>({});
  const form = ref(vacancyForm());
  function reset() {
    query.value = '';
    format.value = [];
    kind.value = [];
    page.value = 1;
  }
  function show(job: Vacancy) {
    selected.value = job;
    detail.value = true;
  }
  function edit(job?: Vacancy) {
    selected.value = job;
    warning.value = '';
    logo.value = undefined;
    removeLogo.value = false;
    form.value = vacancyForm(job);
    errors.value = {};
    editing.value = true;
  }
  function confirmRemoval(job: Vacancy) {
    selected.value = job;
    confirming.value = true;
  }
  async function remove() {
    if (!selected.value || saving.value) return;
    saving.value = true;
    try {
      await vacancies.remove(selected.value.id);
      if (request.data.value?.data.length === 1 && page.value > 1) page.value--;
      else await request.refresh();
      toast.add({ title: 'Вакансия удалена', color: 'success' });
    } catch {
      toast.add({ title: 'Не удалось удалить вакансию', color: 'error' });
    } finally {
      saving.value = false;
    }
  }
  async function save() {
    if (saving.value) return;
    errors.value = {};
    if (form.value.url.trim() && !applicationLink(form.value.url)) {
      errors.value.url = ['Укажите ссылку с https:// или http:// без логина и пароля'];
      return;
    }
    saving.value = true;
    try {
      await vacancies.save(form.value, selected.value?.id, logo.value, removeLogo.value);
      editing.value = false;
      const nextTab = form.value.published ? 'published' : 'draft';
      const reload =
        tab.value === nextTab &&
        page.value === 1 &&
        !search.value &&
        !kind.value.length &&
        !format.value.length;
      reset();
      tab.value = nextTab;
      if (reload) await request.refresh();
      toast.add({
        title: form.value.published ? 'Вакансия опубликована' : 'Черновик сохранён',
        color: 'success',
      });
    } catch (e) {
      errors.value = (e as ApiError).data?.errors ?? {};
      toast.add({
        title: Object.keys(errors.value).length
          ? 'Проверьте поля вакансии'
          : 'Не удалось сохранить вакансию',
        color: 'error',
      });
    } finally {
      saving.value = false;
    }
  }
  return {
    manager,
    logo,
    removeLogo,
    toggleLogoRemoval,
    warning,
    suggestSkills,
    query,
    format,
    kind,
    tab,
    page,
    filtered,
    request,
    selected,
    editing,
    detail,
    confirming,
    saving,
    errors,
    form,
    reset,
    show,
    edit,
    confirmRemoval,
    remove,
    save,
  };
}
