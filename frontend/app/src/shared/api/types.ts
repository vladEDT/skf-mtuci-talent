export type Options = {
  method?: 'POST' | 'PUT' | 'PATCH' | 'DELETE' | 'GET';
  body?: object;
  responseType?: 'blob';
  signal?: AbortSignal;
};
export type Auth = {
  token: () => string | null;
  renew: () => Promise<void>;
  unauthorized: () => void;
};

export interface ApiError {
  status?: number;
  data?: { errors?: Record<string, string[]> };
}
