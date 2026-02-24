import type { Metadata } from 'next';

export const metadata: Metadata = {
  title: 'Verify email | Affiliate program',
  description: 'Email verification result for affiliate partner account.',
};

export default function VerifySuccessLayout({ children }: { children: React.ReactNode }) {
  return <>{children}</>;
}
