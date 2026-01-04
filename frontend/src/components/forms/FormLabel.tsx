import { cn } from '@/lib/utils/cn'

export interface FormLabelProps {
  htmlFor: string
  children: React.ReactNode
  required?: boolean
  className?: string
}

export function FormLabel({ htmlFor, children, required, className }: FormLabelProps) {
  return (
    <label
      htmlFor={htmlFor}
      className={cn(
        'block text-sm font-medium text-gray-700 dark:text-gray-200',
        className
      )}
    >
      {children}
      {required && <span className="ml-1 text-error">*</span>}
    </label>
  )
}
