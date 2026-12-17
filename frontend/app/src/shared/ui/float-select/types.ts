export interface FloatSelectProps {
  label: string;
  items: SelectOption[];
  clearable?: boolean;
  disabled?: boolean;
}

export interface SelectOption {
  label: string;
  value: string;
}
