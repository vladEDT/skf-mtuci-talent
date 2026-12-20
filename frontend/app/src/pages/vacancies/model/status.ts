import type { ApplicationStatus, Decision, MyApplication } from '@/entities/vacancy';

export const stages = {
  submitted: { label: 'Отправлен', icon: 'i-lucide-send', color: 'neutral' },
  reviewing: { label: 'На рассмотрении', icon: 'i-lucide-clock-3', color: 'info' },
  invited: { label: 'Приглашение', icon: 'i-lucide-mail-open', color: 'primary' },
  accepted: { label: 'Принят', icon: 'i-lucide-circle-check', color: 'success' },
  rejected: { label: 'Отказ', icon: 'i-lucide-circle-x', color: 'error' },
} as const satisfies Record<ApplicationStatus, { label: string; icon: string; color: string }>;
export const decisions: Decision[] = ['reviewing', 'invited', 'accepted', 'rejected'];
export const statusOptions = Object.entries(stages).map(([value, { label }]) => ({ value, label }));
export interface ApplicationCardProps {
  item: MyApplication;
}

export interface MessageProps {
  message: string;
  own?: boolean;
}
