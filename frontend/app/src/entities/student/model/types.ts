export interface Student {
  id: number;
  owner_email: string | null;
  archived: boolean;
  experience_months: number | null;
  hackathon: boolean;
  contest: boolean;
  name: string;
  study_group: string;
  course: number;
  program: string;
  skills: string[];
  tools: string[];
  interests: string | null;
  experience: string | null;
  achievements: string | null;
  download_allowed: boolean;
  resume_url: string | null;
}
export interface Facets {
  course: number[];
  study_group: string[];
  program: string[];
  tags: string[];
}
export interface Filters {
  sort: string;
  activity: string;
  q: string;
  tags: string[];
  course: string;
  study_group: string;
  program: string;
}

export interface CatalogResult {
  data: Student[];
  facets?: Facets;
}

export type DirectoryKind = 'skills' | 'tools' | 'interests' | 'study_group' | 'program';
