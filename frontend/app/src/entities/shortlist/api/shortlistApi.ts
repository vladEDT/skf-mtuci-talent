import type { Details, Recipient, SharedList, Shortlist } from '../model/types';

import { api } from '@/shared/api';

const base = '/shortlists';
export const shortlists = {
  recipients: async (q: string) =>
    (await api<{ data: Recipient[] }>(base + '/recipients?' + new URLSearchParams({ q }))).data,
  share: (id: number, recipient_id: number) =>
    api(base + '/' + id + '/share', { method: 'POST', body: { recipient_id } }),
  shared: (id: number) => api<SharedList>(base + '/shared/' + id),
  copy: async (id: number) =>
    (await api<{ data: Shortlist }>(base + '/shared/' + id + '/copy', { method: 'POST' })).data,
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
