import type {
  ApplicationList,
  CandidateList,
  Decision,
  MyApplications,
  VacancyFields,
  VacancyFilters,
  VacancyList,
} from '../model/types';

import { api, filterParams } from '@/shared/api';

const endpoint = '/vacancies';
export const vacancies = {
  candidates: (id: number, page: number, signal: AbortSignal) =>
    api<CandidateList>(endpoint + '/' + id + '/candidates?page=' + page, { signal }),
  mine: (page: number, status: string[], application: string, signal: AbortSignal) => {
    const params = new URLSearchParams({ page: String(page) });
    if (application) params.set('application', application);
    else for (const value of status) params.append('status[]', value);
    return api<MyApplications>(endpoint + '/applications/mine?' + params, { signal });
  },
  decide: (id: number, application: number, revision: number, status: Decision, reason: string) =>
    api(endpoint + '/' + id + '/applications/' + application, {
      method: 'PATCH',
      body: { revision, status, rejection_reason: status === 'rejected' ? reason.trim() : null },
    }),
  apply: (id: number, message: string) =>
    api('/vacancies/' + id + '/applications', { method: 'POST', body: { message } }),
  applications: (id: number, page: number, signal: AbortSignal) =>
    api<ApplicationList>('/vacancies/' + id + '/applications?page=' + page, { signal }),
  list: (filters: VacancyFilters, signal: AbortSignal) =>
    api<VacancyList>(endpoint + '?' + filterParams({ ...filters }), { signal }),
  save: (fields: VacancyFields, id?: number, logo?: File, removeLogo = false) => {
    const body = new FormData();
    for (const [key, value] of Object.entries(fields)) {
      body.set(key, typeof value === 'boolean' ? String(Number(value)) : String(value));
    }
    if (id) body.set('_method', 'PUT');
    if (logo) body.set('logo', logo);
    else if (removeLogo) body.set('remove_logo', '1');
    return api(endpoint + (id ? '/' + id : ''), { method: 'POST', body });
  },
  remove: (id: number) => api(endpoint + '/' + id, { method: 'DELETE' }),
};
