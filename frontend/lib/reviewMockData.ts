/**
 * Mock review and trust data in English for all services.
 * Deterministic per service ID so the same service always shows the same numbers.
 */

export type MockReview = {
  id: string;
  name: string;
  rating: number;
  text: string;
  date: string;
  verified?: boolean;
};

export const MOCK_REVIEWS: MockReview[] = [
  { id: '1', name: 'James M.', rating: 5, text: 'Professional and on time. Our villa pool and AC were fixed quickly. Highly recommend for Koh Samui property owners.', date: '2 weeks ago', verified: true },
  { id: '2', name: 'Sarah L.', rating: 5, text: 'Great communication and fair pricing. They handled electrical issues and repainting. Will use again.', date: '1 month ago', verified: true },
  { id: '3', name: 'David K.', rating: 4, text: 'Reliable maintenance team. Minor delay on one visit but work quality was excellent.', date: '1 month ago', verified: true },
  { id: '4', name: 'Emma W.', rating: 5, text: 'We use them for our holiday rental. Fast response and guests are happy with the upkeep.', date: '2 months ago', verified: true },
  { id: '5', name: 'Michael R.', rating: 5, text: 'Best home service we found on the island. Honest quotes and they show up when they say.', date: '2 months ago', verified: true },
  { id: '6', name: 'Lisa T.', rating: 4, text: 'Good experience overall. Plumbing and small repairs done well. Would book again.', date: '3 months ago', verified: true },
  { id: '7', name: 'Robert H.', rating: 5, text: 'Professional from start to finish. Our villa looks like new after the refresh. Thank you!', date: '3 months ago', verified: true },
  { id: '8', name: 'Anna B.', rating: 5, text: 'Perfect for expat homeowners. They explain everything clearly and leave the place tidy.', date: '4 months ago', verified: true },
];

/** Deterministic "random" bookings count for Koh Samui (same service ID = same number). */
export function getBookingsInKohSamui(serviceId: number | string): number {
  const id = typeof serviceId === 'string' ? parseInt(serviceId, 10) || 0 : serviceId;
  const seed = id * 31 + 17;
  return 48 + (seed % 203); // 48–250 range
}

/** Get average rating (fixed for mock: 4.8) and review count per service (deterministic). */
export function getReviewStats(serviceId: number | string): { averageRating: number; reviewCount: number } {
  const id = typeof serviceId === 'string' ? parseInt(serviceId, 10) || 0 : serviceId;
  const reviewCount = 12 + (id % 29); // 12–40
  return { averageRating: 4.8, reviewCount };
}

/** Pick a stable subset of mock reviews for a service (so each service has same reviews every time). */
export function getReviewsForService(serviceId: number | string, count: number = 4): MockReview[] {
  const id = typeof serviceId === 'string' ? parseInt(serviceId, 10) || 0 : serviceId;
  const start = id % (MOCK_REVIEWS.length - count + 1);
  return MOCK_REVIEWS.slice(start, start + count);
}
