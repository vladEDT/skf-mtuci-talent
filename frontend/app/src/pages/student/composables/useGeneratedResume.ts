import { students } from '@/entities/student';
import { downloadBlob } from '@/shared/utils/downloadBlob';

export function useGeneratedResume() {
  const contact = ref(false);
  const generating = ref(false);
  const toast = useToast();
  async function generate() {
    if (generating.value) return;
    generating.value = true;
    try {
      downloadBlob(await students.generatedResume(contact.value), 'Резюме.pdf');
    } catch {
      toast.add({ title: 'Не удалось сформировать PDF. Попробуйте позже.', color: 'error' });
    } finally {
      generating.value = false;
    }
  }
  return { generating, contact, generate };
}
