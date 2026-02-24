import type { Metadata } from 'next';
import Link from 'next/link';

export const metadata: Metadata = {
  title: 'Affiliate Program | Partner with us',
  description: 'Join our partner program. Refer clients for home repair and villa maintenance in Koh Samui. Earn commission, track referrals, and withdraw your earnings.',
};

const PHONE_RAW = '66638419593';
const PHONE = '063-841-9593';
const LINE_ID = 'samuifix';

export default function AffiliateProgramPage() {
  return (
    <div className="container-page py-12 md:py-16">
      <nav className="text-sm text-slate-500 mb-6" aria-label="Breadcrumb">
        <Link href="/" className="hover:text-primary-600">Home</Link>
        <span className="mx-2">/</span>
        <span className="text-slate-700 font-medium">Affiliate Program</span>
      </nav>

      <div className="max-w-3xl">
        <h1 className="text-2xl md:text-3xl font-bold text-slate-900 mb-3">Partner &amp; Affiliate Program</h1>
        <p className="text-slate-600 mb-6 leading-relaxed">
          Refer clients for home repair and villa maintenance in Koh Samui. Earn commission on every completed service. Transparent tracking and straightforward payouts.
        </p>
        <div className="flex flex-wrap gap-3 mb-8">
          <Link href="/affiliate-program/register" className="btn-primary inline-flex">
            Sign up as affiliate
          </Link>
          <Link href="/login?redirect=%2Faffiliate-program%2Fdashboard" className="btn-outline inline-flex">
            Partner login
          </Link>
        </div>

        {/* How it works */}
        <section className="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 md:p-8 mb-8" aria-labelledby="how-it-works">
          <h2 id="how-it-works" className="text-xl font-bold text-slate-900 mb-4">How it works</h2>
          <ol className="space-y-4 list-decimal list-inside text-slate-600">
            <li><strong className="text-slate-800">Register as a partner</strong> — Sign up through our partner registration. We’ll confirm and send you your unique referral link/code.</li>
            <li><strong className="text-slate-800">Share with potential clients</strong> — Send your link or code to villa owners, property managers, or anyone who needs home repair or maintenance in Koh Samui.</li>
            <li><strong className="text-slate-800">Client books a service</strong> — When they use your referral and we complete the job, the referral is credited to you.</li>
            <li><strong className="text-slate-800">Earn commission</strong> — You receive commission on the completed service value (see structure below).</li>
            <li><strong className="text-slate-800">Check balance &amp; withdraw</strong> — Log in to the partner dashboard to see your earnings and request a payout when you reach the minimum.</li>
          </ol>
        </section>

        {/* Commission */}
        <section className="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 md:p-8 mb-8" aria-labelledby="commission">
          <h2 id="commission" className="text-xl font-bold text-slate-900 mb-4">Commission structure</h2>
          <p className="text-slate-600 text-sm mb-4">
            We keep it simple and transparent. Commission is paid on the <strong className="text-slate-800">service value actually paid by the client</strong> after the job is completed (status: completed). No commission on cancelled or unpaid orders.
          </p>
          <div className="rounded-xl bg-slate-50 border border-slate-200 p-5 mb-4">
            <p className="text-slate-700 font-semibold mb-2">Default rate</p>
            <p className="text-2xl font-bold text-primary-600">10%</p>
            <p className="text-slate-600 text-sm mt-1">of the completed order value (excluding tax if itemized).</p>
          </div>
          <ul className="space-y-2 text-slate-600 text-sm">
            <li>• Commission is calculated once the order is marked <strong>completed</strong> by us.</li>
            <li>• Refunds or cancellations after completion may result in commission being reversed.</li>
            <li>• We reserve the right to adjust rates with notice; existing referrals follow the rate at the time of the completed order.</li>
          </ul>
        </section>

        {/* Tracking & dashboard */}
        <section className="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 md:p-8 mb-8" aria-labelledby="tracking">
          <h2 id="tracking" className="text-xl font-bold text-slate-900 mb-4">Tracking &amp; partner dashboard</h2>
          <p className="text-slate-600 text-sm mb-4">
            After approval, you get access to the partner dashboard where you can:
          </p>
          <ul className="space-y-2 text-slate-600 text-sm mb-4">
            <li>• <strong className="text-slate-800">View your referral link and code</strong> — Use them so we can attribute new clients to you.</li>
            <li>• <strong className="text-slate-800">See referred orders</strong> — List of orders that came from your referrals (status: pending / completed).</li>
            <li>• <strong className="text-slate-800">Check commission balance</strong> — Total earned, pending (not yet completed), and available for withdrawal.</li>
            <li>• <strong className="text-slate-800">Download or view statements</strong> — For your records and tax purposes.</li>
          </ul>
          <p className="text-slate-600 text-sm mb-4">
            <strong className="text-slate-800">Partner login:</strong> After you sign up and verify your email, use the partner login to access your dashboard.
          </p>
          <Link href="/login?redirect=%2Faffiliate-program%2Fdashboard" className="btn-primary inline-flex mr-3">
            Partner login
          </Link>
          <Link href="/affiliate-program/register" className="btn-outline inline-flex">
            Sign up as affiliate
          </Link>
        </section>

        {/* Withdrawals */}
        <section className="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 md:p-8 mb-8" aria-labelledby="withdrawals">
          <h2 id="withdrawals" className="text-xl font-bold text-slate-900 mb-4">Withdrawals</h2>
          <p className="text-slate-600 text-sm mb-4">
            You can request a payout when your <strong className="text-slate-800">available balance</strong> (commission from completed orders only) meets the minimum.
          </p>
          <ul className="space-y-2 text-slate-600 text-sm mb-4">
            <li>• <strong className="text-slate-800">Minimum withdrawal:</strong> ฿500 (Thai Baht). Balances below this remain in your account until the next period.</li>
            <li>• <strong className="text-slate-800">Payout method:</strong> Bank transfer to a Thai bank account in your name (details set in your partner profile).</li>
            <li>• <strong className="text-slate-800">Processing:</strong> Payout requests are processed within 5–10 business days. You will be notified when the transfer is made.</li>
            <li>• <strong className="text-slate-800">Tax &amp; documents:</strong> You are responsible for your own tax obligations. We may request identification or bank details for verification before the first payout.</li>
          </ul>
          <p className="text-slate-600 text-sm">
            To request a withdrawal, log in to the partner dashboard and use the &quot;Request payout&quot; or &quot;Withdraw&quot; section. Ensure your bank details are up to date.
          </p>
        </section>

        {/* Who can join */}
        <section className="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 md:p-8 mb-8" aria-labelledby="eligibility">
          <h2 id="eligibility" className="text-xl font-bold text-slate-900 mb-4">Who can join</h2>
          <p className="text-slate-600 text-sm mb-2">
            We welcome partners who can refer real clients in Koh Samui (or who book our Koh Samui services). For example:
          </p>
          <ul className="list-disc list-inside text-slate-600 text-sm space-y-1 mb-4">
            <li>Property managers and rental agents</li>
            <li>Real estate agents and developers</li>
            <li>Villa owners and expat communities</li>
            <li>Hotels and resorts with villa units</li>
            <li>Anyone with a network that needs home or villa maintenance</li>
          </ul>
          <p className="text-slate-600 text-sm">
            We do not accept fake or incentivized traffic. Referrals must be genuine customers. We may suspend or close accounts that breach this. One person or entity per partner account unless we agree otherwise in writing.
          </p>
        </section>

        {/* Registration & contact */}
        <section className="bg-slate-50 rounded-2xl border border-slate-200 p-6 md:p-8 mb-8" aria-labelledby="register">
          <h2 id="register" className="text-xl font-bold text-slate-900 mb-4">Registration &amp; affiliate support</h2>
          <p className="text-slate-600 text-sm mb-4">
            To join the program or for questions about your commission, dashboard, or payouts, contact the affiliate team:
          </p>
          <ul className="space-y-3 mb-6">
            <li>
              <a href="https://line.me/ti/p/~samuifix" target="_blank" rel="noopener noreferrer" className="inline-flex items-center gap-2 text-[#06C755] font-semibold hover:underline">
                LINE: {LINE_ID}
              </a>
            </li>
            <li>
              <a href={`https://wa.me/${PHONE_RAW}`} target="_blank" rel="noopener noreferrer" className="inline-flex items-center gap-2 text-[#25D366] font-semibold hover:underline">
                WhatsApp: {PHONE}
              </a>
            </li>
            <li>
              <a href={`tel:${PHONE_RAW}`} className="text-slate-700 font-medium hover:text-primary-600">
                Phone: {PHONE}
              </a>
            </li>
          </ul>
          <p className="text-slate-600 text-sm mb-4">
            You can also <strong>sign up online</strong> below. We’ll send you a verification email; after you verify, you can log in to the dashboard and get your referral link.
          </p>
          <Link href="/affiliate-program/register" className="btn-primary inline-flex">
            Sign up as affiliate
          </Link>
        </section>

        {/* Summary */}
        <section className="rounded-2xl border border-slate-200 bg-white p-6 md:p-8 mb-8">
          <h2 className="text-lg font-bold text-slate-900 mb-3">Summary</h2>
          <ul className="text-slate-600 text-sm space-y-2">
            <li>• <strong>Commission:</strong> 10% of completed order value.</li>
            <li>• <strong>Tracking:</strong> Partner dashboard — referrals, balance, statements.</li>
            <li>• <strong>Withdrawal:</strong> Min ฿500, bank transfer, 5–10 business days.</li>
            <li>• <strong>Join:</strong> Contact us (LINE / WhatsApp / phone) or register on the main site and ask for partner access.</li>
          </ul>
        </section>

        <Link href="/contact" className="btn-outline inline-flex mr-3">
          General contact
        </Link>
        <Link href="/" className="btn-outline inline-flex">
          Back to home
        </Link>
      </div>
    </div>
  );
}
