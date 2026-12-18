import type { AutocompleteOptions } from '../../composables/types';

export interface FloatAutocompleteProps extends AutocompleteOptions {
  label: string;
  required?: boolean;
}

export interface FloatAutocompleteEmits {
  warning: [message: string];
}
