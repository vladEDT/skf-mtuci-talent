import { ref, watch } from 'vue';

export function useCodeInput(code: Ref<string>) {
  const digits = ref<(number | undefined)[]>([]);
  watch(
    () => digits.value.join(''),
    value => {
      code.value = value;
    }
  );
  watch(
    code,
    value => {
      if (value !== digits.value.join('')) digits.value = value.split('').map(Number);
    },
    { immediate: true }
  );

  return { digits };
}
