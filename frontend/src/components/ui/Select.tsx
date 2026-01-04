'use client'

import { Fragment } from 'react'
import {
  Listbox,
  ListboxButton,
  ListboxOption,
  ListboxOptions,
  Transition,
} from '@headlessui/react'
import { CheckIcon, ChevronUpDownIcon } from '@heroicons/react/20/solid'

import { cn } from '@/lib/utils/cn'

export interface SelectOption {
  value: string
  label: string
  disabled?: boolean
}

export interface SelectProps {
  value: string
  onChange: (value: string) => void
  options: SelectOption[]
  placeholder?: string
  disabled?: boolean
  error?: boolean
  className?: string
}

export function Select({
  value,
  onChange,
  options,
  placeholder = 'Select an option',
  disabled = false,
  error = false,
  className,
}: SelectProps) {
  const selectedOption = options.find((opt) => opt.value === value)

  return (
    <Listbox value={value} onChange={onChange} disabled={disabled}>
      <div className={cn('relative', className)}>
        <ListboxButton
          className={cn(
            'relative w-full cursor-pointer rounded-md border py-2 pl-3 pr-10 text-left shadow-sm',
            'focus:outline-none focus:ring-1 focus:ring-primary-500 focus:border-primary-500',
            'dark:bg-gray-800 dark:border-gray-600 dark:text-white',
            'disabled:cursor-not-allowed disabled:bg-gray-50 disabled:text-gray-500',
            'dark:disabled:bg-gray-900 dark:disabled:text-gray-600',
            error && 'border-error focus:ring-error focus:border-error',
            !error && 'border-gray-300'
          )}
        >
          <span
            className={cn(
              'block truncate',
              !selectedOption && 'text-gray-400 dark:text-gray-500'
            )}
          >
            {selectedOption?.label || placeholder}
          </span>
          <span className="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
            <ChevronUpDownIcon className="h-5 w-5 text-gray-400" aria-hidden="true" />
          </span>
        </ListboxButton>

        <Transition
          as={Fragment}
          leave="transition ease-in duration-100"
          leaveFrom="opacity-100"
          leaveTo="opacity-0"
        >
          <ListboxOptions
            className={cn(
              'absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md py-1 shadow-lg',
              'bg-white dark:bg-gray-800',
              'border border-gray-200 dark:border-gray-700',
              'focus:outline-none'
            )}
          >
            {options.map((option) => (
              <ListboxOption
                key={option.value}
                value={option.value}
                disabled={option.disabled}
                className={({ active, selected }) =>
                  cn(
                    'relative cursor-pointer select-none py-2 pl-10 pr-4',
                    active && 'bg-primary-50 dark:bg-gray-700',
                    selected && 'bg-primary-100 dark:bg-gray-600',
                    option.disabled && 'cursor-not-allowed opacity-50'
                  )
                }
              >
                {({ selected }) => (
                  <>
                    <span
                      className={cn(
                        'block truncate',
                        selected ? 'font-medium' : 'font-normal',
                        'text-gray-900 dark:text-white'
                      )}
                    >
                      {option.label}
                    </span>
                    {selected && (
                      <span className="absolute inset-y-0 left-0 flex items-center pl-3 text-primary-600 dark:text-primary-400">
                        <CheckIcon className="h-5 w-5" aria-hidden="true" />
                      </span>
                    )}
                  </>
                )}
              </ListboxOption>
            ))}
          </ListboxOptions>
        </Transition>
      </div>
    </Listbox>
  )
}
