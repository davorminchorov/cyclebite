import { ExclamationCircleIcon } from '@heroicons/react/20/solid'

import { cn } from '@/lib/utils/cn'

export interface FormErrorProps {
  id?: string
  children: React.ReactNode
  className?: string
}

export function FormError({ id, children, className }: FormErrorProps) {
  return (
    <p
      id={id}
      className={cn('flex items-center gap-1 text-sm text-error', className)}
    >
      <ExclamationCircleIcon className="h-4 w-4" />
      {children}
    </p>
  )
}
