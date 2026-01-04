import type { Metadata } from 'next'

import { CategoriesContent } from './CategoriesContent'

export const metadata: Metadata = {
  title: 'Categories | CycleBite',
  description: 'Manage your recipe categories',
}

export default function CategoriesPage() {
  return <CategoriesContent />
}
