'use client';

import { useEffect, useState, Suspense } from 'react';
import { useSearchParams, useRouter } from 'next/navigation';
import Link from 'next/link';
import { api } from '@/lib/api';
import ServiceCard from '@/components/home/ServiceCard';
import type { AllServicesResponse, CategoryResponse, CurrencyResponse, ImageAttachment } from '@/types/api';

const QUICK_CATEGORY_LIMIT = 6;

/** Thai → English labels for categories (for foreign customers). Fallback: original name. */
const CATEGORY_NAME_EN: Record<string, string> = {
  'บริการติดตั้งระบบไฟฟ้า': 'Electrical System Installation',
  'Home Move': 'Home Move',
  'บริการทาสีอาคาร': 'Building Painting',
  'บริการติดตั้งเครื่องใช้ไฟฟ้า สุขภัณฑ์ และอุปกรณ์': 'Electrical Appliances, Sanitary & Fixtures',
  'บริการติดตั้งปั๊มน้ำและแท็งก์น้ำ': 'Water Pump & Tank Installation',
  'ติดตั้งประตูและหน้าต่าง': 'Doors & Windows Installation',
  'งานห้องครัว': 'Kitchen Works',
  'งานผนัง': 'Wall Works',
  'งานพื้น': 'Floor Works',
};

function getCategoryLabel(name: string): string {
  return CATEGORY_NAME_EN[name] ?? name;
}

function ServicesContent() {
  const router = useRouter();
  const searchParams = useSearchParams();
  const categoryId = searchParams.get('category');
  const [servicesData, setServicesData] = useState<AllServicesResponse | null>(null);
  const [categories, setCategories] = useState<{ id: number; name: string }[]>([]);
  const [currency, setCurrency] = useState<CurrencyResponse | null>(null);
  const [loading, setLoading] = useState(true);
  const [page, setPage] = useState(1);
  const [error, setError] = useState<string | null>(null);

  useEffect(() => {
    setLoading(true);
    setError(null);
    const base = 'service-list';
    const path = categoryId && categoryId !== 'all'
      ? `${base}/search-by-category/${categoryId}?page=${page}`
      : `${base}/all-services?page=${page}`;

    Promise.all([
      api<AllServicesResponse>(path),
      api<CategoryResponse>('category'),
      api<CurrencyResponse>('currency'),
    ])
      .then(([servicesRes, catRes, currRes]) => {
        setServicesData(servicesRes);
        setCategories(catRes?.category ?? []);
        setCurrency(currRes as CurrencyResponse);
      })
      .catch((e) => setError(e.message))
      .finally(() => setLoading(false));
  }, [categoryId, page]);

  const paginated = servicesData?.all_services;
  const list = paginated?.data ?? [];
  const images = servicesData?.service_image ?? [];
  const sellerNames = servicesData?.service_seller_name ?? [];
  const currentPage = paginated?.current_page ?? 1;
  const lastPage = paginated?.last_page ?? 1;
  const symbol = currency?.currency?.symbol ?? '฿';

  const handleCategoryChange = (e: React.ChangeEvent<HTMLSelectElement>) => {
    const value = e.target.value;
    if (value === 'all') {
      router.push('/services');
    } else {
      router.push(`/services?category=${value}`);
    }
  };

  const quickCategories = categories.slice(0, QUICK_CATEGORY_LIMIT);

  return (
    <div className="container-page py-8 md:py-12">
      <nav className="text-sm text-slate-500 mb-6" aria-label="Breadcrumb">
        <Link href="/" className="hover:text-primary-600">Home</Link>
        <span className="mx-2">/</span>
        <span className="text-slate-700 font-medium">All Services</span>
      </nav>

      <h1 className="text-2xl md:text-3xl font-bold text-slate-900 mb-2">All Services</h1>
      <p className="text-slate-600 mb-6">Choose a category to filter services</p>

      {categories.length > 0 && (
        <div className="mb-8 p-5 rounded-2xl bg-white border border-slate-200 shadow-sm">
          <label htmlFor="category-select" className="block text-slate-700 font-semibold mb-3">
            Select category
          </label>
          <select
            id="category-select"
            value={categoryId || 'all'}
            onChange={handleCategoryChange}
            className="w-full max-w-md px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 font-medium focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
            aria-label="Select service category"
          >
            <option value="all">All</option>
            {categories.map((cat) => (
              <option key={cat.id} value={cat.id}>
                {getCategoryLabel(cat.name)}
              </option>
            ))}
          </select>
          <p className="mt-3 text-slate-500 text-sm">Or use the quick buttons below for popular categories</p>
          <div className="mt-4 flex flex-wrap gap-3">
            <Link
              href="/services"
              className={`category-pill ${!categoryId ? 'category-pill--active' : ''}`}
            >
              All
            </Link>
            {quickCategories.map((cat) => (
              <Link
                key={cat.id}
                href={`/services?category=${cat.id}`}
                className={`category-pill ${categoryId === String(cat.id) ? 'category-pill--active' : ''}`}
              >
                {getCategoryLabel(cat.name)}
              </Link>
            ))}
          </div>
        </div>
      )}

      {error && (
        <div className="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-red-700 text-sm">
          <strong>Could not load data:</strong> {error}
        </div>
      )}

      {loading ? (
        <div className="loading-state">
          <p>Loading services...</p>
        </div>
      ) : list.length === 0 ? (
        <div className="empty-state">
          <p className="font-medium text-slate-600">No services in this category</p>
          <p className="text-sm mt-1">Try &quot;All&quot; or another category</p>
          <Link href="/services" className="btn-primary mt-4 inline-block">
            View all
          </Link>
        </div>
      ) : (
        <>
          <div className="service-grid mb-10">
            {list.map((service, i) => (
              <ServiceCard
                key={service.id}
                service={service}
                image={images[i] as ImageAttachment | undefined}
                sellerName={sellerNames[i] ?? undefined}
                currencySymbol={symbol}
              />
            ))}
          </div>
          {lastPage > 1 && (
            <div className="flex flex-wrap items-center justify-center gap-3">
              <button
                type="button"
                disabled={page <= 1}
                onClick={() => setPage((p) => p - 1)}
                className="pagination-btn"
              >
                Previous
              </button>
              <span className="px-4 py-2 text-slate-600 text-sm">
                Page {currentPage} of {lastPage}
              </span>
              <button
                type="button"
                disabled={page >= lastPage}
                onClick={() => setPage((p) => p + 1)}
                className="pagination-btn"
              >
                Next
              </button>
            </div>
          )}
        </>
      )}
    </div>
  );
}

export default function ServicesListClient() {
  return (
    <Suspense fallback={<div className="container-page py-12 loading-state">Loading...</div>}>
      <ServicesContent />
    </Suspense>
  );
}
