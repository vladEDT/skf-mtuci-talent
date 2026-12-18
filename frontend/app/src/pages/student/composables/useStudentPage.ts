import { useSession } from '@/entities/session';
import { students, useCatalogStore } from '@/entities/student';

import { projects } from '../lib/projects';

export function useStudentPage() {
  const session = useSession();

  const fromList = Number(useRoute().query.list);
  const store = useCatalogStore();
  const id = Number(useRoute().params.id);
  const request = useAsyncData('student-' + id, () => students.get(id));

  const skills = computed(() => {
    const student = request.data.value;
    return student ? [...student.skills, ...student.tools] : [];
  });
  const matched = computed(() => store.filters.tags.filter(t => skills.value.includes(t)));
  const experience = computed(() => [
    ...(request.data.value?.projects ?? []),
    ...projects(request.data.value?.experience).map(p => ({ ...p, url: null })),
  ]);
  const competencies = computed(() => [...new Set([...matched.value, ...skills.value])]);
  const achievements = computed(() => {
    const s = request.data.value;
    if (!s) return [];
    const events = (s.events ?? []).map(item => ({
      title: item.title,
      result: item.result,
      diploma: item.diploma,
      kind: item.type === 'contest' ? 'Конкурс' : 'Хакатон',
    }));
    const extra = (s.achievements ?? '')
      .split(/\n+/)
      .map(v => v.trim())
      .filter(Boolean);
    if (!events.length) {
      if (s.hackathon) extra.unshift('Участие в хакатонах');
      if (s.contest) extra.unshift('Участие в конкурсах');
    }
    return [...events, ...extra.map(title => ({ title, result: null, diploma: null, kind: '' }))];
  });
  const formatter = new Intl.DateTimeFormat('ru-RU', { year: 'numeric', month: 'short' });
  function period(value: string) {
    return formatter.format(new Date(value + '-01T12:00:00'));
  }
  return {
    session,
    fromList,
    id,
    request,
    matched,
    competencies,
    achievements,
    experience,
    period,
  };
}
