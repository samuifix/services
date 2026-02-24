'use client';

import Link from 'next/link';
import type { ServiceItem, ImageAttachment } from '@/types/api';
import ReviewBadge from '@/components/reviews/ReviewBadge';

type Props = {
  service: ServiceItem;
  image?: ImageAttachment;
  sellerName?: string | null;
  currencySymbol?: string;
};

function formatPrice(price: string | number, symbol: string = '฿') {
  const n = typeof price === 'string' ? parseFloat(price) : price;
  if (Number.isNaN(n)) return `${symbol}0`;
  return `${symbol}${n.toLocaleString()}`;
}

export default function ServiceCard({ service, image, sellerName, currencySymbol = '฿' }: Props) {
  const imgUrl = image?.img_url ?? null;

  return (
    <Link href={`/services/${service.id}`} className="service-card group">
      <div className="aspect-[4/3] overflow-hidden bg-slate-100 rounded-t-[1rem]">
        {imgUrl ? (
          <img
            src={imgUrl}
            alt={service.title}
            className="service-card__img w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-300"
          />
        ) : (
          <div className="service-card__placeholder w-full h-full flex flex-col items-center justify-center gap-2 text-slate-400">
            <svg className="w-12 h-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden>
              <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={1.5} d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14" />
            </svg>
            <span className="text-sm font-medium">No image</span>
          </div>
        )}
      </div>
      <div className="p-4 md:p-5">
        <h3 className="text-lg font-semibold text-slate-900 mb-1 line-clamp-2 group-hover:text-primary-600 transition-colors">
          {service.title}
        </h3>
        {sellerName && (
          <p className="text-sm text-slate-500 mb-2">{sellerName}</p>
        )}
        <ReviewBadge serviceId={service.id} variant="card" className="mb-3" />
        <div className="flex items-center justify-between flex-wrap gap-2">
          <span className="text-xl font-bold text-primary-600">
            {formatPrice(service.price, currencySymbol)}
          </span>
        </div>
        <p className="text-sm text-slate-500 mt-2">View details</p>
      </div>
    </Link>
  );
}
