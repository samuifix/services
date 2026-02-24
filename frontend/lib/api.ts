/**
 * Laravel API client สำหรับ Next.js
 * Base URL มาจาก .env.local → NEXT_PUBLIC_API_URL
 */

/**
 * ในเบราว์เซอร์ใช้ /api (proxy ของ Next.js) เพื่อหลีกเลี่ยง CORS
 * ในเซิร์ฟเวอร์เรียก Laravel โดยตรงได้
 */
const getBaseUrl = () => {
  if (typeof window !== 'undefined') {
    return '/api';
  }
  return process.env.NEXT_PUBLIC_API_URL || 'http://services.test/api/v1';
};

export type ApiResponse<T = unknown> = {
  success?: boolean;
  error?: boolean;
  message?: string;
  data?: T;
} & T;

export async function api<T = unknown>(
  path: string,
  options: RequestInit = {}
): Promise<ApiResponse<T>> {
  const base = getBaseUrl().replace(/\/$/, '');
  const url = path.startsWith('http') ? path : `${base}/${path.replace(/^\//, '')}`;

  const headers: HeadersInit = {
    'Content-Type': 'application/json',
    Accept: 'application/json',
    ...(options.headers as object),
  };

  const res = await fetch(url, { ...options, headers });
  const data = await res.json().catch(() => ({}));

  if (!res.ok) {
    throw new Error(data?.message || data?.msg || res.statusText || 'API Error');
  }

  return data as ApiResponse<T>;
}

/** ใช้เมื่อต้องส่ง token (ล็อกอินแล้ว) */
export function apiWithToken(token: string) {
  return <T = unknown>(path: string, options: RequestInit = {}) => {
    const headers = {
      ...(options.headers as object),
      Authorization: `Bearer ${token}`,
    };
    return api<T>(path, { ...options, headers });
  };
}
