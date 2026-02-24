'use client';

import Link from 'next/link';
import { useState } from 'react';

const navLinks = [
  { href: '/', label: 'Home' },
  { href: '/services', label: 'All Services' },
  { href: '/faq', label: 'FAQ' },
  { href: '/affiliate-program', label: 'Affiliate' },
  { href: '/partner', label: 'Partner' },
  { href: '/contact', label: 'Contact' },
];

export default function Header() {
  const [mobileOpen, setMobileOpen] = useState(false);

  return (
    <header className="bg-white border-b border-slate-200/80 sticky top-0 z-50 shadow-sm">
      <div className="container-page">
        <div className="flex justify-between items-center h-16 md:h-[4.25rem]">
          <Link
            href="/"
            className="flex items-center gap-2 text-xl font-bold text-primary-600 hover:text-primary-700 hover:no-underline"
          >
            <span className="text-slate-800">Koh Samui</span>
            <span className="text-primary-600">Services</span>
          </Link>

          <nav className="hidden md:flex md:items-center md:gap-1" aria-label="Main menu">
            {navLinks.map((link) => (
              <Link
                key={link.href}
                href={link.href}
                className="px-4 py-2 rounded-lg text-slate-700 hover:bg-slate-100 hover:text-primary-600 font-medium transition-colors"
              >
                {link.label}
              </Link>
            ))}
          </nav>

          <div className="hidden md:flex md:items-center md:gap-3">
            <Link
              href="/affiliate-program/register"
              className="px-4 py-2 rounded-lg text-slate-600 hover:bg-slate-100 font-medium"
            >
              Sign up
            </Link>
            <Link href="/partner" className="btn-primary">
              Partner login
            </Link>
          </div>

          <button
            type="button"
            className="md:hidden p-3 rounded-lg text-slate-600 hover:bg-slate-100"
            onClick={() => setMobileOpen(!mobileOpen)}
            aria-label={mobileOpen ? 'Close menu' : 'Open menu'}
            aria-expanded={mobileOpen}
          >
            {mobileOpen ? (
              <svg className="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M6 18L18 6M6 6l12 12" />
              </svg>
            ) : (
              <svg className="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M4 6h16M4 12h16M4 18h16" />
              </svg>
            )}
          </button>
        </div>
      </div>

      {mobileOpen && (
        <div className="md:hidden border-t border-slate-100 bg-white">
          <nav className="container-page py-4 space-y-1" aria-label="Mobile menu">
            {navLinks.map((link) => (
              <Link
                key={link.href}
                href={link.href}
                className="block py-3 px-4 rounded-lg text-slate-700 hover:bg-slate-50 font-medium"
                onClick={() => setMobileOpen(false)}
              >
                {link.label}
              </Link>
            ))}
            <div className="pt-4 mt-2 border-t border-slate-100 flex flex-wrap gap-3 px-4">
              <Link
                href="/affiliate-program/register"
                className="flex-1 min-w-[100px] py-3 text-center rounded-lg border border-slate-200 font-medium text-slate-700"
                onClick={() => setMobileOpen(false)}
              >
                Sign up
              </Link>
              <Link
                href="/partner"
                className="flex-1 min-w-[100px] btn-primary text-center"
                onClick={() => setMobileOpen(false)}
              >
                Partner login
              </Link>
            </div>
          </nav>
        </div>
      )}
    </header>
  );
}
