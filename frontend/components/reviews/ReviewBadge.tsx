'use client';

import ReviewStars from './ReviewStars';
import { getReviewStats, getBookingsInKohSamui } from '@/lib/reviewMockData';

type Props = {
  serviceId: number | string;
  variant?: 'card' | 'compact';
  className?: string;
};

export default function ReviewBadge({ serviceId, variant = 'card', className = '' }: Props) {
  const { averageRating, reviewCount } = getReviewStats(serviceId);
  const bookings = getBookingsInKohSamui(serviceId);

  if (variant === 'compact') {
    return (
      <div className={`flex items-center gap-2 flex-wrap ${className}`}>
        <ReviewStars rating={averageRating} size="sm" showValue />
        <span className="text-slate-500 text-xs">({reviewCount})</span>
      </div>
    );
  }

  return (
    <div className={`space-y-1.5 ${className}`}>
      <div className="flex items-center gap-2 flex-wrap">
        <ReviewStars rating={averageRating} size="sm" showValue />
        <span className="text-slate-500 text-xs font-medium">{reviewCount} reviews</span>
      </div>
      <p className="text-xs text-slate-500 flex items-center gap-1">
        <span className="inline-flex w-1 h-1 rounded-full bg-emerald-500" aria-hidden />
        {bookings} bookings in Koh Samui
      </p>
    </div>
  );
}
