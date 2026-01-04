import { cn } from '@/lib/utils/cn'

interface LogoProps {
  className?: string
  showWordmark?: boolean
}

export function Logo({ className, showWordmark = false }: LogoProps) {
  return (
    <div className={cn('flex items-center gap-2', className)}>
      {/* Logo Mark - Stylized "C" with cycling arrows */}
      <svg
        viewBox="0 0 40 40"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
        className="h-8 w-8"
        aria-hidden="true"
      >
        {/* Outer circle */}
        <circle
          cx="20"
          cy="20"
          r="18"
          className="fill-primary-600 dark:fill-primary-500"
        />
        {/* Inner cycle arrows forming a "C" shape */}
        <path
          d="M28 14C25.5 11 22 9.5 18 10C12 11 8 16 8 22C8 24.5 9 27 10.5 29"
          stroke="white"
          strokeWidth="3"
          strokeLinecap="round"
          fill="none"
        />
        <path
          d="M12 26C14.5 29 18 30.5 22 30C28 29 32 24 32 18C32 15.5 31 13 29.5 11"
          stroke="white"
          strokeWidth="3"
          strokeLinecap="round"
          fill="none"
        />
        {/* Arrow heads */}
        <path
          d="M10.5 29L13 26.5L8 25.5L10.5 29Z"
          fill="white"
        />
        <path
          d="M29.5 11L27 13.5L32 14.5L29.5 11Z"
          fill="white"
        />
      </svg>

      {showWordmark && (
        <span className="text-xl font-semibold text-gray-900 dark:text-white">
          CycleBite
        </span>
      )}
    </div>
  )
}
