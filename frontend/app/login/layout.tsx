import type { Metadata } from 'next';

export const metadata: Metadata = {
  title: 'Login | Partner & user login',
  description: 'Sign in to your partner or user account. Koh Samui Services.',
};

export default function LoginLayout({
  children,
}: {
  children: React.ReactNode;
}) {
  return <>{children}</>;
}
