import { inbox } from '@/entities/notification';
import { useSession } from '@/entities/session';

export function useInboxSocket(refresh: () => void) {
  const session = useSession();
  const online = ref(false);
  watch(
    () => session.user?.id,
    async (id, _, cleanup) => {
      if (!id) return;
      let disposed = false;
      let disconnect: (() => void) | undefined;
      cleanup(() => {
        disposed = true;
        online.value = false;
        disconnect?.();
      });
      try {
        const { default: Pusher } = await import('pusher-js');
        if (disposed) return;
        const port = import.meta.dev ? 8081 : Number(location.port || 80);
        const socket = new Pusher('talent', {
          cluster: 'local',
          wsHost: location.hostname,
          wsPort: port,
          wssPort: Number(location.port || 443),
          forceTLS: location.protocol === 'https:',
          enabledTransports: ['ws', 'wss'],
          disableStats: true,
          channelAuthorization: {
            transport: 'ajax',
            customHandler: ({ socketId, channelName }, callback) => {
              inbox
                .subscribe(socketId, channelName)
                .then(data => callback(null, data))
                .catch(() => callback(new Error('Нет доступа к уведомлениям'), null));
            },
          },
        });
        disconnect = () => socket.disconnect();
        socket.connection.bind('state_change', () => {
          online.value = false;
        });
        const channel = socket.subscribe('private-inbox.' + id);
        channel.bind('pusher:subscription_succeeded', () => {
          online.value = true;
          refresh();
        });
        channel.bind('inbox.changed', refresh);
      } catch {
        online.value = false;
      }
    },
    { immediate: true }
  );
  return online;
}
