import type { ApiError } from '@/shared/api';

import { reactive, watch } from 'vue';

export function useServerErrors<T extends object>(state: T) {
  const errors = reactive<Record<string, string>>({});
  function clear() {
    for (const key of Object.keys(errors)) Reflect.deleteProperty(errors, key);
  }
  function apply(exception: unknown) {
    clear();
    const response = exception as ApiError;
    if (response?.status !== 422) return false;
    for (const [path, messages] of Object.entries(response.data?.errors ?? {})) {
      const key = path.split('.')[0];
      if (key && Object.hasOwn(state, key)) errors[key] = messages[0] || 'Проверьте значение.';
    }
    return Object.keys(errors).length > 0;
  }
  for (const key of Object.keys(state) as Array<keyof T & string>) {
    watch(
      () => state[key],
      () => {
        Reflect.deleteProperty(errors, key);
      },
      { deep: true }
    );
  }
  return { errors, clear, apply };
}
