import type { Metadata } from 'next';
import Link from 'next/link';
import { notFound } from 'next/navigation';
import type { ServiceDetailsResponse, CurrencyResponse } from '@/types/api';
import ServiceReviewsSection from '@/components/reviews/ServiceReviewsSection';
import { buildMetadata } from '@/lib/seo';

type Props = { params: Promise<{ id: string }> };

async function getServiceDetail(id: string) {
  const base = process.env.NEXT_PUBLIC_API_URL || 'http://services.test/api/v1';
  try {
    const [detailRes, currencyRes] = await Promise.all([
      fetch(`${base}/service-details/${id}`).then((r) => (r.ok ? r.json() : null)),
      fetch(`${base}/currency`).then((r) => r.json()),
    ]);
    if (!detailRes?.service_details) return { detail: null, currency: currencyRes };
    return { detail: detailRes as ServiceDetailsResponse, currency: currencyRes as CurrencyResponse };
  } catch {
    return { detail: null, currency: null };
  }
}

export async function generateMetadata({ params }: Props): Promise<Metadata> {
  const { id } = await params;
  const { detail } = await getServiceDetail(id);
  if (!detail?.service_details) return {};
  const service = detail.service_details;
  const meta = detail.meta
    ? {
        meta_title: detail.meta.meta_title ?? service.title,
        meta_description: detail.meta.meta_description ?? null,
        og_image: detail.meta.og_image ?? null,
        noindex: detail.meta.noindex,
      }
    : { meta_title: service.title, meta_description: (service as { description?: string }).description ?? null, og_image: null, noindex: false };
  return buildMetadata(meta, { canonicalPath: `/services/${id}` });
}

export default async function ServiceDetailPage({ params }: Props) {
  const { id } = await params;
  const { detail, currency } = await getServiceDetail(id);
  if (!detail?.service_details) notFound();

  const service = detail.service_details;
  const img = detail.service_image;
  const imgUrl = img && typeof img === 'object' && 'img_url' in img ? (img as { img_url?: string }).img_url : null;
  const symbol = currency?.currency?.symbol ?? '฿';
  const price = typeof service.price === 'string' ? parseFloat(service.price) : service.price;
  const formattedPrice = Number.isNaN(price) ? symbol + '0' : `${symbol}${price.toLocaleString()}`;

  return (
    <div className="container-page py-8 md:py-12">
      <nav className="text-sm text-slate-500 mb-6" aria-label="Breadcrumb">
        <Link href="/" className="hover:text-primary-600">Home</Link>
        <span className="mx-2">/</span>
        <Link href="/services" className="hover:text-primary-600">All Services</Link>
        <span className="mx-2">/</span>
        <span className="text-slate-700 font-medium line-clamp-1">{service.title}</span>
      </nav>

      <Link
        href="/services"
        className="inline-flex items-center gap-2 text-primary-600 font-medium mb-6 hover:underline"
      >
        <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 19l-7-7 7-7" />
        </svg>
        Back to services
      </Link>

      <div className="grid grid-cols-1 lg:grid-cols-3 gap-8 lg:gap-10">
        <div className="lg:col-span-2 space-y-6">
          <article className="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div className="aspect-video bg-slate-100">
              {imgUrl ? (
                <img src={imgUrl} alt={service.title} className="w-full h-full object-cover" />
              ) : (
                <div className="w-full h-full flex items-center justify-center text-slate-400">No image</div>
              )}
            </div>
            <div className="p-6 md:p-8">
              <h1 className="text-2xl md:text-3xl font-bold text-slate-900 mb-3">{service.title}</h1>
              {detail.service_seller_name && (
                <p className="text-slate-600 mb-4">by {detail.service_seller_name}</p>
              )}
              {service.description && (
                <div
                  className="prose prose-slate max-w-none mb-6 text-slate-600 leading-relaxed prose-headings:text-slate-900 prose-p:text-slate-600 prose-strong:text-slate-800"
                  dangerouslySetInnerHTML={{ __html: String(service.description) }}
                />
              )}
              {detail.service_includes && detail.service_includes.length > 0 && (
                <div className="mb-6">
                  <h3 className="text-lg font-semibold text-slate-900 mb-2">What&apos;s included</h3>
                  <ul className="list-disc list-inside space-y-1 text-slate-600">
                    {detail.service_includes.map((inc) => (
                      <li key={inc.id}>{inc.include_service_title}</li>
                    ))}
                  </ul>
                </div>
              )}
              {detail.service_benifits && detail.service_benifits.length > 0 && (
                <div className="mb-6">
                  <h3 className="text-lg font-semibold text-slate-900 mb-2">Benefits</h3>
                  <ul className="list-disc list-inside space-y-1 text-slate-600">
                    {detail.service_benifits.map((b) => (
                      <li key={b.id}>{b.benifits}</li>
                    ))}
                  </ul>
                </div>
              )}
              <div className="mt-8">
                <ServiceReviewsSection serviceId={service.id} />
              </div>
            </div>
          </article>
        </div>

        <div>
          <div className="bg-white rounded-2xl shadow-lg border border-slate-200/80 p-6 md:p-7 sticky top-24 ring-1 ring-slate-900/5">
            <p className="text-xs font-semibold uppercase tracking-wider text-primary-600 mb-1">Starting price</p>
            <p className="text-3xl md:text-4xl font-bold text-slate-900 mb-2 tabular-nums">{formattedPrice}</p>
            <p className="text-sm text-slate-500 mb-4">Price may vary by scope. We&apos;ll give you a tailored quote.</p>

            <p className="inline-flex items-center gap-2 text-xs font-medium text-slate-600 bg-slate-100 rounded-lg px-3 py-2 mb-6">
              <svg className="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden>
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              We serve <strong>Koh Samui, Thailand</strong> only
            </p>

            <Link
              href={`/contact?service=${service.id}`}
              className="btn-primary w-full text-center block mb-4"
            >
              Request a quote
            </Link>

            <p className="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-3">Contact us</p>
            <div className="flex flex-col sm:flex-row gap-3">
              <a
                href="https://line.me/ti/p/~samuifix"
                target="_blank"
                rel="noopener noreferrer"
                className="inline-flex items-center justify-center gap-2 rounded-xl border-2 border-[#06C755] bg-[#06C755] text-white px-4 py-3 font-semibold text-sm hover:bg-[#05b34a] hover:border-[#05b34a] transition-colors"
              >
                <svg className="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden>
                  <path d="M19.365 9.863c.349 0 .63.285.63.631 0 .345-.281.63-.63.63H17.61v1.125h1.755c.349 0 .63.283.63.63 0 .344-.281.629-.63.629h-2.386c-.345 0-.627-.285-.627-.629V8.108c0-.345.282-.63.63-.63h2.386c.346 0 .627.285.627.63 0 .349-.281.63-.63.63H17.61v1.125h1.755zm-3.855 3.016c0 .27-.174.51-.432.596-.064.021-.133.031-.199.031-.211 0-.391-.09-.51-.25l-2.443-3.317v2.94c0 .344-.279.629-.631.629-.346 0-.626-.285-.626-.629V8.108c0-.27.173-.51.43-.595.06-.023.136-.033.194-.033.195 0 .375.104.495.254l2.462 3.33V8.108c0-.345.282-.63.63-.63.345 0 .63.285.63.63v4.771zm-5.741 0c0 .344-.282.629-.631.629-.345 0-.627-.285-.627-.629V8.108c0-.345.282-.63.63-.63.346 0 .628.285.628.63v4.771zm-2.466.629H4.917c-.345 0-.63-.285-.63-.629V8.108c0-.345.285-.63.63-.63.349 0 .63.285.63.63v4.141h1.756c.348 0 .629.283.629.63 0 .344-.281.629-.629.629M24 10.314C24 4.943 18.615.572 12 .572S0 4.943 0 10.314c0 4.811 4.27 8.842 10.035 9.608.391.082.923.258 1.058.59.12.301.079.766.038 1.08l-.164 1.02c-.045.301-.24 1.186 1.049.645 1.291-.539 6.916-4.078 9.436-6.975C23.176 14.393 24 12.458 24 10.314" />
                </svg>
                LINE: samuifix
              </a>
              <a
                href="https://wa.me/66638419593"
                target="_blank"
                rel="noopener noreferrer"
                className="inline-flex items-center justify-center gap-2 rounded-xl border-2 border-[#25D366] bg-[#25D366] text-white px-4 py-3 font-semibold text-sm hover:bg-[#20bd5a] hover:border-[#20bd5a] transition-colors"
              >
                <svg className="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden>
                  <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-9.412a11.438 11.438 0 00-3.36-8.196A11.445 11.445 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.777 11.777 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                </svg>
                WhatsApp: 0638419593
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
