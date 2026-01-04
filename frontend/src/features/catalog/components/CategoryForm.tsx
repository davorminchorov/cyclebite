'use client'

import { zodResolver } from '@hookform/resolvers/zod'
import { useEffect } from 'react'
import { useForm } from 'react-hook-form'

import { Button } from '@/components/ui/Button'
import { Modal, ModalFooter } from '@/components/ui/Modal'

import { categorySchema, type CategoryFormData } from '../schemas'
import type { Category } from '../types'

export interface CategoryFormProps {
  open: boolean
  onClose: () => void
  onSubmit: (data: CategoryFormData) => void
  category?: Category | null
  isLoading?: boolean
}

export function CategoryForm({
  open,
  onClose,
  onSubmit,
  category,
  isLoading,
}: CategoryFormProps) {
  const isEditing = !!category

  const {
    register,
    handleSubmit,
    reset,
    formState: { errors },
  } = useForm<CategoryFormData>({
    resolver: zodResolver(categorySchema),
    defaultValues: {
      name: '',
      description: null,
      sortOrder: 0,
      isActive: true,
    },
  })

  useEffect(() => {
    if (category) {
      reset({
        name: category.attributes.name,
        description: category.attributes.description,
        sortOrder: category.attributes.sortOrder,
        isActive: category.attributes.isActive,
      })
    } else {
      reset({
        name: '',
        description: null,
        sortOrder: 0,
        isActive: true,
      })
    }
  }, [category, reset])

  const handleFormSubmit = handleSubmit((data) => {
    onSubmit(data)
  })

  const handleClose = () => {
    reset()
    onClose()
  }

  return (
    <Modal
      open={open}
      onClose={handleClose}
      title={isEditing ? 'Edit Category' : 'Create Category'}
      description={
        isEditing
          ? 'Update the category details below.'
          : 'Create a new category to organize your recipes.'
      }
    >
      <form onSubmit={handleFormSubmit}>
        <div className="space-y-4">
          <div>
            <label
              htmlFor="name"
              className="block text-sm font-medium text-gray-700 dark:text-gray-200"
            >
              Name
            </label>
            <input
              type="text"
              id="name"
              {...register('name')}
              className="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
              placeholder="e.g., Entrees"
            />
            {errors.name && (
              <p className="mt-1 text-sm text-error">{errors.name.message}</p>
            )}
          </div>

          <div>
            <label
              htmlFor="description"
              className="block text-sm font-medium text-gray-700 dark:text-gray-200"
            >
              Description{' '}
              <span className="font-normal text-gray-400">(optional)</span>
            </label>
            <textarea
              id="description"
              {...register('description')}
              rows={3}
              className="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
              placeholder="Brief description of this category"
            />
            {errors.description && (
              <p className="mt-1 text-sm text-error">
                {errors.description.message}
              </p>
            )}
          </div>

          <div className="flex items-center gap-3">
            <input
              type="checkbox"
              id="isActive"
              {...register('isActive')}
              className="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500 dark:border-gray-600"
            />
            <label
              htmlFor="isActive"
              className="text-sm font-medium text-gray-700 dark:text-gray-200"
            >
              Active
            </label>
          </div>
        </div>

        <ModalFooter className="-mx-6 -mb-4 mt-6">
          <Button type="button" variant="secondary" onClick={handleClose}>
            Cancel
          </Button>
          <Button type="submit" loading={isLoading}>
            {isEditing ? 'Save Changes' : 'Create Category'}
          </Button>
        </ModalFooter>
      </form>
    </Modal>
  )
}
