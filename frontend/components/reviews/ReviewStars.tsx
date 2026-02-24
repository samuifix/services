'use client';

type Props = {
  rating: number;
  max?: number;
  size?: 'sm' | 'md' | 'lg';
  showValue?: boolean;
  className?: string;
};

const sizeClasses = {
  sm: 'w-3.5 h-3.5',
  md: 'w-4 h-4',
  lg: 'w-5 h-5',
};

export default function ReviewStars({ rating, max = 5, size = 'md', showValue = false, className = '' }: Props) {
  const value = Math.min(max, Math.max(0, rating));
  const full = Math.round(value);
  const empty = max - full;
  const s = sizeClasses[size];

  return (
    <span className={`inline-flex items-center gap-0.5 ${className}`} aria-label={`Rating: ${value} out of ${max}`}>
      {Array.from({ length: full }, (_, i) => (
        <span key={`f-${i}`} className={`${s} text-amber-400`} aria-hidden>
          <svg viewBox="0 0 20 20" fill="currentColor" className="w-full h-full">
            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
          </svg>
        </span>
      ))}
      {Array.from({ length: empty }, (_, i) => (
        <span key={`e-${i}`} className={`${s} text-slate-200`} aria-hidden>
          <svg viewBox="0 0 20 20" fill="currentColor" className="w-full h-full">
            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
          </svg>
        </span>
      ))}
      {showValue && (
        <span className="ml-1 text-slate-600 font-medium text-sm tabular-nums">{value.toFixed(1)}</span>
      )}
    </span>
  );
}
