import type { StudentDocumentProps } from '../model/StudentDocument';

import { students } from '@/entities/student';
import { downloadBlob } from '@/shared/utils/downloadBlob';

export function useStudentDocument(props: StudentDocumentProps) {
  const preview = ref('');
  const image = ref(false);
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
      const file = props.diploma
        ? await students.diploma(props.id, props.diploma, props.review)
        : await students.resume(props.id, download, props.review);
      image.value = file.type.startsWith('image/');
      if (download) downloadBlob(file, 'Резюме-' + props.id + '.pdf');
      else preview.value = URL.createObjectURL(file);
    } catch {
      toast.add({
        title: props.diploma ? 'Диплом недоступен' : 'Резюме недоступно',
        color: 'error',
      });
    } finally {
      busy.value = false;
    }
  }

  return { preview, image, busy, open, close };
}
