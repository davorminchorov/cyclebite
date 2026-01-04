import { cn } from '@/lib/utils/cn'

export interface BadgeProps {
  children: React.ReactNode
  variant?: 'default' | 'success' | 'warning' | 'error' | 'info'
  size?: 'sm' | 'md'
  className?: string
}

const variants = {
  default: 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200',
  success: 'bg-success-light text-success-dark dark:bg-success-dark/20 dark:text-success-light',
  warning: 'bg-warning-light text-warning-dark dark:bg-warning-dark/20 dark:text-warning-light',
  error: 'bg-error-light text-error-dark dark:bg-error-dark/20 dark:text-error-light',
  info: 'bg-info-light text-info-dark dark:bg-info-dark/20 dark:text-info-light',
}

const sizes = {
  sm: 'px-2 py-0.5 text-xs',
  md: 'px-2.5 py-1 text-sm',
}

export function Badge({ children, variant = 'default', size = 'sm', className }: BadgeProps) {
  return (
    <span
      className={cn(
        'inline-flex items-center rounded-full font-medium',
        variants[variant],
        sizes[size],
        className
      )}
    >
      {children}
    </span>
  )
}
