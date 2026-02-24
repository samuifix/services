'use client';

import Link from 'next/link';
import { useSearchParams } from 'next/navigation';
import { Suspense } from 'react';

function VerifySuccessContent() {
  const searchParams = useSearchParams();
  const verified = searchParams.get('verified') === '1';
  const error = searchParams.get('error');

  if (error === 'invalid') {
    return (
      <div className="max-w-xl mx-auto text-center">
        <div className="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 md:p-10">
          <div className="inline-flex items-center justify-center w-16 h-16 rounded-full bg-amber-100 text-amber-600 mb-6">
            <svg className="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
          </div>
          <h1 className="text-2xl font-bold text-slate-900 mb-2">Invalid or expired link</h1>
          <p className="text-slate-600 mb-6">
            This verification link is invalid or has already been used. Please try signing up again or contact us.
          </p>
          <Link href="/affiliate-program/register" className="btn-primary inline-flex mr-3">
            Sign up again
          </Link>
          <Link href="/contact" className="btn-outline inline-flex">
            Contact us
          </Link>
        </div>
      </div>
    );
  }

  if (verified) {
    return (
      <div className="max-w-xl mx-auto text-center">
        <div className="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 md:p-10">
          <div className="inline-flex items-center justify-center w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 mb-6">
            <svg className="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
          <h1 className="text-2xl font-bold text-slate-900 mb-2">Email verified</h1>
          <p className="text-slate-600 mb-6">
            Your affiliate account is now verified. You can log in and access your partner dashboard to get your referral link.
          </p>
          <Link href="/login?redirect=%2Faffiliate-program%2Fdashboard" className="btn-primary inline-flex">
            Log in to dashboard
          </Link>
        </div>
      </div>
    );
  }

  return (
    <div className="max-w-xl mx-auto text-center">
      <div className="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 md:p-10">
        <h1 className="text-2xl font-bold text-slate-900 mb-2">Verification</h1>
        <p className="text-slate-600 mb-6">Please use the link from your email to verify your account.</p>
        <Link href="/affiliate-program" className="btn-outline inline-flex">
          Back to Affiliate Program
        </Link>
      </div>
    </div>
  );
}

export default function VerifySuccessPage() {
  return (
    <div className="container-page py-12 md:py-16">
      <nav className="text-sm text-slate-500 mb-6" aria-label="Breadcrumb">
        <Link href="/" className="hover:text-primary-600">Home</Link>
        <span className="mx-2">/</span>
        <Link href="/affiliate-program" className="hover:text-primary-600">Affiliate Program</Link>
        <span className="mx-2">/</span>
        <span className="text-slate-700 font-medium">Verify email</span>
      </nav>
      <Suspense fallback={<div className="max-w-xl mx-auto h-48 bg-slate-100 rounded-2xl animate-pulse" />}>
        <VerifySuccessContent />
      </Suspense>
    </div>
  );
}
