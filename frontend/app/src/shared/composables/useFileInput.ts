export function useFileInput() {
  const name = ref('');
  function update(e: Event) {
    name.value = (e.target as HTMLInputElement).files?.[0]?.name ?? '';
  }

  return { name, update };
}
