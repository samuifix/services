import Link from 'next/link';
import Image from 'next/image';

const HERO_IMAGE =
  'https://images.unsplash.com/photo-1581578731548-c64695cc6952?w=800&q=80';

function StarRating({ count = 5 }: { count?: number }) {
  return (
    <span className="inline-flex items-center gap-0.5" aria-label={`${count} stars`}>
      {Array.from({ length: count }, (_, i) => (
        <svg
          key={i}
          className="w-5 h-5 text-amber-400"
          fill="currentColor"
          viewBox="0 0 20 20"
          aria-hidden
        >
          <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
        </svg>
      ))}
    </span>
  );
}

export default function HeroSection() {
  return (
    <section className="relative bg-gradient-to-b from-slate-50 via-white to-slate-50/50 overflow-hidden">
      <div
        className="absolute inset-0 bg-[radial-gradient(ellipse_80%_50%_at_50%_-20%,rgba(59,130,246,0.08),transparent)]"
        aria-hidden
      />
      <div className="container-page relative py-16 md:py-20 lg:py-28">
        <div className="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
          <div className="text-center lg:text-left order-2 lg:order-1">
            <p className="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-50 text-primary-600 text-sm font-semibold mb-6 border border-primary-100/60">
              <span className="w-2 h-2 rounded-full bg-primary-500 animate-pulse" aria-hidden />
              Trusted professional service
            </p>
            <h1 className="text-3xl sm:text-4xl md:text-5xl lg:text-[2.75rem] font-bold text-slate-900 leading-tight mb-5 tracking-tight">
              Home & Villa Maintenance
              <span className="block text-primary-600 mt-1">in Koh Samui</span>
            </h1>
            <p className="text-lg text-slate-600 max-w-xl mx-auto lg:mx-0 mb-8 leading-relaxed">
              Full-service maintenance for property owners and expats. Quality, reliability, and a professional team you can trust.
            </p>
            <div className="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start mb-8">
              <Link href="/services" className="btn-primary text-center">
                Browse Services
                <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
              </Link>
              <Link href="/contact" className="btn-outline text-center">
                Get a Quote
              </Link>
            </div>
            <div className="flex flex-wrap items-center justify-center lg:justify-start gap-4 sm:gap-6">
              <div className="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-slate-200/80 shadow-sm">
                <StarRating count={5} />
                <span className="text-slate-700 font-medium text-sm">Top Rated</span>
              </div>
              <div className="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-slate-200/80 shadow-sm">
                <svg className="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden>
                  <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
                <span className="text-slate-700 font-medium text-sm">Licensed</span>
              </div>
              <div className="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-slate-200/80 shadow-sm">
                <svg className="w-5 h-5 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden>
                  <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <span className="text-slate-700 font-medium text-sm">After-Sales Support</span>
              </div>
            </div>
          </div>
          <div className="hidden lg:block order-1 lg:order-2 relative">
            <div className="relative w-full max-w-md aspect-square rounded-2xl overflow-hidden shadow-xl border border-slate-200/60 bg-slate-100">
              <Image
                src={HERO_IMAGE}
                alt="Home and villa maintenance in Koh Samui"
                fill
                sizes="(max-width: 1024px) 0px, 448px"
                className="object-cover"
                priority
              />
              <div className="absolute bottom-4 left-4 right-4 flex items-center gap-3 px-4 py-3 rounded-xl bg-white/95 backdrop-blur shadow-lg border border-white/80">
                <StarRating count={5} />
                <span className="text-slate-700 font-semibold text-sm">Customer satisfaction</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}
