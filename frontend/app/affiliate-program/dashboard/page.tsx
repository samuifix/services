'use client';

import { useEffect, useState } from 'react';
import Link from 'next/link';

const AUTH_TOKEN_KEY = 'auth_token';
const AUTH_USER_KEY = 'auth_user';

type AffiliateProfile = { referral_code: string; referral_path: string };

export default function AffiliateDashboardPage() {
  const [mounted, setMounted] = useState(false);
  const [user, setUser] = useState<{ username?: string; email?: string } | null>(null);
  const [affiliate, setAffiliate] = useState<AffiliateProfile | null>(null);
  const [affiliateError, setAffiliateError] = useState<string | null>(null);

  useEffect(() => {
    setMounted(true);
    const token = typeof window !== 'undefined' ? localStorage.getItem(AUTH_TOKEN_KEY) : null;
    if (!token) {
      window.location.href = '/login?redirect=' + encodeURIComponent('/affiliate-program/dashboard');
      return;
    }
    try {
      const raw = localStorage.getItem(AUTH_USER_KEY);
      if (raw) setUser(JSON.parse(raw));
    } catch {
      setUser(null);
    }
    fetch('/api/user/affiliate-profile', {
      headers: { Authorization: `Bearer ${token}`, Accept: 'application/json' },
    })
      .then((res) => res.json())
      .then((data) => {
        const code = data?.data?.referral_code ?? data?.referral_code;
        const path = data?.data?.referral_path ?? data?.referral_path;
        if (code && path) setAffiliate({ referral_code: code, referral_path: path });
        else setAffiliateError('Could not load referral link.');
      })
      .catch(() => setAffiliateError('Could not load referral link.'));
  }, []);

  if (!mounted) {
    return (
      <div className="container-page py-12">
        <div className="animate-pulse rounded-xl bg-slate-100 h-12 w-48 mb-6" />
        <div className="animate-pulse rounded-xl bg-slate-100 h-64 w-full" />
      </div>
    );
  }

  return (
    <div className="container-page py-12 md:py-16">
      <nav className="text-sm text-slate-500 mb-6" aria-label="Breadcrumb">
        <Link href="/" className="hover:text-primary-600">Home</Link>
        <span className="mx-2">/</span>
        <Link href="/affiliate-program" className="hover:text-primary-600">Affiliate Program</Link>
        <span className="mx-2">/</span>
        <span className="text-slate-700 font-medium">Dashboard</span>
      </nav>

      <div className="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
          <h1 className="text-2xl md:text-3xl font-bold text-slate-900">Affiliate Dashboard</h1>
          {user?.username || user?.email ? (
            <p className="text-slate-600 mt-1">Welcome back, {user.username || user.email}</p>
          ) : (
            <p className="text-slate-600 mt-1">Manage your referrals and commission</p>
          )}
        </div>
        <Link href="/affiliate-program" className="btn-outline inline-flex shrink-0">
          Program info
        </Link>
      </div>

      <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-3 mb-8">
        <section className="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
          <h2 className="text-sm font-semibold text-slate-500 uppercase tracking-wide mb-2">Commission balance</h2>
          <p className="text-2xl font-bold text-slate-900">฿0.00</p>
          <p className="text-slate-600 text-sm mt-1">Available for withdrawal (min ฿500)</p>
        </section>
        <section className="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
          <h2 className="text-sm font-semibold text-slate-500 uppercase tracking-wide mb-2">Pending</h2>
          <p className="text-2xl font-bold text-slate-900">฿0.00</p>
          <p className="text-slate-600 text-sm mt-1">From orders not yet completed</p>
        </section>
        <section className="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
          <h2 className="text-sm font-semibold text-slate-500 uppercase tracking-wide mb-2">Total earned</h2>
          <p className="text-2xl font-bold text-primary-600">฿0.00</p>
          <p className="text-slate-600 text-sm mt-1">All time</p>
        </section>
      </div>

      <section className="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 md:p-8 mb-8">
        <h2 className="text-lg font-bold text-slate-900 mb-4">Your referral link</h2>
        <p className="text-slate-600 text-sm mb-3">Share this link so new clients are attributed to you. Your code is generated automatically.</p>
        {affiliateError && (
          <p className="text-amber-700 text-sm mb-3">{affiliateError}</p>
        )}
        <div className="flex flex-col sm:flex-row gap-3">
          <input
            type="text"
            readOnly
            id="referral-link-input"
            value={
              affiliate && typeof window !== 'undefined'
                ? window.location.origin + affiliate.referral_path
                : ''
            }
            placeholder={affiliate ? undefined : 'Loading…'}
            className="flex-1 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-700 text-sm font-mono"
          />
          <button
            type="button"
            onClick={() => {
              const input = document.getElementById('referral-link-input') as HTMLInputElement;
              if (input?.value) {
                input.select();
                navigator.clipboard?.writeText(input.value);
              }
            }}
            disabled={!affiliate}
            className="btn-primary shrink-0 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            Copy link
          </button>
        </div>
        {affiliate && (
          <p className="text-slate-500 text-xs mt-2">Referral code: <code className="bg-slate-100 px-1 rounded">{affiliate.referral_code}</code></p>
        )}
      </section>

      <section className="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 md:p-8">
        <h2 className="text-lg font-bold text-slate-900 mb-4">Recent referrals</h2>
        <p className="text-slate-600 text-sm">No referred orders yet. Share your link to start earning commission.</p>
        <Link href="/affiliate-program" className="text-primary-600 font-medium hover:underline mt-3 inline-block">
          View full program details →
        </Link>
      </section>
    </div>
  );
}
