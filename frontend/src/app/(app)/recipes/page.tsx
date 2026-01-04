import type { Metadata } from 'next'

import { RecipesContent } from './RecipesContent'

export const metadata: Metadata = {
  title: 'Recipes | CycleBite',
  description: 'Manage your recipes',
}

export default function RecipesPage() {
  return <RecipesContent />
}
