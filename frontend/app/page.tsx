import type { Metadata } from 'next';
import type { CategoryResponse, ServicesListResponse, CurrencyResponse } from '@/types/api';
import HeroSection from '@/components/home/HeroSection';
import CategoriesSection from '@/components/home/CategoriesSection';
import WhyUsSection from '@/components/home/WhyUsSection';
import TopServicesSection from '@/components/home/TopServicesSection';
import LatestServicesSection from '@/components/home/LatestServicesSection';
import { getSeoPage, buildMetadata } from '@/lib/seo';

async function getHomeData() {
  const base = process.env.NEXT_PUBLIC_API_URL || 'http://services.test/api/v1';
  const [categoryRes, topRes, latestRes, currencyRes] = await Promise.allSettled([
    fetch(`${base}/category`).then((r) => r.json()),
    fetch(`${base}/top-services`).then((r) => r.json()),
    fetch(`${base}/latest-services`).then((r) => r.json()),
    fetch(`${base}/currency`).then((r) => r.json()),
  ]);

  const category = categoryRes.status === 'fulfilled' && categoryRes.value?.category
    ? (categoryRes.value as CategoryResponse)
    : null;
  const topServices = topRes.status === 'fulfilled' && (topRes.value?.top_services || topRes.value?.data?.top_services)
    ? (topRes.value as ServicesListResponse)
    : null;
  const latestServices = latestRes.status === 'fulfilled' && (latestRes.value?.latest_services || latestRes.value?.data?.latest_services)
    ? (latestRes.value as ServicesListResponse)
    : null;
  const currency = currencyRes.status === 'fulfilled' && currencyRes.value?.currency
    ? (currencyRes.value as CurrencyResponse)
    : null;

  return { category, topServices, latestServices, currency };
}

export async function generateMetadata(): Promise<Metadata> {
  const seo = await getSeoPage('home');
  return buildMetadata(seo, { canonicalPath: '/' });
}

export default async function Home() {
  const { category, topServices, latestServices, currency } = await getHomeData();

  return (
    <>
      <HeroSection />
      <CategoriesSection categories={category?.category ?? []} />
      <WhyUsSection />
      <TopServicesSection data={topServices} currency={currency} />
      <LatestServicesSection data={latestServices} currency={currency} />
    </>
  );
}
