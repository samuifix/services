'use client';

import Link from 'next/link';
import { useState } from 'react';
import { useRouter, useSearchParams } from 'next/navigation';

const DEMO = {
  username: 'partner_demo',
  password: 'Demo123!',
  note: 'Partner demo account for testing.',
} as const;

const AUTH_TOKEN_KEY = 'auth_token';
const AUTH_USER_KEY = 'auth_user';

export default function LoginPage() {
  const router = useRouter();
  const searchParams = useSearchParams();
  const redirectParam = searchParams.get('redirect');
  const isPartnerLogin = redirectParam?.startsWith('/affiliate-program') || redirectParam === '/partner';
  const [username, setUsername] = useState('');
  const [password, setPassword] = useState('');
  const [remember, setRemember] = useState(false);
  const [loginAsPartner, setLoginAsPartner] = useState(isPartnerLogin);
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(false);
  const sendAsPartner = isPartnerLogin || loginAsPartner;

  const fillDemo = () => {
    setUsername(DEMO.username);
    setPassword(DEMO.password);
    setError('');
  };

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setError('');
    if (!username.trim()) {
      setError('Username or email is required.');
      return;
    }
    if (!password) {
      setError('Password is required.');
      return;
    }
    setLoading(true);
    try {
      const res = await fetch('/api/login', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({
          email: username.trim(),
          password,
          user_type: sendAsPartner ? 0 : 1,
        }),
      });
      const data = await res.json().catch(() => ({}));

      if (!res.ok) {
        const msg = data?.message ?? data?.msg ?? 'Login failed.';
        setError(msg);
        setLoading(false);
        return;
      }

      const token = data?.data?.token ?? data?.token;
      const user = data?.data?.users ?? data?.users;
      if (token) {
        if (typeof window !== 'undefined') {
          localStorage.setItem(AUTH_TOKEN_KEY, token);
          if (user) localStorage.setItem(AUTH_USER_KEY, JSON.stringify(user));
        }
        const isPartner = user?.user_type === 0;
        const redirectTo = isPartner
          ? '/affiliate-program/dashboard'
          : (redirectParam || '/');
        router.push(redirectTo);
        return;
      }
      setError('Invalid response from server.');
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Something went wrong.');
    }
    setLoading(false);
  };

  return (
    <div className="min-h-[calc(100vh-12rem)] flex items-center justify-center py-12 px-4 bg-gradient-to-br from-slate-50 via-sky-50/40 to-slate-50">
      <div className="w-full max-w-[420px]">
        <div className="bg-white rounded-2xl shadow-xl shadow-slate-200/60 border border-slate-100 p-8 md:p-10 focus-within:ring-2 focus-within:ring-primary-500/20 focus-within:border-primary-400">
          <div className="text-center mb-8">
            <div className="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-primary-100 text-primary-600 mb-5">
              <svg className="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden>
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
              </svg>
            </div>
            <h1 className="text-xl md:text-2xl font-bold text-slate-900 tracking-tight">
              Partner & user login
            </h1>
            <p className="text-slate-500 text-sm mt-1">Sign in with your username or email</p>
          </div>

          <form onSubmit={handleSubmit} className="space-y-5">
            {error && (
              <div className="rounded-xl bg-red-50 border border-red-100 text-red-700 text-sm px-4 py-3">
                {error}
              </div>
            )}
            <div>
              <label htmlFor="username" className="block text-sm font-medium text-slate-700 mb-1.5">
                Username or email
              </label>
              <input
                id="username"
                type="text"
                autoComplete="username"
                value={username}
                onChange={(e) => setUsername(e.target.value)}
                className="w-full h-12 px-4 rounded-xl border border-slate-200 bg-white text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 transition"
                placeholder="Username or email"
                disabled={loading}
              />
            </div>
            <div>
              <label htmlFor="password" className="block text-sm font-medium text-slate-700 mb-1.5">
                Password
              </label>
              <input
                id="password"
                type="password"
                autoComplete="current-password"
                value={password}
                onChange={(e) => setPassword(e.target.value)}
                className="w-full h-12 px-4 rounded-xl border border-slate-200 bg-white text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 transition"
                placeholder="Password"
                disabled={loading}
              />
            </div>
            <div className="flex flex-col gap-2">
              <div className="flex items-center">
                <input
                  id="remember"
                  type="checkbox"
                  checked={remember}
                  onChange={(e) => setRemember(e.target.checked)}
                  className="h-4 w-4 rounded border-slate-300 text-primary-600 focus:ring-primary-500"
                  disabled={loading}
                />
                <label htmlFor="remember" className="ml-2 text-sm text-slate-600">
                  Remember me
                </label>
              </div>
              <div className="flex items-center">
                <input
                  id="login-as-partner"
                  type="checkbox"
                  checked={loginAsPartner}
                  onChange={(e) => setLoginAsPartner(e.target.checked)}
                  className="h-4 w-4 rounded border-slate-300 text-primary-600 focus:ring-primary-500"
                  disabled={loading}
                />
                <label htmlFor="login-as-partner" className="ml-2 text-sm text-slate-600">
                  I&apos;m a partner (affiliate)
                </label>
              </div>
            </div>
            <button
              type="submit"
              disabled={loading}
              className="w-full h-12 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-semibold shadow-lg shadow-primary-500/25 hover:shadow-primary-500/30 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 disabled:opacity-70 disabled:cursor-not-allowed transition"
            >
              {loading ? 'Signing in…' : 'Sign in'}
            </button>
          </form>

          <div className="mt-6 pt-6 border-t border-slate-100">
            <p className="text-xs text-slate-500 mb-2">Demo (testing only)</p>
            <button
              type="button"
              onClick={fillDemo}
              className="text-sm text-primary-600 hover:text-primary-700 font-medium"
            >
              Use demo: {DEMO.username} / {DEMO.password}
            </button>
          </div>
        </div>

        <p className="text-center text-sm text-slate-500 mt-6">
          Don&apos;t have an account?{' '}
          <Link href="/contact" className="text-primary-600 font-medium hover:underline">
            Contact us
          </Link>
          {' · '}
          <Link href="/partner" className="text-primary-600 font-medium hover:underline">
            Partner area
          </Link>
        </p>
        <p className="text-center mt-4">
          <Link href="/" className="text-slate-500 hover:text-slate-700 text-sm">
            ← Back to home
          </Link>
        </p>
      </div>
    </div>
  );
}
