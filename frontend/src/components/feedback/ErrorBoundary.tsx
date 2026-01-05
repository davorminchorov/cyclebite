'use client'

import { ExclamationTriangleIcon } from '@heroicons/react/24/outline'
import { Component, type ReactNode, type ErrorInfo } from 'react'

import { Button } from '@/components/ui/Button'

interface Props {
  children: ReactNode
  fallback?: ReactNode
}

interface State {
  hasError: boolean
  error: Error | null
}

export class ErrorBoundary extends Component<Props, State> {
  constructor(props: Props) {
    super(props)
    this.state = { hasError: false, error: null }
  }

  static getDerivedStateFromError(error: Error): State {
    return { hasError: true, error }
  }

  componentDidCatch(error: Error, errorInfo: ErrorInfo) {
    console.error('ErrorBoundary caught an error:', error, errorInfo)
  }

  render() {
    if (this.state.hasError) {
      if (this.props.fallback) {
        return this.props.fallback
      }

      return (
        <div className="flex min-h-[400px] flex-col items-center justify-center gap-4 p-8 text-center">
          <div className="rounded-full bg-error-light p-3 dark:bg-error-dark/20">
            <ExclamationTriangleIcon className="h-8 w-8 text-error" />
          </div>
          <div>
            <h3 className="text-lg font-semibold text-gray-900 dark:text-white">
              Something went wrong
            </h3>
            <p className="mt-1 text-sm text-gray-500 dark:text-gray-400">
              An unexpected error occurred. Please try again.
            </p>
          </div>
          <Button
            onClick={() => this.setState({ hasError: false, error: null })}
            variant="secondary"
          >
            Try again
          </Button>
        </div>
      )
    }

    return this.props.children
  }
}
