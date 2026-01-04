'use client'

import { useActionState } from 'react'

import { submitContactForm } from './contact-actions'

function SubmitButton({ pending }: { pending: boolean }) {
  return (
    <button
      type="submit"
      disabled={pending}
      className="inline-flex w-full items-center justify-center rounded-md bg-primary-600 px-6 py-3 text-base font-medium text-white transition-colors hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 dark:focus:ring-offset-gray-800"
    >
      {pending ? (
        <>
          <svg
            className="-ml-1 mr-2 h-4 w-4 animate-spin"
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
          >
            <circle
              className="opacity-25"
              cx="12"
              cy="12"
              r="10"
              stroke="currentColor"
              strokeWidth="4"
            />
            <path
              className="opacity-75"
              fill="currentColor"
              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
            />
          </svg>
          Sending...
        </>
      ) : (
        'Send Message'
      )}
    </button>
  )
}

const inputClassName =
  'mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm transition-colors focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:focus:border-primary-400 dark:focus:ring-primary-400'

const labelClassName =
  'block text-sm font-medium text-gray-700 dark:text-gray-200'

export function ContactForm() {
  const [state, formAction, pending] = useActionState(submitContactForm, {})

  if (state.success) {
    return (
      <div className="mt-6 rounded-lg border border-green-200 bg-green-50 p-6 dark:border-green-800 dark:bg-green-900/30">
        <h3 className="font-semibold text-green-800 dark:text-green-200">
          Message sent!
        </h3>
        <p className="mt-1 text-green-700 dark:text-green-300">
          Thanks for reaching out. We&apos;ll get back to you within one
          business day.
        </p>
      </div>
    )
  }

  return (
    <form action={formAction} className="mt-6 space-y-4">
      <div>
        <label htmlFor="name" className={labelClassName}>
          Name
        </label>
        <input
          type="text"
          id="name"
          name="name"
          required
          autoComplete="name"
          className={inputClassName}
          placeholder="Your name"
        />
        {state.errors?.name && (
          <p className="mt-1 text-sm text-red-600 dark:text-red-400">
            {state.errors.name}
          </p>
        )}
      </div>

      <div>
        <label htmlFor="email" className={labelClassName}>
          Email
        </label>
        <input
          type="email"
          id="email"
          name="email"
          required
          autoComplete="email"
          className={inputClassName}
          placeholder="you@example.com"
        />
        {state.errors?.email && (
          <p className="mt-1 text-sm text-red-600 dark:text-red-400">
            {state.errors.email}
          </p>
        )}
      </div>

      <div>
        <label htmlFor="company" className={labelClassName}>
          Company{' '}
          <span className="font-normal text-gray-500 dark:text-gray-400">
            (optional)
          </span>
        </label>
        <input
          type="text"
          id="company"
          name="company"
          autoComplete="organization"
          className={inputClassName}
          placeholder="Your company name"
        />
      </div>

      <div>
        <label htmlFor="message" className={labelClassName}>
          Message
        </label>
        <textarea
          id="message"
          name="message"
          rows={4}
          required
          className={inputClassName}
          placeholder="How can we help?"
        />
        {state.errors?.message && (
          <p className="mt-1 text-sm text-red-600 dark:text-red-400">
            {state.errors.message}
          </p>
        )}
      </div>

      {state.error && (
        <div className="rounded-md border border-red-200 bg-red-50 p-4 dark:border-red-800 dark:bg-red-900/30">
          <p className="text-sm text-red-700 dark:text-red-300">{state.error}</p>
        </div>
      )}

      <SubmitButton pending={pending} />
    </form>
  )
}
