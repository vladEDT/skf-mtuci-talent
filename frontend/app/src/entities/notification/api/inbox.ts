import type { InboxPage } from '../model/types';

import { api } from '@/shared/api';

const base = '/notifications';
export const inbox = {
  list: (before?: number) => api<InboxPage>(base + (before ? '?before=' + before : '')),
  read: (id?: number) => api(base + (id ? '/' + id : '') + '/read', { method: 'POST' }),
  subscribe: (socket_id: string, channel_name: string) =>
    api<{ auth: string }>(base + '/subscribe', {
      method: 'POST',
      body: { socket_id, channel_name },
    }),
};
