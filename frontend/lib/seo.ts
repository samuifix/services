import type { Metadata } from 'next';
import type { SeoMeta } from '@/types/api';

const BASE = process.env.NEXT_PUBLIC_API_URL || 'http://services.test/api/v1';
const SITE_NAME = 'Koh Samui Services';

/**
 * Fetch SEO for a page by key (default, home, services, contact).
 */
export async function getSeoPage(key: string): Promise<SeoMeta | null> {
  try {
    const res = await fetch(`${BASE.replace(/\/$/, '')}/seo/page/${key}`, {
      next: { revalidate: 60 },
    });
    const data = await res.json().catch(() => ({}));
    if (data.meta_title !== undefined || data.meta_description !== undefined) {
      return {
        page_key: data.page_key ?? key,
        meta_title: data.meta_title ?? null,
        meta_description: data.meta_description ?? null,
        meta_keywords: data.meta_keywords ?? null,
        og_image: data.og_image ?? null,
        noindex: data.noindex ?? false,
      };
    }
    return null;
  } catch {
    return null;
  }
}

/**
 * Build Next.js Metadata from SEO API or service meta.
 */
export function buildMetadata(
  seo: SeoMeta | null,
  options?: { canonicalPath?: string; siteUrl?: string }
): Metadata {
  const title = seo?.meta_title?.trim() || SITE_NAME;
  const description = seo?.meta_description?.trim() || '';
  const ogImage = seo?.og_image?.trim() || undefined;
  const siteUrl = options?.siteUrl ?? (typeof window !== 'undefined' ? window.location.origin : '');
  const canonical = options?.canonicalPath ? `${siteUrl}${options.canonicalPath}` : undefined;

  const metadata: Metadata = {
    title,
    description: description || undefined,
    openGraph: {
      title,
      description: description || undefined,
      siteName: SITE_NAME,
      ...(ogImage && { images: [{ url: ogImage, width: 1200, height: 630, alt: title }] }),
      ...(canonical && { url: canonical }),
      type: 'website',
    },
    twitter: {
      card: 'summary_large_image',
      title,
      description: description || undefined,
      ...(ogImage && { images: [ogImage] }),
    },
    ...(canonical && { alternates: { canonical } }),
    ...(seo?.noindex && { robots: { index: false, follow: true } }),
  };

  return metadata;
}

/** Default metadata when API is unavailable. */
export const defaultMetadata: Metadata = {
  title: {
    default: 'Home & Villa Maintenance | Koh Samui',
    template: `%s | ${SITE_NAME}`,
  },
  description: 'Professional home and villa maintenance in Koh Samui. Quality and reliability for property owners and expats.',
};
