import { useSession } from '@/entities/session';
import { configureApi } from '@/shared/api';

export default defineNuxtPlugin(() => {
  const session = useSession();
  configureApi({
    token: session.getValidAccessToken,
    renew: session.refresh,
    unauthorized() {
      session.clearSession();
      if (location.pathname !== '/login') location.replace('/login');
    },
  });
});
