'use client';

import Link from 'next/link';
import type { CategoryItem } from '@/types/api';

/** Number of categories to show on the home page */
const CATEGORIES_DISPLAY_LIMIT = 6;

/** SVG icons by category (used when API has no icon or font fails to load) */
const CATEGORY_SVG_ICONS: Record<string, React.ReactNode> = {
  default: (
    <svg className="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
    </svg>
  ),
  electrical: (
    <svg className="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M13 10V3L4 14h7v7l9-11h-7z" />
    </svg>
  ),
  plumbing: (
    <svg className="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
    </svg>
  ),
  water: (
    <svg className="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
    </svg>
  ),
  cleaning: (
    <svg className="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
    </svg>
  ),
  painting: (
    <svg className="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
    </svg>
  ),
  garden: (
    <svg className="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
    </svg>
  ),
  doors: (
    <svg className="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M3 12h2m2 0h10M5 12V6a2 2 0 012-2h10a2 2 0 012 2v6M5 12v6a2 2 0 002 2h10a2 2 0 002-2v-6" />
    </svg>
  ),
  kitchen: (
    <svg className="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z" />
    </svg>
  ),
  wall: (
    <svg className="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zM14 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM14 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z" />
    </svg>
  ),
  floor: (
    <svg className="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M4 6a2 2 0 012-2h12a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V6z" />
    </svg>
  ),
  home: (
    <svg className="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
    </svg>
  ),
};

/** Eye-catching background + text color per category (Tailwind). Hover state stays in CSS. */
const CATEGORY_ICON_STYLES: Record<string, string> = {
  electrical: 'bg-amber-100 text-amber-600',
  plumbing: 'bg-sky-100 text-sky-600',
  water: 'bg-cyan-100 text-cyan-600',
  cleaning: 'bg-teal-100 text-teal-600',
  painting: 'bg-rose-100 text-rose-600',
  garden: 'bg-emerald-100 text-emerald-600',
  doors: 'bg-stone-100 text-stone-600',
  kitchen: 'bg-orange-100 text-orange-600',
  wall: 'bg-violet-100 text-violet-600',
  floor: 'bg-lime-100 text-lime-700',
  home: 'bg-indigo-100 text-indigo-600',
  default: 'bg-blue-100 text-primary-600',
};

function getCategoryIconKey(name: string): string {
  const n = name.toLowerCase();
  if (n.includes('ไฟฟ้า') || n.includes('electr')) return 'electrical';
  if (n.includes('ประปา') || n.includes('plumb') || n.includes('สุขภัณฑ์') || n.includes('sanitary')) return 'plumbing';
  if (n.includes('ปั๊ม') || n.includes('น้ำ') || n.includes('แท็งก์') || n.includes('pump') || n.includes('tank') || n.includes('water')) return 'water';
  if (n.includes('ทำความสะอาด') || n.includes('clean')) return 'cleaning';
  if (n.includes('ทาสี') || n.includes('paint')) return 'painting';
  if (n.includes('สวน') || n.includes('garden')) return 'garden';
  if (n.includes('ประตู') || n.includes('หน้าต่าง') || n.includes('door') || n.includes('window')) return 'doors';
  if (n.includes('ห้องครัว') || n.includes('kitchen')) return 'kitchen';
  if (n.includes('ผนัง') || n.includes('wall')) return 'wall';
  if (n.includes('พื้น') || n.includes('floor')) return 'floor';
  if (n.includes('home move') || n.includes('move')) return 'home';
  return 'default';
}

function CategoryIcon({ name, icon }: { name: string; icon?: string }) {
  const iconKey = getCategoryIconKey(name);
  const svgIcon = CATEGORY_SVG_ICONS[iconKey] ?? CATEGORY_SVG_ICONS.default;
  return <span aria-hidden>{svgIcon}</span>;
}

function getCategoryIconWrapClass(name: string): string {
  const key = getCategoryIconKey(name);
  return CATEGORY_ICON_STYLES[key] ?? CATEGORY_ICON_STYLES.default;
}

export default function CategoriesSection({ categories }: Props) {
  if (!categories?.length) return null;

  const displayCategories = categories.slice(0, CATEGORIES_DISPLAY_LIMIT);

  return (
    <section className="py-16 md:py-20 bg-white" aria-labelledby="categories-heading">
      <div className="container-page">
        <div className="section-title">
          <h2 id="categories-heading">Service <span>Categories</span></h2>
          <p>Choose a category to browse services</p>
        </div>
        <div className="category-grid">
          {displayCategories.map((cat) => (
            <Link
              key={cat.id}
              href={`/services?category=${cat.id}`}
              className="category-card group"
            >
              <div className={`category-card__icon-wrap ${getCategoryIconWrapClass(cat.name)}`}>
                <CategoryIcon name={cat.name} icon={cat.icon} />
              </div>
              <div className="category-card__body">
                <h3 className="category-card__title">{cat.name}</h3>
                <span className="category-card__action">
                  View services
                  <svg className="category-card__arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden>
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 5l7 7-7 7" />
                  </svg>
                </span>
              </div>
            </Link>
          ))}
        </div>
      </div>
    </section>
  );
}
