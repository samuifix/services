import type { Metadata } from 'next';
import Link from 'next/link';
import { getSeoPage, buildMetadata } from '@/lib/seo';

export async function generateMetadata(): Promise<Metadata> {
  const seo = await getSeoPage('contact');
  return buildMetadata(seo, { canonicalPath: '/contact' });
}

const PHONE = '063-841-9593';
const PHONE_RAW = '66638419593';
const LINE_ID = 'samuifix';
const MAPS_LAT = 9.56775;
const MAPS_LNG = 99.99894;
const MAPS_URL = `https://www.google.com/maps?q=${MAPS_LAT},${MAPS_LNG}`;

export default function ContactPage() {
  return (
    <div className="container-page py-12 md:py-16">
      <nav className="text-sm text-slate-500 mb-6" aria-label="Breadcrumb">
        <Link href="/" className="hover:text-primary-600">Home</Link>
        <span className="mx-2">/</span>
        <span className="text-slate-700 font-medium">Contact</span>
      </nav>

      <div className="max-w-3xl">
        <h1 className="text-2xl md:text-3xl font-bold text-slate-900 mb-3">Contact Us</h1>
        <p className="text-slate-600 mb-8 leading-relaxed">
          Professional home repair and maintenance in Koh Samui. Get a free quote or ask us anything — we serve villa and house owners across the island.
        </p>

        {/* Company & trust */}
        <div className="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 md:p-8 mb-8">
          <p className="text-sm font-semibold text-primary-600 uppercase tracking-wider mb-1">Koh Samui branch</p>
          <h2 className="text-xl font-bold text-slate-900 mb-4">CHK Structure and Service Co., Ltd.</h2>
          <p className="text-slate-600 text-sm mb-6">
            We specialize in home repair, villa maintenance, and property upkeep in Koh Samui. Licensed, experienced, and trusted by homeowners and expats on the island.
          </p>
          <ul className="flex flex-wrap gap-3 text-sm">
            <span className="inline-flex items-center gap-1.5 text-slate-600 bg-slate-50 rounded-lg px-3 py-1.5">
              <span className="text-amber-500">★</span> Licensed & insured
            </span>
            <span className="inline-flex items-center gap-1.5 text-slate-600 bg-slate-50 rounded-lg px-3 py-1.5">
              Local team in Koh Samui
            </span>
            <span className="inline-flex items-center gap-1.5 text-slate-600 bg-slate-50 rounded-lg px-3 py-1.5">
              Free quotes
            </span>
          </ul>
        </div>

        {/* Address & map */}
        <div className="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 md:p-8 mb-8">
          <h2 className="font-semibold text-slate-900 mb-4 flex items-center gap-2">
            <svg className="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden>
              <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
              <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            Address
          </h2>
          <p className="text-slate-700 font-medium">64/33 Moo 2, Maenam</p>
          <p className="text-slate-600">Koh Samui, Surat Thani 84330, Thailand</p>
          <a
            href={MAPS_URL}
            target="_blank"
            rel="noopener noreferrer"
            className="inline-flex items-center gap-2 mt-4 text-primary-600 font-medium hover:underline"
          >
            <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
            </svg>
            Open in Google Maps
          </a>
        </div>

        {/* Contact: phone, LINE, WhatsApp */}
        <div className="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 md:p-8 mb-8">
          <h2 className="font-semibold text-slate-900 mb-4">Get in touch</h2>
          <p className="text-slate-600 text-sm mb-4">
            Call us, send a message on LINE or WhatsApp for a quick response. We&apos;re happy to give you a free quote for home repair or maintenance in Koh Samui.
          </p>
          <ul className="space-y-3">
            <li>
              <a href={`tel:${PHONE_RAW}`} className="flex items-center gap-3 text-slate-700 hover:text-primary-600 font-medium">
                <span className="flex items-center justify-center w-10 h-10 rounded-lg bg-slate-100 text-slate-600">
                  <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V21a2 2 0 01-2 2h-1C9.716 23 3 16.284 3 9V5a2 2 0 012-2z" />
                  </svg>
                </span>
                {PHONE}
              </a>
            </li>
            <li>
              <a
                href="https://line.me/ti/p/~samuifix"
                target="_blank"
                rel="noopener noreferrer"
                className="inline-flex items-center gap-3 rounded-xl border-2 border-[#06C755] bg-[#06C755] text-white px-4 py-3 font-semibold text-sm hover:bg-[#05b34a] hover:border-[#05b34a] transition-colors"
              >
                <svg className="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden>
                  <path d="M19.365 9.863c.349 0 .63.285.63.631 0 .345-.281.63-.63.63H17.61v1.125h1.755c.349 0 .63.283.63.63 0 .344-.281.629-.63.629h-2.386c-.345 0-.627-.285-.627-.629V8.108c0-.345.282-.63.63-.63h2.386c.346 0 .627.285.627.63 0 .349-.281.63-.63.63H17.61v1.125h1.755zm-3.855 3.016c0 .27-.174.51-.432.596-.064.021-.133.031-.199.031-.211 0-.391-.09-.51-.25l-2.443-3.317v2.94c0 .344-.279.629-.631.629-.346 0-.626-.285-.626-.629V8.108c0-.27.173-.51.43-.595.06-.023.136-.033.194-.033.195 0 .375.104.495.254l2.462 3.33V8.108c0-.345.282-.63.63-.63.345 0 .63.285.63.63v4.771zm-5.741 0c0 .344-.282.629-.631.629-.345 0-.627-.285-.627-.629V8.108c0-.345.282-.63.63-.63.346 0 .628.285.628.63v4.771zm-2.466.629H4.917c-.345 0-.63-.285-.63-.629V8.108c0-.345.285-.63.63-.63.349 0 .63.285.63.63v4.141h1.756c.348 0 .629.283.629.63 0 .344-.281.629-.629.629M24 10.314C24 4.943 18.615.572 12 .572S0 4.943 0 10.314c0 4.811 4.27 8.842 10.035 9.608.391.082.923.258 1.058.59.12.301.079.766.038 1.08l-.164 1.02c-.045.301-.24 1.186 1.049.645 1.291-.539 6.916-4.078 9.436-6.975C23.176 14.393 24 12.458 24 10.314" />
                </svg>
                LINE: {LINE_ID}
              </a>
            </li>
            <li>
              <a
                href={`https://wa.me/${PHONE_RAW}`}
                target="_blank"
                rel="noopener noreferrer"
                className="inline-flex items-center gap-3 rounded-xl border-2 border-[#25D366] bg-[#25D366] text-white px-4 py-3 font-semibold text-sm hover:bg-[#20bd5a] hover:border-[#20bd5a] transition-colors"
              >
                <svg className="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden>
                  <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-9.412a11.438 11.438 0 00-3.36-8.196A11.445 11.445 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.777 11.777 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                </svg>
                WhatsApp: {PHONE}
              </a>
            </li>
          </ul>
        </div>

        {/* Trust: mock testimonial / stats */}
        <div className="bg-slate-50 rounded-2xl border border-slate-100 p-6 md:p-8 mb-8">
          <h2 className="font-semibold text-slate-900 mb-4">Why choose us in Koh Samui</h2>
          <ul className="space-y-3 text-slate-600 text-sm">
            <li className="flex gap-3">
              <span className="text-emerald-600 shrink-0 mt-0.5">✓</span>
              <span><strong className="text-slate-800">Local team</strong> — We are based in Maenam, Koh Samui. Fast response for villa and home repairs across the island.</span>
            </li>
            <li className="flex gap-3">
              <span className="text-emerald-600 shrink-0 mt-0.5">✓</span>
              <span><strong className="text-slate-800">Transparent pricing</strong> — Free quotes. No hidden fees. We explain the scope before starting any work.</span>
            </li>
            <li className="flex gap-3">
              <span className="text-emerald-600 shrink-0 mt-0.5">✓</span>
              <span><strong className="text-slate-800">Trusted by homeowners &amp; expats</strong> — From electrical and plumbing to painting and general maintenance, we handle it all.</span>
            </li>
          </ul>
          <p className="mt-6 text-slate-500 text-sm italic">
            &ldquo;Professional and reliable. They fixed our villa&apos;s AC and did a repaint. Would recommend to anyone on the island.&rdquo; — James M., villa owner, Koh Samui
          </p>
        </div>

        <Link href="/" className="btn-outline inline-flex">
          Back to home
        </Link>
      </div>
    </div>
  );
}
