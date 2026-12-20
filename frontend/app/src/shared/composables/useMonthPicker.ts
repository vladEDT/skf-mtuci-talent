import type { MonthPickerProps } from '../ui/month-picker/types';

import { parseDate } from '@internationalized/date';

const months = ['Янв', 'Фев', 'Мар', 'Апр', 'Май', 'Июн', 'Июл', 'Авг', 'Сен', 'Окт', 'Ноя', 'Дек'];
export function useMonthPicker(props: MonthPickerProps, model: Ref<string>) {
  const { ariaAttrs, color, disabled, highlight, id, emitFormChange } = useFormField({
    id: useId(),
  });
  const open = ref(false);
  const first = computed(() => Number(props.min?.slice(0, 4) || 1900));
  const last = computed(() => Number(props.max.slice(0, 4)));
  const year = ref(last.value);
  const years = computed(() =>
    Array.from({ length: Math.max(1, last.value - first.value + 1) }, (_, i) => last.value - i)
  );
  const date = computed(() => (model.value ? parseDate(model.value + '-01') : undefined));
  const choices = computed(() =>
    months.map((label, i) => {
      const value = year.value + '-' + String(i + 1).padStart(2, '0');
      return { label, value, disabled: value > props.max || value < (props.min || '1900-01') };
    })
  );
  watch(open, visible => {
    if (visible)
      year.value = Math.max(first.value, Math.min(last.value, date.value?.year ?? last.value));
  });
  watch(
    () => props.min,
    () => {
      if (model.value) emitFormChange();
    }
  );
  function select(value: string) {
    model.value = value;
    open.value = false;
    emitFormChange();
  }
  return {
    ariaAttrs,
    color,
    disabled,
    highlight,
    id,
    open,
    year,
    years,
    date,
    choices,
    select,
    first,
    last,
  };
}
