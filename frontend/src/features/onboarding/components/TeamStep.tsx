'use client'

import { PlusIcon, TrashIcon } from '@heroicons/react/24/outline'
import { useState } from 'react'

import { Button } from '@/components/ui/Button'

import type { TeamInvite } from '../types'

const roleOptions = [
  { value: 'admin', label: 'Admin', description: 'Full access to all features' },
  { value: 'menu_manager', label: 'Menu Manager', description: 'Manage menus and recipes' },
  { value: 'sales_manager', label: 'Sales Manager', description: 'Manage customers and orders' },
  { value: 'kitchen_staff', label: 'Kitchen Staff', description: 'View kitchen display and orders' },
] as const

interface TeamStepProps {
  onSubmit: (invites: TeamInvite[]) => Promise<void>
  onSkip: () => Promise<void>
  onBack: () => void
  isLoading?: boolean
}

export function TeamStep({ onSubmit, onSkip, onBack, isLoading }: TeamStepProps) {
  const [invites, setInvites] = useState<TeamInvite[]>([])
  const [email, setEmail] = useState('')
  const [role, setRole] = useState<TeamInvite['role']>('menu_manager')
  const [error, setError] = useState<string | null>(null)

  const handleAddInvite = () => {
    if (!email.trim()) return

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
    if (!emailRegex.test(email.trim())) {
      setError('Please enter a valid email address')
      return
    }

    if (invites.some((i) => i.email.toLowerCase() === email.trim().toLowerCase())) {
      setError('This email has already been added')
      return
    }

    setInvites((prev) => [...prev, { email: email.trim(), role }])
    setEmail('')
    setError(null)
  }

  const handleRemoveInvite = (index: number) => {
    setInvites((prev) => prev.filter((_, i) => i !== index))
  }

  const handleSubmit = () => {
    onSubmit(invites)
  }

  return (
    <div className="space-y-6">
      <div>
        <h2 className="text-lg font-semibold text-gray-900 dark:text-white">
          Invite your team
        </h2>
        <p className="mt-1 text-sm text-gray-600 dark:text-gray-400">
          Add team members now or skip and do it later
        </p>
      </div>

      {/* Invite Form */}
      <div className="space-y-4">
        <div className="flex gap-2">
          <input
            type="email"
            value={email}
            onChange={(e) => setEmail(e.target.value)}
            onKeyDown={(e) => e.key === 'Enter' && (e.preventDefault(), handleAddInvite())}
            placeholder="colleague@example.com"
            className="flex-1 rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
          />
          <select
            value={role}
            onChange={(e) => setRole(e.target.value as TeamInvite['role'])}
            className="rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
          >
            {roleOptions.map((option) => (
              <option key={option.value} value={option.value}>
                {option.label}
              </option>
            ))}
          </select>
          <Button type="button" variant="secondary" onClick={handleAddInvite}>
            <PlusIcon className="h-5 w-5" />
          </Button>
        </div>

        {error && <p className="text-sm text-error">{error}</p>}
      </div>

      {/* Current Invites */}
      {invites.length > 0 && (
        <div className="space-y-2">
          <p className="text-sm font-medium text-gray-700 dark:text-gray-200">
            Pending invites ({invites.length})
          </p>
          {invites.map((invite, index) => {
            const roleOption = roleOptions.find((r) => r.value === invite.role)
            return (
              <div
                key={index}
                className="flex items-center justify-between rounded-md border border-gray-200 bg-gray-50 px-4 py-3 dark:border-gray-700 dark:bg-gray-700/50"
              >
                <div>
                  <span className="text-sm font-medium text-gray-900 dark:text-white">
                    {invite.email}
                  </span>
                  <span className="ml-2 text-xs text-gray-500 dark:text-gray-400">
                    {roleOption?.label}
                  </span>
                </div>
                <button
                  type="button"
                  onClick={() => handleRemoveInvite(index)}
                  className="text-gray-400 hover:text-error"
                >
                  <TrashIcon className="h-5 w-5" />
                </button>
              </div>
            )
          })}
        </div>
      )}

      {/* Role Descriptions */}
      <div className="rounded-md bg-gray-50 p-4 dark:bg-gray-700/50">
        <p className="text-xs font-medium text-gray-700 dark:text-gray-200 mb-2">Role descriptions:</p>
        <ul className="space-y-1">
          {roleOptions.map((option) => (
            <li key={option.value} className="text-xs text-gray-600 dark:text-gray-400">
              <strong>{option.label}:</strong> {option.description}
            </li>
          ))}
        </ul>
      </div>

      <div className="flex justify-between pt-4">
        <Button type="button" variant="ghost" onClick={onBack}>
          Back
        </Button>
        <div className="flex gap-2">
          <Button type="button" variant="secondary" onClick={onSkip} loading={isLoading}>
            Skip for now
          </Button>
          {invites.length > 0 && (
            <Button type="button" onClick={handleSubmit} loading={isLoading}>
              Send invites & finish
            </Button>
          )}
        </div>
      </div>
    </div>
  )
}
