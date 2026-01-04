import type { Metadata } from 'next'

import { EnvelopeIcon, PhoneIcon } from '@heroicons/react/24/outline'

import { CalendarBooking, ContactForm } from '@/components/marketing'

export const metadata: Metadata = {
  title: 'Contact',
  description:
    'Get in touch with the CycleBite team. Send us a message or book a call to discuss your menu management needs.',
  openGraph: {
    title: 'Contact - CycleBite',
    description:
      'Get in touch with the CycleBite team. Send us a message or book a call.',
  },
}

export default function ContactPage() {
  return (
    <section className="bg-white dark:bg-gray-950">
      <div className="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        {/* Header */}
        <div className="text-center">
          <h1 className="text-4xl font-bold text-gray-900 dark:text-white sm:text-5xl">
            Get in touch
          </h1>
          <p className="mx-auto mt-4 max-w-2xl text-lg text-gray-600 dark:text-gray-300">
            Have questions about CycleBite? We&apos;re here to help. Send us a
            message or book a call &mdash; we&apos;ll get back to you within one
            business day.
          </p>
        </div>

        {/* Contact options */}
        <div className="mt-16 grid gap-12 lg:grid-cols-2">
          {/* Contact Form */}
          <div>
            <div className="flex items-center gap-3">
              <div className="flex h-10 w-10 items-center justify-center rounded-lg bg-primary-100 dark:bg-primary-900/30">
                <EnvelopeIcon className="h-5 w-5 text-primary-600 dark:text-primary-400" />
              </div>
              <div>
                <h2 className="text-xl font-semibold text-gray-900 dark:text-white">
                  Send us a message
                </h2>
                <p className="text-sm text-gray-600 dark:text-gray-400">
                  We&apos;ll respond within one business day
                </p>
              </div>
            </div>
            <ContactForm />
          </div>

          {/* Calendar Booking */}
          <div>
            <div className="flex items-center gap-3">
              <div className="flex h-10 w-10 items-center justify-center rounded-lg bg-primary-100 dark:bg-primary-900/30">
                <PhoneIcon className="h-5 w-5 text-primary-600 dark:text-primary-400" />
              </div>
              <div>
                <h2 className="text-xl font-semibold text-gray-900 dark:text-white">
                  Book a call
                </h2>
                <p className="text-sm text-gray-600 dark:text-gray-400">
                  Schedule a 15-minute chat to discuss your needs
                </p>
              </div>
            </div>
            <CalendarBooking />
          </div>
        </div>

        {/* Additional info */}
        <div className="mt-16 rounded-lg border border-gray-200 bg-gray-50 p-8 dark:border-gray-700 dark:bg-gray-800/50">
          <h3 className="text-lg font-semibold text-gray-900 dark:text-white">
            Other ways to reach us
          </h3>
          <div className="mt-4 grid gap-4 sm:grid-cols-2">
            <div>
              <p className="text-sm font-medium text-gray-700 dark:text-gray-300">
                General inquiries
              </p>
              <a
                href="mailto:hello@cyclebite.com"
                className="text-primary-600 hover:text-primary-700 dark:text-primary-400 dark:hover:text-primary-300"
              >
                hello@cyclebite.com
              </a>
            </div>
            <div>
              <p className="text-sm font-medium text-gray-700 dark:text-gray-300">
                Customer support
              </p>
              <a
                href="mailto:support@cyclebite.com"
                className="text-primary-600 hover:text-primary-700 dark:text-primary-400 dark:hover:text-primary-300"
              >
                support@cyclebite.com
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>
  )
}
