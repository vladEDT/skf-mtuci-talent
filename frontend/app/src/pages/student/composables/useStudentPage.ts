import { useSession } from '@/entities/session';
import { skillCoverage, students, useCatalogStore } from '@/entities/student';

import { projects } from '../lib/projects';

export function useStudentPage(review = false) {
  const session = useSession();

  const route = useRoute();
  const shared = Number(route.query.shared);
  const fromList = Number(route.query.list);
  const store = useCatalogStore();
  const id = Number(route.params.id);
  const backToQueue = {
    path: '/moderation',
    query: { status: route.query.status, page: route.query.page },
  };
  const request = useAsyncData((review ? 'review-' : 'student-') + id, () =>
    students.get(id, review)
  );
  const labels = { approved: 'Подтверждён', pending: 'На модерации', rejected: 'Отклонён' };
  const badges = {
    approved: { icon: 'i-lucide-badge-check', style: 'text-emerald-200' },
    pending: { icon: 'i-lucide-clock-3', style: 'text-amber-200' },
    rejected: { icon: 'i-lucide-circle-x', style: 'text-rose-200' },
  } as const;
  const explanation = computed(() => {
    const profile = request.data.value;
    if (!profile) return '';
    if (profile.moderation_status === 'approved') return 'Профиль доступен сотрудникам в каталоге.';
    if (profile.moderation_status === 'pending')
      return review
        ? 'Сверьте данные с резюме и приложенными документами.'
        : 'Профиль скрыт из каталога до завершения проверки.';
    return [
      profile.moderation_reason,
      review ? '' : 'Исправьте анкету и сохраните её для повторной проверки.',
    ]
      .filter(Boolean)
      .join(' ');
  });

  const skills = computed(() => {
    const student = request.data.value;
    return student ? [...student.skills, ...student.tools] : [];
  });
  const coverage = computed(() =>
    skillCoverage(review || !session.staff ? [] : store.filters.tags, skills.value)
  );
  const matched = computed(() => coverage.value.matched);
  const experience = computed(() => [
    ...(request.data.value?.projects ?? []).map(project => ({
      ...project,
      url: project.url && /^https?:\/\//i.test(project.url) ? project.url : null,
    })),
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
    backToQueue,
    labels,
    badges,
    explanation,
    session,
    shared,
    fromList,
    id,
    request,
    matched,
    coverage,
    competencies,
    achievements,
    experience,
    period,
  };
}
