import type { Metadata } from 'next';
import { getSeoPage, buildMetadata } from '@/lib/seo';
import ServicesListClient from './ServicesListClient';

export async function generateMetadata(): Promise<Metadata> {
  const seo = await getSeoPage('services');
  return buildMetadata(seo, { canonicalPath: '/services' });
}

export default function ServicesPage() {
  return <ServicesListClient />;
}
