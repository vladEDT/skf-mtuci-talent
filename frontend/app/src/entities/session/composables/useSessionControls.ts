import { useSession } from '../model/useSession';

export function useSessionSync() {
  const session = useSession();

  const channel = new BroadcastChannel('mtuci-session');
  channel.onmessage = event => {
    if (event.data === 'logout' && session.user) location.replace('/login');
  };
  onUnmounted(() => channel.close());
  return session;
}

export function useSessionControls() {
  const session = useSession();
  const failed = ref(false);
  const leaving = ref(false);
  const confirming = ref(false);
  async function logout() {
    if (leaving.value) return;
    failed.value = false;
    leaving.value = true;
    try {
      await session.logout();
    } catch {
      failed.value = true;
      leaving.value = false;
    }
  }

  return { confirming, leaving, logout, failed };
}
