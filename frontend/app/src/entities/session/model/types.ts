export interface Account {
  email: string;
  role: 'staff' | 'student';
  profile_id: number | null;
  archived: boolean;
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
