import type { ResumeActionsProps } from '../model/ResumeActions';

import { students } from '@/entities/student';
import { downloadBlob } from '@/shared/utils/downloadBlob';

export function useResumeActions(props: ResumeActionsProps) {
  const preview = ref('');
  const busy = ref(false);
  const toast = useToast();
  function close() {
    if (preview.value) URL.revokeObjectURL(preview.value);
    preview.value = '';
  }
  onBeforeUnmount(close);
  async function open(download = false) {
    busy.value = true;
    try {
      const file = await students.resume(props.id, download);
      if (download) downloadBlob(file, 'Резюме-' + props.id + '.pdf');
      else preview.value = URL.createObjectURL(file);
    } catch {
      toast.add({ title: 'Резюме недоступно', color: 'error' });
    } finally {
      busy.value = false;
    }
  }

  return { preview, busy, open, close };
}
