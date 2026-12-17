import type { ApiError, Auth, Options } from './types';

let auth: Auth;
export function configureApi(value: Auth) {
  auth = value;
}
export function unauthorized(error: unknown) {
  return (error as ApiError)?.status === 401;
}
export const publicApi = $fetch.create({
  baseURL: '/api/v1',
  headers: { Accept: 'application/json' },
  retry: 0,
});
export async function api<T = unknown>(path: string, options: Options = {}): Promise<T> {
  const call = async (token: string) => {
    const { body, ...rest } = options;
    return (await publicApi(path, {
      ...rest,
      body: body as FormData | Record<string, unknown> | undefined,
      headers: { Authorization: 'Bearer ' + token },
    })) as T;
  };
  try {
    if (!auth.token()) await auth.renew();
    const token = auth.token();
    if (!token) throw Object.assign(new Error('Unauthorized'), { status: 401 });
    try {
      return await call(token);
    } catch (error) {
      if (!unauthorized(error)) throw error;
      if (auth.token() === token || !auth.token()) await auth.renew();
      const renewed = auth.token();
      if (!renewed) throw error;
      return await call(renewed);
    }
  } catch (error) {
    if (unauthorized(error)) auth.unauthorized();
    throw error;
  }
}
