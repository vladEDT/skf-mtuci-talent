import type { Details, Shortlist } from '../model/types';

import { api } from '@/shared/api';

const base = '/shortlists';
export const shortlists = {
  list: async (q = '') =>
    (await api<{ data: Shortlist[] }>(base + '?' + new URLSearchParams({ q }))).data,
  create: (details: Details, ids: number[]) =>
    api<{ data: Shortlist }>(base, { method: 'POST', body: { ...details, ids } }),
  append: (id: number, ids: number[]) =>
    api<{ data: Shortlist }>(base + '/' + id + '/students', { method: 'POST', body: { ids } }),
  remove: (id: number, student: number) =>
    api(base + '/' + id + '/students/' + student, { method: 'DELETE' }),
  rename: (id: number, details: Details) =>
    api<{ data: Shortlist }>(base + '/' + id, { method: 'PATCH', body: details }),
  destroy: (id: number) => api(base + '/' + id, { method: 'DELETE' }),
};
