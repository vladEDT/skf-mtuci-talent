import type { ExportStudentsProps } from '../model/ExportStudents';

import { students } from '@/entities/student';
import { downloadBlob } from '@/shared/utils/downloadBlob';

export function useExportStudents(props: ExportStudentsProps) {
  const busy = ref(false);
  const toast = useToast();
  async function download() {
    busy.value = true;
    try {
      const filename = (props.title || 'Студенты').replace(/[^\p{L}\p{N} _-]/gu, '').slice(0, 90);
      const file = await students.export(props.ids);
      downloadBlob(file, filename + '.xlsx');
    } catch {
      toast.add({
        title: 'Не удалось выгрузить Excel',
        description: 'Обновите список и повторите попытку.',
        color: 'error',
      });
    } finally {
      busy.value = false;
    }
  }

  return { busy, download };
}
