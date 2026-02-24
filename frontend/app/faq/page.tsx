import type { Metadata } from 'next';
import Link from 'next/link';
import { FAQ_DATA, FAQ_CATEGORIES } from '@/lib/faqData';
import FaqAccordion from '@/components/faq/FaqAccordion';

export const metadata: Metadata = {
  title: 'FAQ | Home repair services Koh Samui | CHK',
  description: 'Frequently asked questions about CHK home repair, villa maintenance, and property services in Koh Samui. Booking, pricing, areas covered, and more.',
};

export default function FaqPage() {
  return (
    <div className="container-page py-12 md:py-16">
      <nav className="text-sm text-slate-500 mb-6" aria-label="Breadcrumb">
        <Link href="/" className="hover:text-primary-600">Home</Link>
        <span className="mx-2">/</span>
        <span className="text-slate-700 font-medium">FAQ</span>
      </nav>

      <div className="max-w-3xl">
        <h1 className="text-2xl md:text-3xl font-bold text-slate-900 mb-2">Frequently asked questions</h1>
        <p className="text-slate-600 mb-8 leading-relaxed">
          Common questions about our home repair and villa maintenance services in Koh Samui. CHK Structure and Service Co., Ltd. — your local partner for property upkeep on the island.
        </p>

        {FAQ_CATEGORIES.map((category) => {
          const items = FAQ_DATA.filter((item) => item.category === category);
          if (items.length === 0) return null;
          return (
            <section
              key={category}
              className="mb-10"
              aria-labelledby={`faq-cat-${category.replace(/\s+/g, '-')}`}
            >
              <h2
                id={`faq-cat-${category.replace(/\s+/g, '-')}`}
                className="text-lg font-bold text-slate-900 mb-4 flex items-center gap-2"
              >
                <span className="w-1 h-6 bg-primary-500 rounded-full" aria-hidden />
                {category}
              </h2>
              <FaqAccordion items={items} />
            </section>
          );
        })}

        <div className="mt-12 pt-8 border-t border-slate-200">
          <p className="text-slate-600 text-sm mb-4">
            Can&apos;t find your question? Get in touch for a free quote or to discuss your project.
          </p>
          <Link href="/contact" className="btn-primary inline-flex">
            Contact us
          </Link>
        </div>
      </div>
    </div>
  );
}
