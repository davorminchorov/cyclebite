'use client'

import { FolderIcon, PlusIcon } from '@heroicons/react/24/outline'
import { useState, useCallback } from 'react'

import { EmptyState } from '@/components/feedback/EmptyState'
import { LoadingSpinner } from '@/components/feedback/LoadingSpinner'
import { Button } from '@/components/ui/Button'
import { ConfirmDialog } from '@/components/ui/ConfirmDialog'

import {
  useCategories,
  useCreateCategory,
  useUpdateCategory,
  useDeleteCategory,
} from '../hooks/useCategories'
import type { CategoryFormData } from '../schemas'
import type { Category } from '../types'

import { CategoryCard } from './CategoryCard'
import { CategoryForm } from './CategoryForm'

export function CategoryList() {
  const [isFormOpen, setIsFormOpen] = useState(false)
  const [selectedCategory, setSelectedCategory] = useState<Category | null>(
    null
  )
  const [categoryToDelete, setCategoryToDelete] = useState<Category | null>(
    null
  )

  const { data, isLoading, isError } = useCategories()
  const createCategory = useCreateCategory()
  const updateCategory = useUpdateCategory()
  const deleteCategory = useDeleteCategory()

  const handleCreate = useCallback(() => {
    setSelectedCategory(null)
    setIsFormOpen(true)
  }, [])

  const handleEdit = useCallback((category: Category) => {
    setSelectedCategory(category)
    setIsFormOpen(true)
  }, [])

  const handleDelete = useCallback((category: Category) => {
    setCategoryToDelete(category)
  }, [])

  const handleFormSubmit = useCallback(
    async (formData: CategoryFormData) => {
      if (selectedCategory) {
        await updateCategory.mutateAsync({
          id: selectedCategory.id,
          data: formData,
        })
      } else {
        await createCategory.mutateAsync(formData)
      }
      setIsFormOpen(false)
      setSelectedCategory(null)
    },
    [selectedCategory, createCategory, updateCategory]
  )

  const handleConfirmDelete = useCallback(async () => {
    if (categoryToDelete) {
      await deleteCategory.mutateAsync(categoryToDelete.id)
      setCategoryToDelete(null)
    }
  }, [categoryToDelete, deleteCategory])

  if (isLoading) {
    return (
      <div className="flex items-center justify-center py-12">
        <LoadingSpinner size="lg" />
      </div>
    )
  }

  if (isError) {
    return (
      <div className="rounded-lg border border-red-200 bg-red-50 p-4 text-center dark:border-red-800 dark:bg-red-900/20">
        <p className="text-sm text-error">
          Failed to load categories. Please try again.
        </p>
      </div>
    )
  }

  const categories = data?.data ?? []

  return (
    <div>
      <div className="mb-6 flex items-center justify-between">
        <div>
          <h2 className="text-lg font-semibold text-gray-900 dark:text-white">
            Categories
          </h2>
          <p className="text-sm text-gray-500 dark:text-gray-400">
            Organize your recipes into categories
          </p>
        </div>
        <Button onClick={handleCreate}>
          <PlusIcon className="-ml-1 mr-2 h-4 w-4" />
          Add Category
        </Button>
      </div>

      {categories.length === 0 ? (
        <EmptyState
          icon={<FolderIcon className="h-12 w-12" />}
          title="No categories yet"
          description="Create your first category to start organizing recipes."
          action={{
            label: 'Add Category',
            onClick: handleCreate,
          }}
        />
      ) : (
        <div className="space-y-3">
          {categories.map((category) => (
            <CategoryCard
              key={category.id}
              category={category}
              onEdit={handleEdit}
              onDelete={handleDelete}
            />
          ))}
        </div>
      )}

      <CategoryForm
        open={isFormOpen}
        onClose={() => {
          setIsFormOpen(false)
          setSelectedCategory(null)
        }}
        onSubmit={handleFormSubmit}
        category={selectedCategory}
        isLoading={createCategory.isPending || updateCategory.isPending}
      />

      <ConfirmDialog
        open={!!categoryToDelete}
        onClose={() => setCategoryToDelete(null)}
        onConfirm={handleConfirmDelete}
        title="Delete Category"
        description={`Are you sure you want to delete "${categoryToDelete?.attributes.name}"? This action cannot be undone.`}
        confirmLabel="Delete"
        variant="danger"
        isLoading={deleteCategory.isPending}
      />
    </div>
  )
}
