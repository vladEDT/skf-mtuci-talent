import type { CatalogResult, DirectoryKind, Filters, Student } from '../model/types';

import { api } from '@/shared/api';

export const students = {
  diploma: (id: number, uuid: string) =>
    api<Blob>('/students/' + id + '/diplomas/' + uuid, { responseType: 'blob' }),
  resume: (id: number, download: boolean) =>
    api<Blob>('/students/' + id + '/resume' + (download ? '?download=1' : ''), {
      responseType: 'blob',
    }),
  export: (ids: number[]) =>
    api<Blob>('/students/export', { method: 'POST', body: { ids }, responseType: 'blob' }),
  suggest: async (kind: DirectoryKind, q: string) =>
    (await api<{ data: string[] }>('/students/directory?' + new URLSearchParams({ kind, q }))).data,
  list: async (filters: Filters, ids?: number[], facets = false) => {
    const { tags, ...fields } = filters;
    const query = new URLSearchParams();
    for (const [key, value] of Object.entries(fields)) if (value) query.set(key, value);
    tags.forEach(t => query.append('tags[]', t));
    if (facets) query.set('facets', '1');
    if (ids)
      return api<CatalogResult>('/students/search', {
        method: 'POST',
        body: { ...Object.fromEntries(query), tags, ids },
      });
    return api<CatalogResult>('/students?' + query);
  },
  get: async (id: number) => (await api<{ data: Student }>('/students/' + id)).data,
  save: async (id: number, body: FormData) => {
    if (id) body.set('_method', 'PUT');
    return (
      await api<{ data: Student }>(id ? '/students/' + id : '/students', { method: 'POST', body })
    ).data;
  },
};
