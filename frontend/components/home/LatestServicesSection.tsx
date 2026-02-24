'use client';

import ServiceCard from './ServiceCard';
import type { ServicesListResponse, ImageAttachment } from '@/types/api';
import type { CurrencyResponse } from '@/types/api';

type Props = {
  data: ServicesListResponse | null;
  currency: CurrencyResponse | null;
};

export default function LatestServicesSection({ data, currency }: Props) {
  const services = data?.latest_services ?? [];
  const images = data?.service_image ?? [];
  const sellerNames = data?.service_seller_name ?? [];
  const symbol = currency?.currency?.symbol ?? '฿';

  if (!services.length) return null;

  return (
    <section className="py-16 md:py-20 bg-white">
      <div className="container-page">
        <div className="section-title">
          <h2>Latest <span>Services</span></h2>
          <p>Recently added services</p>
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
