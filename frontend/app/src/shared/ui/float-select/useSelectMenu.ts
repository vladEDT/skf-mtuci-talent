export function useSelectMenu() {
  const open = ref(false);
  const top = ref(8);
  const content = computed(() => ({
    collisionPadding: { top: top.value, right: 8, bottom: 8, left: 8 },
  }));

  watch(open, (visible, _, onCleanup) => {
    if (!visible || !import.meta.client) return;
    top.value = (document.querySelector('header.sticky')?.getBoundingClientRect().bottom ?? 0) + 8;

    function close() {
      open.value = false;
    }

    // Не перехватываем прокрутку внутри списка вариантов.
    window.addEventListener('scroll', close, { passive: true });
    onCleanup(() => window.removeEventListener('scroll', close));
  });

  return { open, content };
}
