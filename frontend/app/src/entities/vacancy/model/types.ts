export interface VacancyFields {
  title: string;
  company: string;
  city: string;
  salary: string;
  description: string;
  url: string;
  format: string;
  kind: string;
  skill_names: string;
  published: boolean;
  visible_to_students: boolean;
}
export interface Vacancy extends Omit<
  VacancyFields,
  'skill_names' | 'published' | 'city' | 'salary' | 'url'
> {
  id: number;
  url: string | null;
  logo: string | null;
  required_skills: string[];
  match?: SkillMatch | null;
  applied?: boolean;
  applications_count?: number;
  city: string | null;
  salary: string | null;
  published_at: string | null;
}
export interface VacancyList {
  data: Vacancy[];
  can_apply: boolean;
  show_vacancies: boolean;
  total: number;
}
export interface VacancyFilters {
  recommended: string;
  q: string;
  format: string[];
  kind: string[];
  status: string;
  page: string;
}

export type ApplicationStatus = 'submitted' | 'reviewing' | 'invited' | 'accepted' | 'rejected';
export type Decision = Exclude<ApplicationStatus, 'submitted'>;
export interface MyApplication {
  logo: string | null;
  id: number;
  job_title: string;
  company: string;
  message: string | null;
  status: ApplicationStatus;
  rejection_reason: string | null;
  created_at: string;
  updated_at: string;
}
export interface MyApplications {
  data: MyApplication[];
  total: number;
}
export type Applicant = ApplicationList['data'][number];
export interface ApplicationList {
  vacancy: Pick<Vacancy, 'id' | 'title' | 'company' | 'published_at'>;
  data: {
    id: number;
    message: string | null;
    created_at: string;
    revision: number;
    status: ApplicationStatus;
    rejection_reason: string | null;
    student: {
      id: number;
      name: string;
      avatar: string | null;
      course: number;
      study_group: string;
      program: string;
      skills: string[] | null;
    };
  }[];
  total: number;
}

export interface SkillMatch {
  percent: number;
  matched: string[];
  missing: string[];
}
export interface CandidateList {
  vacancy: Pick<Vacancy, 'id' | 'company' | 'title'> & { required_skills: string[] | null };
  total: number;
  data: {
    id: number;
    name: string;
    avatar: string | null;
    study_group: string;
    course: number;
    program: string;
    job_status: string | null;
    match: SkillMatch;
  }[];
}
