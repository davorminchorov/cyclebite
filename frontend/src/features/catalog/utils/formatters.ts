import type { Allergen, DietaryTag } from '../types'

/**
 * Format price from cents to display string
 */
export function formatPrice(cents: number): string {
  return new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: 'USD',
  }).format(cents / 100)
}

/**
 * Format allergen key to display label
 */
export function formatAllergen(allergen: Allergen): string {
  const labels: Record<Allergen, string> = {
    gluten: 'Gluten',
    dairy: 'Dairy',
    eggs: 'Eggs',
    fish: 'Fish',
    shellfish: 'Shellfish',
    tree_nuts: 'Tree Nuts',
    peanuts: 'Peanuts',
    soy: 'Soy',
    sesame: 'Sesame',
    sulfites: 'Sulfites',
    mustard: 'Mustard',
    celery: 'Celery',
    lupin: 'Lupin',
    mollusks: 'Mollusks',
  }
  return labels[allergen] ?? allergen
}

/**
 * Format dietary tag key to display label
 */
export function formatDietaryTag(tag: DietaryTag): string {
  const labels: Record<DietaryTag, string> = {
    vegetarian: 'Vegetarian',
    vegan: 'Vegan',
    gluten_free: 'Gluten-Free',
    dairy_free: 'Dairy-Free',
    nut_free: 'Nut-Free',
    halal: 'Halal',
    kosher: 'Kosher',
    low_sodium: 'Low Sodium',
    low_carb: 'Low Carb',
    keto: 'Keto',
    paleo: 'Paleo',
    whole30: 'Whole30',
  }
  return labels[tag] ?? tag
}

/**
 * Get all available allergens
 */
export const ALLERGENS: Allergen[] = [
  'gluten',
  'dairy',
  'eggs',
  'fish',
  'shellfish',
  'tree_nuts',
  'peanuts',
  'soy',
  'sesame',
  'sulfites',
  'mustard',
  'celery',
  'lupin',
  'mollusks',
]

/**
 * Get all available dietary tags
 */
export const DIETARY_TAGS: DietaryTag[] = [
  'vegetarian',
  'vegan',
  'gluten_free',
  'dairy_free',
  'nut_free',
  'halal',
  'kosher',
  'low_sodium',
  'low_carb',
  'keto',
  'paleo',
  'whole30',
]
