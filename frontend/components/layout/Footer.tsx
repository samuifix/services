import Link from 'next/link';

export default function Footer() {
  return (
    <footer className="bg-slate-900 text-slate-300 mt-auto">
      <div className="container-page py-12 md:py-14">
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-10">
          <div>
            <h3 className="text-white font-semibold text-lg mb-3">Koh Samui Services</h3>
            <p className="text-sm leading-relaxed">
              Professional home and villa maintenance in Koh Samui. Quality and reliability for property owners.
            </p>
          </div>
          <div>
            <h4 className="text-white font-semibold mb-3">Menu</h4>
            <ul className="space-y-2 text-sm">
              <li><Link href="/" className="hover:text-white transition-colors">Home</Link></li>
              <li><Link href="/services" className="hover:text-white transition-colors">All Services</Link></li>
              <li><Link href="/faq" className="hover:text-white transition-colors">FAQ</Link></li>
              <li><Link href="/affiliate-program" className="hover:text-white transition-colors">Affiliate Program</Link></li>
              <li><Link href="/partner" className="hover:text-white transition-colors">Partner login</Link></li>
              <li><Link href="/contact" className="hover:text-white transition-colors">Contact</Link></li>
            </ul>
          </div>
          <div>
            <h4 className="text-white font-semibold mb-3">Contact</h4>
            <p className="text-sm">Koh Samui, Surat Thani, Thailand</p>
            <p className="text-sm mt-1">Use our contact page for inquiries or a free quote.</p>
          </div>
          <div>
            <h4 className="text-white font-semibold mb-3">Follow Us</h4>
            <p className="text-sm">Stay updated with news and offers on social media.</p>
          </div>
        </div>
        <div className="mt-10 pt-8 border-t border-slate-700/80 text-center text-sm text-slate-500">
          &copy; {new Date().getFullYear()} Koh Samui Services. All rights reserved.
        </div>
      </div>
    </footer>
  );
}
