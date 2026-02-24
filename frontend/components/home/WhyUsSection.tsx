const WHY_US_ITEMS = [
  {
    title: 'Easy booking',
    description: 'Request a quote or book a service in a few steps. We respond quickly so you can plan with confidence.',
    accent: 'amber', // border + bg tint + title
  },
  {
    title: 'Choose your slot',
    description: 'Pick a date and time that suits you. We confirm your appointment and show up when agreed.',
    accent: 'sky',
  },
  {
    title: 'No budget surprises',
    description: 'Standard service fees and clear scope. We quote before starting so you know what you pay.',
    accent: 'emerald',
  },
  {
    title: 'Transparent pricing',
    description: 'Clear rates for labour and materials. No hidden costs—just honest, professional service.',
    accent: 'violet',
  },
];

const ACCENT_STYLES: Record<string, { card: string; title: string }> = {
  amber: { card: 'bg-amber-50 border-l-4 border-amber-500', title: 'text-amber-800' },
  sky: { card: 'bg-sky-50 border-l-4 border-sky-500', title: 'text-sky-800' },
  emerald: { card: 'bg-emerald-50 border-l-4 border-emerald-500', title: 'text-emerald-800' },
  violet: { card: 'bg-violet-50 border-l-4 border-violet-500', title: 'text-violet-800' },
};

export default function WhyUsSection() {
  return (
    <section
      id="home-why-us-section"
      className="py-16 md:py-20 bg-slate-50"
      aria-labelledby="why-us-heading"
    >
      <div className="container-page">
        <div className="flex flex-col items-center max-w-4xl mx-auto">
          <div className="section-title">
            <h2 id="why-us-heading">Why <span>choose us</span></h2>
            <p>
              We make installation, renovation and home improvement straightforward—so you can focus on enjoying your property.
            </p>
          </div>
          <div className="w-full grid grid-cols-1 sm:grid-cols-2 gap-6 md:gap-8">
            {WHY_US_ITEMS.map((item, i) => {
              const { card, title } = ACCENT_STYLES[item.accent] ?? ACCENT_STYLES.amber;
              return (
                <div
                  key={i}
                  className={`rounded-xl border border-slate-200/80 shadow-sm p-6 text-left ${card}`}
                >
                  <h3 className={`text-lg font-semibold mb-2 ${title}`}>{item.title}</h3>
                  <p className="text-slate-600 text-sm leading-relaxed">{item.description}</p>
                </div>
              );
            })}
          </div>
        </div>
      </div>
    </section>
  );
}
