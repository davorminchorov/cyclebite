'use client'

import type { NutritionalDataFormData } from '../schemas'

export interface NutritionalDataFormProps {
  value: NutritionalDataFormData | null
  onChange: (data: NutritionalDataFormData | null) => void
}

export function NutritionalDataForm({
  value,
  onChange,
}: NutritionalDataFormProps) {
  const handleFieldChange = (
    field: keyof NutritionalDataFormData,
    inputValue: string
  ) => {
    const numValue = inputValue ? parseFloat(inputValue) : null

    const newData: NutritionalDataFormData = {
      calories: value?.calories ?? null,
      protein: value?.protein ?? null,
      carbohydrates: value?.carbohydrates ?? null,
      fat: value?.fat ?? null,
      fiber: value?.fiber ?? null,
      sodium: value?.sodium ?? null,
      [field]: numValue,
    }

    const hasAnyValue = Object.values(newData).some((v) => v !== null)
    onChange(hasAnyValue ? newData : null)
  }

  return (
    <div className="grid gap-4 sm:grid-cols-2 md:grid-cols-3">
      <div>
        <label
          htmlFor="calories"
          className="block text-sm font-medium text-gray-700 dark:text-gray-200"
        >
          Calories (kcal)
        </label>
        <input
          type="number"
          id="calories"
          value={value?.calories ?? ''}
          onChange={(e) => handleFieldChange('calories', e.target.value)}
          min="0"
          className="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
          placeholder="0"
        />
      </div>

      <div>
        <label
          htmlFor="protein"
          className="block text-sm font-medium text-gray-700 dark:text-gray-200"
        >
          Protein (g)
        </label>
        <input
          type="number"
          id="protein"
          value={value?.protein ?? ''}
          onChange={(e) => handleFieldChange('protein', e.target.value)}
          min="0"
          step="0.1"
          className="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
          placeholder="0"
        />
      </div>

      <div>
        <label
          htmlFor="carbohydrates"
          className="block text-sm font-medium text-gray-700 dark:text-gray-200"
        >
          Carbohydrates (g)
        </label>
        <input
          type="number"
          id="carbohydrates"
          value={value?.carbohydrates ?? ''}
          onChange={(e) => handleFieldChange('carbohydrates', e.target.value)}
          min="0"
          step="0.1"
          className="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
          placeholder="0"
        />
      </div>

      <div>
        <label
          htmlFor="fat"
          className="block text-sm font-medium text-gray-700 dark:text-gray-200"
        >
          Fat (g)
        </label>
        <input
          type="number"
          id="fat"
          value={value?.fat ?? ''}
          onChange={(e) => handleFieldChange('fat', e.target.value)}
          min="0"
          step="0.1"
          className="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
          placeholder="0"
        />
      </div>

      <div>
        <label
          htmlFor="fiber"
          className="block text-sm font-medium text-gray-700 dark:text-gray-200"
        >
          Fiber (g)
        </label>
        <input
          type="number"
          id="fiber"
          value={value?.fiber ?? ''}
          onChange={(e) => handleFieldChange('fiber', e.target.value)}
          min="0"
          step="0.1"
          className="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
          placeholder="0"
        />
      </div>

      <div>
        <label
          htmlFor="sodium"
          className="block text-sm font-medium text-gray-700 dark:text-gray-200"
        >
          Sodium (mg)
        </label>
        <input
          type="number"
          id="sodium"
          value={value?.sodium ?? ''}
          onChange={(e) => handleFieldChange('sodium', e.target.value)}
          min="0"
          className="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
          placeholder="0"
        />
      </div>
    </div>
  )
}
