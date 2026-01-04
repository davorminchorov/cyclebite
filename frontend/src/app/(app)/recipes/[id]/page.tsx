import type { Metadata } from 'next'

import { RecipeDetailContent } from './RecipeDetailContent'

interface RecipeDetailPageProps {
  params: Promise<{ id: string }>
}

export async function generateMetadata({
  params,
}: RecipeDetailPageProps): Promise<Metadata> {
  const { id } = await params
  return {
    title: `Recipe ${id} | CycleBite`,
    description: 'View and edit recipe details',
  }
}

export default async function RecipeDetailPage({
  params,
}: RecipeDetailPageProps) {
  const { id } = await params
  return <RecipeDetailContent recipeId={id} />
}
