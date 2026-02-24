import type { Metadata } from 'next';

export const metadata: Metadata = {
  title: 'Sign up as affiliate | Partner program',
  description: 'Register as an affiliate partner. Verify your email to get your referral link.',
};

export default function RegisterLayout({ children }: { children: React.ReactNode }) {
  return <>{children}</>;
}
