import type { Metadata } from 'next';

export const metadata: Metadata = {
  title: 'Affiliate Dashboard | Partner dashboard',
  description: 'View your referral link, commission balance, and referral activity.',
};

export default function AffiliateDashboardLayout({
  children,
}: {
  children: React.ReactNode;
}) {
  return <>{children}</>;
}
