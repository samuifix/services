/**
 * FAQ mockup data for CHK home repair services in Koh Samui.
 * English, ready to use on the FAQ page.
 */

export type FaqItem = {
  id: string;
  question: string;
  answer: string;
  category: string;
};

export const FAQ_CATEGORIES = [
  'Services & coverage',
  'Booking & quotes',
  'Pricing & payment',
  'Repairs & maintenance',
  'CHK company & area',
] as const;

export const FAQ_DATA: FaqItem[] = [
  // Services & coverage
  {
    id: 's1',
    category: 'Services & coverage',
    question: 'What areas in Koh Samui do you cover?',
    answer: 'We cover all of Koh Samui including Chaweng, Lamai, Bophut, Maenam, Choeng Mon, Lipa Noi, Nathon, and the surrounding areas. If you have a villa or house on the island, we can arrange a visit. For locations that are difficult to access, we may add a small travel fee — we’ll tell you before you confirm.',
  },
  {
    id: 's2',
    category: 'Services & coverage',
    question: 'What kind of home repair services does CHK offer?',
    answer: 'CHK Structure and Service Co., Ltd. offers electrical work (wiring, fixtures, panels), plumbing (leaks, taps, water tanks, pumps), painting (interior and exterior), air-conditioning service and installation, appliance installation, and general handyman jobs (doors, locks, shelving, small fixes). We also do water tank cleaning and villa maintenance packages for property owners and managers.',
  },
  {
    id: 's3',
    category: 'Services & coverage',
    question: 'Do you work with villas and rental properties?',
    answer: 'Yes. We work with private homeowners, villa owners, property managers, and rental agencies. We can do one-off repairs or scheduled maintenance. For managers with multiple properties, we can arrange recurring visits and priority scheduling. Contact us with your requirements and we’ll suggest a suitable plan.',
  },
  // Booking & quotes
  {
    id: 'b1',
    category: 'Booking & quotes',
    question: 'How do I get a quote or book a service?',
    answer: 'You can request a quote or book by contacting us via the contact page, LINE (samuifix), or WhatsApp (063-841-9593). Tell us your location in Koh Samui, what you need (e.g. “leaking tap in kitchen”, “AC not cooling”), and when you’d like a visit. We’ll reply with an estimate and available dates. No obligation until you confirm.',
  },
  {
    id: 'b2',
    category: 'Booking & quotes',
    question: 'Is the quote free?',
    answer: 'Yes. Initial quotes and site visits for standard jobs are free. We’ll give you a price based on the work required. For larger or complex projects we may need to inspect first; we’ll explain any visit or assessment fees before you agree.',
  },
  {
    id: 'b3',
    category: 'Booking & quotes',
    question: 'How quickly can you come to my property?',
    answer: 'For urgent issues (e.g. no water, no power, major leak) we aim to respond within 24–48 hours where possible. For non-urgent work we typically schedule within a few days to a week, depending on season and workload. We’ll confirm a date and time when you book.',
  },
  // Pricing & payment
  {
    id: 'p1',
    category: 'Pricing & payment',
    question: 'How is pricing calculated?',
    answer: 'Pricing depends on the type of job, materials, and time. Simple fixes (e.g. tap repair, replacing a switch) are often a fixed fee. Larger jobs (rewiring, full repaint, AC installation) are quoted per project. We’ll always give you a clear quote before starting. Thai Baht (฿) is used for all quotes and invoices.',
  },
  {
    id: 'p2',
    category: 'Pricing & payment',
    question: 'When do I pay?',
    answer: 'For small jobs we usually collect payment when the work is completed. For larger projects we may agree on a deposit and the balance on completion. Payment can be made by cash or bank transfer. We’ll confirm the terms when we confirm your booking.',
  },
  {
    id: 'p3',
    category: 'Pricing & payment',
    question: 'Do you provide invoices or receipts?',
    answer: 'Yes. We can provide receipts and proper invoices for your records. If you’re a property manager or business, let us know and we’ll include the details you need for accounting or tax.',
  },
  // Repairs & maintenance
  {
    id: 'r1',
    category: 'Repairs & maintenance',
    question: 'Do you do emergency call-outs?',
    answer: 'We handle urgent repairs such as burst pipes, no power, or broken AC when possible. Contact us by phone or WhatsApp for urgent issues. Response time depends on location and current bookings; we’ll do our best to prioritise real emergencies.',
  },
  {
    id: 'r2',
    category: 'Repairs & maintenance',
    question: 'Do you supply materials and parts?',
    answer: 'Yes. We can supply standard materials and parts (pipes, fittings, switches, paint, etc.) and include them in the quote. If you prefer to buy your own materials, we can quote labour only. For branded or special items we’ll confirm availability and price before starting.',
  },
  {
    id: 'r3',
    category: 'Repairs & maintenance',
    question: 'What if I’m not satisfied with the work?',
    answer: 'We stand by our work. If something isn’t right, tell us and we’ll come back to fix it at no extra charge where the issue is due to our workmanship. We’ll discuss any follow-up needed as soon as you report it.',
  },
  // CHK company & area
  {
    id: 'c1',
    category: 'CHK company & area',
    question: 'Who is CHK Structure and Service Co., Ltd.?',
    answer: 'CHK Structure and Service Co., Ltd. is a Koh Samui–based company specialising in home repair, villa maintenance, and property upkeep. We have years of experience serving homeowners, expats, and property managers on the island. We’re licensed and insured and focus on quality and reliability.',
  },
  {
    id: 'c2',
    category: 'CHK company & area',
    question: 'Are you licensed and insured?',
    answer: 'Yes. We operate as a registered company with appropriate licensing. We carry insurance for our work. If you need proof or specific documentation for your insurance or management company, we can provide it on request.',
  },
  {
    id: 'c3',
    category: 'CHK company & area',
    question: 'How can I contact CHK?',
    answer: 'You can reach us via the contact page on this website, by LINE (ID: samuifix), or by WhatsApp/phone (063-841-9593). We’re based in Maenam, Koh Samui, and serve the whole island. We respond to messages and calls during business hours; for emergencies we do our best to reply as soon as possible.',
  },
];
