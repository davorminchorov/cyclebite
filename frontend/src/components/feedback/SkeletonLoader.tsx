import { cn } from '@/lib/utils/cn'

export interface SkeletonProps {
  className?: string
}

export function Skeleton({ className }: SkeletonProps) {
  return (
    <div
      className={cn(
        'animate-pulse rounded-md bg-gray-200 dark:bg-gray-700',
        className
      )}
    />
  )
}

export function SkeletonText({ className }: SkeletonProps) {
  return <Skeleton className={cn('h-4 w-full', className)} />
}

export function SkeletonHeading({ className }: SkeletonProps) {
  return <Skeleton className={cn('h-6 w-48', className)} />
}

export function SkeletonAvatar({ className }: SkeletonProps) {
  return <Skeleton className={cn('h-10 w-10 rounded-full', className)} />
}

export function SkeletonCard({ className }: SkeletonProps) {
  return (
    <div
      className={cn(
        'rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800',
        className
      )}
    >
      <div className="space-y-3">
        <SkeletonHeading />
        <SkeletonText />
        <SkeletonText className="w-3/4" />
      </div>
    </div>
  )
}

export interface SkeletonTableProps {
  rows?: number
  columns?: number
  className?: string
}

export function SkeletonTable({
  rows = 5,
  columns = 4,
  className,
}: SkeletonTableProps) {
  return (
    <div className={cn('w-full', className)}>
      <div className="mb-4 flex gap-4">
        {Array.from({ length: columns }).map((_, i) => (
          <SkeletonHeading key={i} className="flex-1" />
        ))}
      </div>
      {Array.from({ length: rows }).map((_, i) => (
        <div key={i} className="mb-3 flex gap-4">
          {Array.from({ length: columns }).map((_, j) => (
            <SkeletonText key={j} className="flex-1" />
          ))}
        </div>
      ))}
    </div>
  )
}
