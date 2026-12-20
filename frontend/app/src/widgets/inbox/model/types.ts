import type { useInbox } from '../composables/useInbox';

export interface InboxProps {
  inbox: ReturnType<typeof useInbox>;
  mobile?: boolean;
}
