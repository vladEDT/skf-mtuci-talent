export interface Project {
  title: string;
  url?: string | null;
  description?: string | null;
}
export interface Job {
  company: string;
  position: string;
  start: string;
  end?: string | null;
}
export interface Activity {
  diploma?: string | null;
  diploma_name?: string | null;
  title: string;
  type: 'hackathon' | 'contest';
  result?: string | null;
}
export type ReviewStatus = 'pending' | 'rejected';
export type ModerationStatus = ReviewStatus | 'approved';
export interface ReviewQueue {
  data: Pick<
    Student,
    'id' | 'name' | 'program' | 'study_group' | 'course' | 'avatar' | 'moderation_status'
  >[];
  total: number;
  per_page: number;
}
export type JobStatus = 'active' | 'internship' | 'open' | 'closed';
export interface Student {
  job_status: JobStatus | null;
  moderation_status: ModerationStatus;
  moderation_reason: string | null;
  revision: number;
  projects: Project[] | null;
  jobs: Job[] | null;
  events: Activity[] | null;
  avatar: string | null;
  resume_name: string | null;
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
  job_status: string[];
  sort: string;
  activity: string[];
  q: string;
  tags: string[];
  course: string[];
  study_group: string[];
  program: string[];
}

export interface CatalogResult {
  data: Student[];
  facets?: Facets;
}

export type DirectoryKind = 'skills' | 'tools' | 'interests' | 'study_group' | 'program';
