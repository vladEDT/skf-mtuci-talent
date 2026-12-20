import type { Dashboard, Days } from '../model/dashboard';
import type {
  CatalogResult,
  DirectoryKind,
  Filters,
  ReviewQueue,
  ReviewStatus,
  Student,
} from '../model/types';

import { api, filterParams } from '@/shared/api';

const profilePath = (id: number, review = false) =>
  (review ? '/students/moderation/' : '/students/') + id;
export const students = {
  dashboard: (days: Days) => api<{ data: Dashboard | null }>('/students/dashboard?days=' + days),
  setJobStatus: (job_status: string) =>
    api('/students/job-status', { method: 'PATCH', body: { job_status } }),
  queue: (status: ReviewStatus, page: number) =>
    api<ReviewQueue>('/students/moderation?' + new URLSearchParams({ status, page: String(page) })),
  decide: (student: Student, status: 'approved' | 'rejected', reason?: string) =>
    api(profilePath(student.id, true), {
      method: 'POST',
      body: { revision: student.revision, status, reason },
    }),
  diploma: (id: number, uuid: string, review = false) =>
    api<Blob>(profilePath(id, review) + '/diplomas/' + uuid, { responseType: 'blob' }),
  generatedResume: (contact: boolean) =>
    api<Blob>('/students/resume.pdf?contact=' + (contact ? '1' : '0'), { responseType: 'blob' }),
  resume: (id: number, download: boolean, review = false) =>
    api<Blob>(profilePath(id, review) + '/resume' + (download ? '?download=1' : ''), {
      responseType: 'blob',
    }),
  export: (ids: number[]) =>
    api<Blob>('/students/export', { method: 'POST', body: { ids }, responseType: 'blob' }),
  suggest: async (kind: DirectoryKind, q: string) =>
    (await api<{ data: string[] }>('/students/directory?' + new URLSearchParams({ kind, q }))).data,
  list: async (filters: Filters, ids?: number[], facets = false) => {
    const fields = { ...filters, ...(facets ? { facets: '1' } : {}) };
    if (ids)
      return api<CatalogResult>('/students/search', {
        method: 'POST',
        body: { ...Object.fromEntries(Object.entries(fields).filter(([, v]) => v.length)), ids },
      });
    const query = filterParams(fields);
    return api<CatalogResult>('/students?' + query);
  },
  get: async (id: number, review = false) =>
    (await api<{ data: Student }>(profilePath(id, review))).data,
  save: async (id: number, body: FormData) => {
    if (id) body.set('_method', 'PUT');
    return (
      await api<{ data: Student }>(id ? '/students/' + id : '/students', { method: 'POST', body })
    ).data;
  },
};
