'use client';

import ServiceCard from './ServiceCard';
import type { ServicesListResponse, ImageAttachment } from '@/types/api';
import type { CurrencyResponse } from '@/types/api';

type Props = {
  data: ServicesListResponse | null;
  currency: CurrencyResponse | null;
};

export default function TopServicesSection({ data, currency }: Props) {
  const services = data?.top_services ?? [];
  const images = data?.service_image ?? [];
  const sellerNames = data?.service_seller_name ?? [];
  const symbol = currency?.currency?.symbol ?? '฿';

  if (!services.length) return null;

  return (
    <section className="py-16 md:py-20 bg-slate-50">
      <div className="container-page">
        <div className="section-title">
          <h2>Popular <span>Services</span></h2>
          <p>Most chosen by our customers</p>
        </div>
        <div className="service-grid">
          {services.map((service, i) => (
            <ServiceCard
              key={service.id}
              service={service}
              image={images[i] as ImageAttachment | undefined}
              sellerName={sellerNames[i] ?? undefined}
              currencySymbol={symbol}
            />
          ))}
        </div>
      </div>
    </section>
  );
}
