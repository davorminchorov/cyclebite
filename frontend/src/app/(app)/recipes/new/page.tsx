import type { Metadata } from 'next'

import { NewRecipeContent } from './NewRecipeContent'

export const metadata: Metadata = {
  title: 'New Recipe | CycleBite',
  description: 'Create a new recipe',
}

export default function NewRecipePage() {
  return <NewRecipeContent />
}
