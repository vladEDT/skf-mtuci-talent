import { useSession } from '../model/useSession';

export function useSessionControls() {
  const session = useSession();
  const failed = ref(false);
  const channel = new BroadcastChannel('mtuci-session');
  channel.onmessage = event => {
    if (event.data === 'logout' && session.user) location.replace('/login');
  };
  onUnmounted(() => channel.close());
  async function logout() {
    try {
      await session.logout();
    } catch {
      failed.value = true;
    }
  }

  return { session, logout, failed };
}
