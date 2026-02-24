import type { Metadata } from 'next';
import Link from 'next/link';

export const metadata: Metadata = {
  title: 'Partner login | Koh Samui Services',
  description: 'Partner dashboard login. Check your referral commission, view statements, and request payouts.',
};

/** Demo credentials for testing the partner system. Create this user in Laravel if needed. */
const DEMO = {
  username: 'partner_demo',
  password: 'Demo123!',
  note: 'For testing only. Change password after first login in production.',
} as const;

export default function PartnerPage() {
  return (
    <div className="container-page py-12 md:py-16">
      <nav className="text-sm text-slate-500 mb-6" aria-label="Breadcrumb">
        <Link href="/" className="hover:text-primary-600">Home</Link>
        <span className="mx-2">/</span>
        <Link href="/affiliate-program" className="hover:text-primary-600">Affiliate Program</Link>
        <span className="mx-2">/</span>
        <span className="text-slate-700 font-medium">Partner login</span>
      </nav>

      <div className="max-w-2xl">
        <h1 className="text-2xl md:text-3xl font-bold text-slate-900 mb-3">Partner area</h1>
        <p className="text-slate-600 mb-8 leading-relaxed">
          Log in to your partner account to view referrals, commission balance, and request payouts.
        </p>

        {/* Demo credentials */}
        <section className="bg-amber-50/80 border border-amber-200 rounded-2xl p-6 md:p-8 mb-8" aria-labelledby="demo-credentials">
          <h2 id="demo-credentials" className="text-lg font-bold text-slate-900 mb-2 flex items-center gap-2">
            <span className="text-amber-600" aria-hidden>🔐</span>
            Demo login (for testing)
          </h2>
          <p className="text-slate-600 text-sm mb-4">
            Use the credentials below to test the partner dashboard. In production, remove or disable this demo account.
          </p>
          <div className="bg-white rounded-xl border border-amber-200/80 p-5 font-mono text-sm">
            <div className="grid gap-3 sm:grid-cols-2">
              <div>
                <span className="text-slate-500 block mb-0.5">Username</span>
                <span className="text-slate-900 font-semibold break-all">{DEMO.username}</span>
              </div>
              <div>
                <span className="text-slate-500 block mb-0.5">Password</span>
                <span className="text-slate-900 font-semibold break-all">{DEMO.password}</span>
              </div>
            </div>
            <p className="text-slate-500 text-xs mt-3">{DEMO.note}</p>
          </div>
          <Link href="/login?redirect=%2Fpartner" className="mt-4 btn-primary inline-flex">
            Go to partner login
          </Link>
        </section>

        {/* What you can do */}
        <section className="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 md:p-8 mb-8" aria-labelledby="partner-features">
          <h2 id="partner-features" className="text-xl font-bold text-slate-900 mb-4">What you can do after login</h2>
          <ul className="space-y-3 text-slate-600 text-sm">
            <li className="flex gap-3">
              <span className="text-emerald-600 shrink-0 mt-0.5">✓</span>
              <span><strong className="text-slate-800">View your referral link and code</strong> — Share with clients so orders are attributed to you.</span>
            </li>
            <li className="flex gap-3">
              <span className="text-emerald-600 shrink-0 mt-0.5">✓</span>
              <span><strong className="text-slate-800">See referred orders</strong> — List of orders from your referrals (pending and completed).</span>
            </li>
            <li className="flex gap-3">
              <span className="text-emerald-600 shrink-0 mt-0.5">✓</span>
              <span><strong className="text-slate-800">Check commission balance</strong> — Total earned, pending, and available for withdrawal.</span>
            </li>
            <li className="flex gap-3">
              <span className="text-emerald-600 shrink-0 mt-0.5">✓</span>
              <span><strong className="text-slate-800">Download statements</strong> — For your records.</span>
            </li>
            <li className="flex gap-3">
              <span className="text-emerald-600 shrink-0 mt-0.5">✓</span>
              <span><strong className="text-slate-800">Request payout</strong> — When balance meets the minimum (e.g. ฿500), request a bank transfer.</span>
            </li>
          </ul>
        </section>

        {/* Help */}
        <section className="rounded-2xl border border-slate-200 bg-slate-50 p-6 md:p-8 mb-8">
          <h2 className="text-lg font-bold text-slate-900 mb-2">Need help?</h2>
          <p className="text-slate-600 text-sm mb-4">
            Not yet a partner? Read the <Link href="/affiliate-program" className="text-primary-600 font-medium hover:underline">Affiliate Program</Link> page for commission details and how to register. For login or payout issues, contact us via LINE or WhatsApp.
          </p>
          <Link href="/affiliate-program" className="btn-outline inline-flex mr-3">
            Affiliate program
          </Link>
          <Link href="/contact" className="btn-outline inline-flex">
            Contact
          </Link>
        </section>

        <Link href="/" className="btn-outline inline-flex">
          Back to home
        </Link>
      </div>
    </div>
  );
}
