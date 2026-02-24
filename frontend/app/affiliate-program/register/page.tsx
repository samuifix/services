'use client';

import Link from 'next/link';
import { useState } from 'react';

export default function AffiliateRegisterPage() {
  const [name, setName] = useState('');
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [passwordConfirmation, setPasswordConfirmation] = useState('');
  const [agreeTerms, setAgreeTerms] = useState(false);
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(false);
  const [success, setSuccess] = useState(false);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setError('');
    if (!name.trim()) { setError('Name is required.'); return; }
    if (!email.trim()) { setError('Email is required.'); return; }
    if (password.length < 6) { setError('Password must be at least 6 characters.'); return; }
    if (password !== passwordConfirmation) { setError('Passwords do not match.'); return; }
    if (!agreeTerms) { setError('Please agree to the terms.'); return; }
    setLoading(true);
    try {
      const res = await fetch('/api/register-affiliate', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({
          name: name.trim(),
          email: email.trim().toLowerCase(),
          password,
          password_confirmation: passwordConfirmation,
        }),
      });
      const data = await res.json().catch(() => ({}));
      if (!res.ok) {
        setError(data?.message ?? data?.msg ?? 'Registration failed.');
        setLoading(false);
        return;
      }
      setSuccess(true);
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Something went wrong.');
    }
    setLoading(false);
  };

  if (success) {
    return (
      <div className="container-page py-12 md:py-16">
        <nav className="text-sm text-slate-500 mb-6" aria-label="Breadcrumb">
          <Link href="/" className="hover:text-primary-600">Home</Link>
          <span className="mx-2">/</span>
          <Link href="/affiliate-program" className="hover:text-primary-600">Affiliate Program</Link>
          <span className="mx-2">/</span>
          <span className="text-slate-700 font-medium">Register</span>
        </nav>
        <div className="max-w-xl mx-auto text-center">
          <div className="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 md:p-10">
            <div className="inline-flex items-center justify-center w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 mb-6">
              <svg className="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
              </svg>
            </div>
            <h1 className="text-2xl font-bold text-slate-900 mb-2">Check your email</h1>
            <p className="text-slate-600 mb-6">
              We sent a verification link to <strong>{email}</strong>. Click the link to verify your account, then you can log in to the partner dashboard.
            </p>
            <Link href="/login?redirect=%2Faffiliate-program%2Fdashboard" className="btn-primary inline-flex">Go to login</Link>
          </div>
        </div>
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
        <span className="text-slate-700 font-medium">Sign up</span>
      </nav>
      <div className="max-w-xl mx-auto">
        <div className="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 md:p-10">
          <h1 className="text-2xl font-bold text-slate-900 mb-2">Join as affiliate partner</h1>
          <p className="text-slate-600 mb-6">Create your account. We will send you an email to verify your identity.</p>
          <form onSubmit={handleSubmit} className="space-y-5">
            {error && <div className="rounded-xl bg-red-50 border border-red-100 text-red-700 text-sm px-4 py-3">{error}</div>}
            <div>
              <label htmlFor="name" className="block text-sm font-medium text-slate-700 mb-1.5">Full name</label>
              <input id="name" type="text" value={name} onChange={(e) => setName(e.target.value)} className="w-full h-12 px-4 rounded-xl border border-slate-200 bg-white text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500" placeholder="Your name" disabled={loading} />
            </div>
            <div>
              <label htmlFor="email" className="block text-sm font-medium text-slate-700 mb-1.5">Email</label>
              <input id="email" type="email" autoComplete="email" value={email} onChange={(e) => setEmail(e.target.value)} className="w-full h-12 px-4 rounded-xl border border-slate-200 bg-white text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500" placeholder="you@example.com" disabled={loading} />
            </div>
            <div>
              <label htmlFor="password" className="block text-sm font-medium text-slate-700 mb-1.5">Password</label>
              <input id="password" type="password" autoComplete="new-password" value={password} onChange={(e) => setPassword(e.target.value)} className="w-full h-12 px-4 rounded-xl border border-slate-200 bg-white text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500" placeholder="At least 6 characters" disabled={loading} />
            </div>
            <div>
              <label htmlFor="password_confirmation" className="block text-sm font-medium text-slate-700 mb-1.5">Confirm password</label>
              <input id="password_confirmation" type="password" autoComplete="new-password" value={passwordConfirmation} onChange={(e) => setPasswordConfirmation(e.target.value)} className="w-full h-12 px-4 rounded-xl border border-slate-200 bg-white text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500" placeholder="Repeat password" disabled={loading} />
            </div>
            <div className="flex items-start">
              <input id="terms" type="checkbox" checked={agreeTerms} onChange={(e) => setAgreeTerms(e.target.checked)} className="h-4 w-4 rounded border-slate-300 text-primary-600 focus:ring-primary-500 mt-1" disabled={loading} />
              <label htmlFor="terms" className="ml-2 text-sm text-slate-600">I agree to the affiliate program terms and the <Link href="/contact" className="text-primary-600 hover:underline">terms of service</Link>.</label>
            </div>
            <button type="submit" disabled={loading} className="w-full h-12 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-semibold focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 disabled:opacity-70">{loading ? 'Creating account…' : 'Sign up'}</button>
          </form>
          <p className="text-center text-slate-500 text-sm mt-6">Already have an account? <Link href="/login?redirect=%2Faffiliate-program%2Fdashboard" className="text-primary-600 font-medium hover:underline">Log in</Link></p>
        </div>
      </div>
    </div>
  );
}
