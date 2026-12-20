import type { ProfileAccess } from '@/entities/session';

export interface Notice {
  id: number;
  kind: 'application_status' | 'application' | 'moderation' | 'password' | 'email' | 'shortlist';
  title: string;
  body: string;
  path: string | null;
  read_at: string | null;
  created_at: string;
}
export interface InboxPage {
  data: Notice[];
  unread: number;
  permissions: ProfileAccess & {
    show_vacancies: boolean;
    can_moderate: boolean;
    can_manage_vacancies: boolean;
  };
  more: boolean;
}
