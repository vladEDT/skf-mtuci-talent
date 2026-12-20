export interface ProfileAccess {
  profile_id: number | null;
  archived: boolean;
  profile_status: 'pending' | 'approved' | 'rejected' | null;
  profile_reason: string | null;
}
export interface Account extends ProfileAccess {
  id: number;
  first_name: string | null;
  last_name: string | null;
  position: string | null;
  department: string | null;
  avatar: string | null;
  name: string | null;
  has_password: boolean;
  email: string;
  role: 'staff' | 'student';
  can_moderate: boolean;
  can_manage_vacancies: boolean;
  show_vacancies: boolean;
}
export interface Tokens {
  access_token: string;
  refresh_token: string;
  expires_in: number;
  refresh_expires_in: number;
}
export interface AccessToken {
  value: string;
  expiresAt: number;
}

export interface SignInResult {
  user: Account;
  tokens: Tokens;
}
export interface PasswordReset {
  email: string;
  code: string;
  password: string;
  password_confirmation: string;
}
