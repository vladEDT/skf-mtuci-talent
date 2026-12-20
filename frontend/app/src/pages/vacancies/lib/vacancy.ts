import type { Vacancy, VacancyFields } from '@/entities/vacancy';

export function vacancyForm(job?: Vacancy): VacancyFields {
  return {
    skill_names: job?.required_skills.join(', ') ?? '',
    title: job?.title ?? '',
    company: job?.company ?? '',
    city: job?.city ?? '',
    salary: job?.salary ?? '',
    format: job?.format ?? 'hybrid',
    kind: job?.kind ?? 'internship',
    description: job?.description ?? '',
    url: job?.url ?? '',
    published: !!job?.published_at,
    visible_to_students: job?.visible_to_students ?? true,
  };
}
export function applicationLink(url: string) {
  try {
    const link = new URL(url.trim());
    return /^https?:\/\//i.test(url.trim()) && !link.username && !link.password && !!link.hostname;
  } catch {
    return false;
  }
}
export function publishedLabel(job: Vacancy) {
  return job.published_at
    ? new Intl.DateTimeFormat('ru-RU', {
        day: 'numeric',
        month: 'short',
        timeZone: 'Europe/Moscow',
      }).format(new Date(job.published_at))
    : 'Черновик';
}
