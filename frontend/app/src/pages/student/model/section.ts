export interface SectionProps {
  title: string;
  icon: string;
  count: number;
  layout?: 'projects' | 'achievements';
  detail?: string;
  alwaysVisible?: boolean;
}
