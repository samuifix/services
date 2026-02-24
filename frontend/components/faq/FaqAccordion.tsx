'use client';

import { useState } from 'react';
import type { FaqItem } from '@/lib/faqData';

export default function FaqAccordion({ items }: { items: FaqItem[] }) {
  const [openId, setOpenId] = useState<string | null>(null);

  return (
    <div className="space-y-2" role="list">
      {items.map((item) => {
        const isOpen = openId === item.id;
        return (
          <div
            key={item.id}
            className="bg-white rounded-xl border border-slate-200 overflow-hidden transition-colors hover:border-slate-300"
            role="listitem"
          >
            <button
              type="button"
              onClick={() => setOpenId(isOpen ? null : item.id)}
              className="w-full flex items-center justify-between gap-4 text-left px-5 py-4 font-medium text-slate-900 hover:bg-slate-50/80 transition-colors"
              aria-expanded={isOpen}
              aria-controls={`faq-answer-${item.id}`}
              id={`faq-question-${item.id}`}
            >
              <span className="pr-4">{item.question}</span>
              <span
                className={`shrink-0 w-8 h-8 rounded-full flex items-center justify-center text-primary-600 transition-transform ${isOpen ? 'rotate-180' : ''}`}
                aria-hidden
              >
                <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19 9l-7 7-7-7" />
                </svg>
              </span>
            </button>
            <div
              id={`faq-answer-${item.id}`}
              role="region"
              aria-labelledby={`faq-question-${item.id}`}
              className={`border-t border-slate-100 ${isOpen ? 'block' : 'hidden'}`}
            >
              <div className="px-5 py-4 text-slate-600 text-sm leading-relaxed bg-slate-50/50">
                {item.answer}
              </div>
            </div>
          </div>
        );
      })}
    </div>
  );
}
