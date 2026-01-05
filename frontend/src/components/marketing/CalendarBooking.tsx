'use client'

import { CalendarIcon } from '@heroicons/react/24/outline'
import { useEffect, useState } from 'react'


interface CalendarBookingProps {
  /**
   * Calendly URL for the booking widget
   * @default "https://calendly.com/cyclebite/15min"
   */
  calendlyUrl?: string
}

export function CalendarBooking({
  calendlyUrl = 'https://calendly.com/cyclebite/15min',
}: CalendarBookingProps) {
  const [isLoaded, setIsLoaded] = useState(false)

  useEffect(() => {
    // Load Calendly widget script
    const script = document.createElement('script')
    script.src = 'https://assets.calendly.com/assets/external/widget.js'
    script.async = true
    script.onload = () => setIsLoaded(true)
    document.body.appendChild(script)

    return () => {
      // Cleanup script on unmount
      const existingScript = document.querySelector(
        'script[src="https://assets.calendly.com/assets/external/widget.js"]'
      )
      if (existingScript) {
        existingScript.remove()
      }
    }
  }, [])

  return (
    <div className="mt-6">
      {/* Loading state */}
      {!isLoaded && (
        <div className="flex h-[500px] items-center justify-center rounded-lg border border-gray-200 bg-gray-50 dark:border-gray-700 dark:bg-gray-800">
          <div className="text-center">
            <CalendarIcon className="mx-auto h-12 w-12 text-gray-400 dark:text-gray-500" />
            <p className="mt-2 text-sm text-gray-500 dark:text-gray-400">
              Loading calendar...
            </p>
          </div>
        </div>
      )}

      {/* Calendly inline widget */}
      <div
        className="calendly-inline-widget rounded-lg"
        data-url={calendlyUrl}
        style={{
          minWidth: '320px',
          height: '630px',
          display: isLoaded ? 'block' : 'none',
        }}
      />

      {/* Fallback link */}
      <p className="mt-4 text-center text-sm text-gray-500 dark:text-gray-400">
        Having trouble?{' '}
        <a
          href={calendlyUrl}
          target="_blank"
          rel="noopener noreferrer"
          className="text-primary-600 hover:text-primary-700 dark:text-primary-400 dark:hover:text-primary-300"
        >
          Open calendar in new tab
        </a>
      </p>
    </div>
  )
}
