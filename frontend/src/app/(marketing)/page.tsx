import type { Metadata } from 'next'

import {
  FinalCTASection,
  FeatureOverviewSection,
  HeroSection,
  SocialProofSection,
} from '@/components/marketing'

export const metadata: Metadata = {
  title: 'CycleBite - Stop Wrestling with Spreadsheet Menus',
  description:
    'CycleBite helps food service teams plan cycle menus, manage customers, and streamline ordering. Save 5+ hours per week. Start your free trial today.',
}

export default function HomePage() {
  return (
    <>
      <HeroSection />
      <SocialProofSection />
      <FeatureOverviewSection />
      <FinalCTASection />
    </>
  )
}
