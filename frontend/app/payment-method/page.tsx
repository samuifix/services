import type { Metadata } from 'next';
import Link from 'next/link';

export const metadata: Metadata = {
  title: 'Payment methods | Koh Samui Services',
  description: 'How to pay for home repair and maintenance services in Koh Samui. Bank transfer, PromptPay, card, and cash options.',
};

const PAYMENT_METHODS = [
  {
    id: 'bank-transfer',
    name: 'Bank transfer',
    summary: 'Pay via Thai bank transfer to our business account.',
    details: [
      'We send invoice with account name, number, and branch after you confirm the booking.',
      'Payment due within 3 working days unless otherwise agreed.',
      'Service is scheduled once payment is confirmed.',
    ],
    note: 'Include your booking reference in the transfer description.',
  },
  {
    id: 'promptpay',
    name: 'PromptPay / QR payment',
    summary: 'Pay instantly with Thai mobile banking or e-wallet.',
    details: [
      'QR code or PromptPay ID provided with your invoice.',
      'Same-day confirmation when paid during business hours.',
      'Ideal for quick bookings and smaller jobs.',
    ],
    note: null,
  },
  {
    id: 'card',
    name: 'Credit or debit card',
    summary: 'Secure online payment via our payment partner.',
    details: [
      'Card payment link sent by email after quote acceptance.',
      'Visa and Mastercard accepted. Processed in THB.',
      'Receipt and confirmation sent automatically.',
    ],
    note: 'Card gateway may apply standard processing; we will confirm before charge.',
  },
  {
    id: 'cash',
    name: 'Cash on completion',
    summary: 'Pay in cash when the work is completed on site.',
    details: [
      'Available for on-site jobs by prior arrangement.',
      'THB only. Exact amount as per agreed quote.',
      'Receipt issued on payment.',
    ],
    note: 'Not available for deposit-only or advance-payment bookings.',
  },
] as const;

export default function PaymentMethodPage() {
  return (
    <div className="container-page py-12 md:py-16">
      <nav className="text-sm text-slate-500 mb-6" aria-label="Breadcrumb">
        <Link href="/" className="hover:text-primary-600">Home</Link>
        <span className="mx-2">/</span>
        <span className="text-slate-700 font-medium">Payment methods</span>
      </nav>

      <div className="max-w-3xl">
        <h1 className="text-2xl md:text-3xl font-bold text-slate-900 mb-2">Payment methods</h1>
        <p className="text-slate-600 mb-8 leading-relaxed">
          We accept several ways to pay for home repair and maintenance in Koh Samui. Choose what suits you when you book or receive your quote.
        </p>

        <ul className="space-y-6" aria-label="Payment options">
          {PAYMENT_METHODS.map((method) => (
            <li key={method.id}>
              <article
                className="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 md:p-8"
                aria-labelledby={`payment-${method.id}`}
              >
                <h2 id={`payment-${method.id}`} className="text-lg font-bold text-slate-900 mb-2">
                  {method.name}
                </h2>
                <p className="text-slate-600 text-sm mb-4">{method.summary}</p>
                <ul className="list-none space-y-2 text-slate-700 text-sm">
                  {method.details.map((item, i) => (
                    <li key={i} className="flex gap-2">
                      <span className="text-emerald-600 shrink-0 mt-0.5" aria-hidden>•</span>
                      <span>{item}</span>
                    </li>
                  ))}
                </ul>
                {method.note && (
                  <p className="mt-4 pt-4 border-t border-slate-100 text-slate-500 text-sm">
                    {method.note}
                  </p>
                )}
              </article>
            </li>
          ))}
        </ul>

        <div className="mt-10 pt-8 border-t border-slate-200 bg-slate-50 rounded-2xl border border-slate-100 p-6 md:p-8">
          <h2 className="font-semibold text-slate-900 mb-2">General terms</h2>
          <ul className="space-y-2 text-slate-600 text-sm">
            <li className="flex gap-2">
              <span className="text-emerald-600 shrink-0">✓</span>
              All prices in Thai Baht (THB). Quote valid as stated in your confirmation.
            </li>
            <li className="flex gap-2">
              <span className="text-emerald-600 shrink-0">✓</span>
              Deposits may be required for larger jobs; balance due on completion or as agreed.
            </li>
            <li className="flex gap-2">
              <span className="text-emerald-600 shrink-0">✓</span>
              Receipts and invoices provided for every payment.
            </li>
          </ul>
        </div>

        <div className="mt-8 flex flex-wrap gap-3">
          <Link href="/contact" className="btn-primary inline-flex">
            Contact us
          </Link>
          <Link href="/services" className="btn-outline inline-flex">
            View services
          </Link>
        </div>
      </div>
    </div>
  );
}
