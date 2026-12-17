export type SuggestionLoader = (query: string) => Promise<string[]>;
export interface AutocompleteOptions {
  multiple?: boolean;
  maxlength: number;
  load: SuggestionLoader;
}
export type AutocompleteKeyEvent = Pick<KeyboardEvent, 'key' | 'isComposing' | 'preventDefault'>;
