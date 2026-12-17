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
  const experience = computed(() => projects(request.data.value?.experience));
  return { session, fromList, id, request, matched, experience, skills };
}
