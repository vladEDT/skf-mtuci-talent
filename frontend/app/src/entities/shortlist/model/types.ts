export interface Details {
  company: string;
  title: string;
}
export interface Shortlist extends Details {
  id: number;
  updated_at: string;
  students: ShortlistStudent[];
}
export interface ShortlistStudent {
  id: number;
  name: string;
  course: number;
  study_group: string;
  program: string;
  skills: string[];
}

export interface Recipient {
  id: number;
  first_name: string | null;
  last_name: string | null;
  email: string;
}
export interface SharedList {
  data: Shortlist;
  copy_id: number | null;
}
