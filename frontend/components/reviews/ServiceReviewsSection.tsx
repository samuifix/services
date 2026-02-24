'use client';

import ReviewStars from './ReviewStars';
import { getReviewsForService, getReviewStats, getBookingsInKohSamui } from '@/lib/reviewMockData';

type Props = {
  serviceId: number | string;
  className?: string;
};

export default function ServiceReviewsSection({ serviceId, className = '' }: Props) {
  const reviews = getReviewsForService(serviceId, 4);
  const { averageRating, reviewCount } = getReviewStats(serviceId);
  const bookings = getBookingsInKohSamui(serviceId);

  return (
    <section className={`bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden ${className}`} aria-labelledby="reviews-heading">
      <div className="p-6 md:p-8">
        <h2 id="reviews-heading" className="text-xl font-bold text-slate-900 mb-4">Customer reviews</h2>

        {/* Trust summary */}
        <div className="flex flex-wrap items-center gap-4 gap-y-3 mb-6 p-4 rounded-xl bg-slate-50 border border-slate-100">
          <div className="flex items-center gap-2">
            <ReviewStars rating={averageRating} size="lg" showValue />
            <span className="text-slate-500 text-sm font-medium">from {reviewCount} reviews</span>
          </div>
          <span className="text-slate-400" aria-hidden>·</span>
          <div className="flex items-center gap-2 text-sm text-slate-600">
            <span className="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700" aria-hidden>
              <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
              </svg>
            </span>
            <span><strong className="text-slate-800">{bookings}</strong> bookings in Koh Samui</span>
          </div>
        </div>

        {/* Review list */}
        <ul className="space-y-5">
          {reviews.map((rev) => (
            <li key={rev.id} className="border-b border-slate-100 pb-5 last:border-0 last:pb-0">
              <div className="flex flex-wrap items-center gap-2 mb-2">
                <ReviewStars rating={rev.rating} size="sm" />
                <span className="text-slate-700 font-medium text-sm">{rev.name}</span>
                {rev.verified && (
                  <span className="inline-flex items-center gap-0.5 text-xs text-emerald-600 font-medium">
                    <svg className="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20" aria-hidden>
                      <path fillRule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clipRule="evenodd" />
                    </svg>
                    Verified
                  </span>
                )}
              </div>
              <p className="text-slate-600 text-sm leading-relaxed">{rev.text}</p>
              <p className="text-slate-400 text-xs mt-1.5">{rev.date}</p>
            </li>
          ))}
        </ul>
      </div>
    </section>
  );
}
