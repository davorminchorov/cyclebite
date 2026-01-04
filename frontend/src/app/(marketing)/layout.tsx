import type { Metadata } from 'next'

import { MarketingHeader, MarketingFooter } from '@/components/marketing'

export const metadata: Metadata = {
  metadataBase: new URL(process.env.NEXT_PUBLIC_APP_URL || 'https://cyclebite.com'),
  title: {
    default: 'CycleBite - Cycle Menu Management for Food Service',
    template: '%s | CycleBite',
  },
  description:
    'CycleBite helps food service teams plan cycle menus, manage customers, and streamline ordering. Save hours every week.',
  openGraph: {
    type: 'website',
    locale: 'en_US',
    siteName: 'CycleBite',
    images: [
      {
        url: '/og-image.png',
        width: 1200,
        height: 630,
        alt: 'CycleBite - Cycle Menu Management',
      },
    ],
  },
  twitter: {
    card: 'summary_large_image',
  },
  robots: {
    index: true,
    follow: true,
  },
}

export default function MarketingLayout({
  children,
}: {
  children: React.ReactNode
}) {
  return (
    <div className="flex min-h-screen flex-col bg-white dark:bg-surface-dark">
      <MarketingHeader />
      <main className="flex-1">{children}</main>
      <MarketingFooter />
    </div>
  )
}
