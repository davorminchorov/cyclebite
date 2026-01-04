'use client'

import {
  Disclosure,
  DisclosureButton,
  DisclosurePanel,
} from '@headlessui/react'
import { ChevronDownIcon } from '@heroicons/react/24/outline'

import { cn } from '@/lib/utils/cn'

import { pricingFaqs } from './pricing-data'

export function PricingFAQ() {
  return (
    <section className="bg-gray-50 dark:bg-gray-900">
      <div className="mx-auto max-w-3xl px-4 py-16 sm:px-6 lg:px-8">
        <h2 className="text-center text-2xl font-bold text-gray-900 dark:text-white">
          Frequently asked questions
        </h2>
        <p className="mt-2 text-center text-gray-600 dark:text-gray-400">
          Have a different question?{' '}
          <a
            href="/contact"
            className="text-primary-600 hover:text-primary-700 dark:text-primary-400 dark:hover:text-primary-300"
          >
            Contact us
          </a>
        </p>

        <dl className="mt-8 space-y-4">
          {pricingFaqs.map((faq) => (
            <Disclosure key={faq.question} as="div">
              {({ open }) => (
                <div className="rounded-lg border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
                  <dt>
                    <DisclosureButton className="flex w-full items-center justify-between px-6 py-4 text-left">
                      <span className="text-base font-medium text-gray-900 dark:text-white">
                        {faq.question}
                      </span>
                      <ChevronDownIcon
                        className={cn(
                          'h-5 w-5 flex-shrink-0 text-gray-500 transition-transform duration-200 dark:text-gray-400',
                          open && 'rotate-180'
                        )}
                      />
                    </DisclosureButton>
                  </dt>
                  <DisclosurePanel
                    as="dd"
                    className="px-6 pb-4 text-gray-600 dark:text-gray-300"
                  >
                    {faq.answer}
                  </DisclosurePanel>
                </div>
              )}
            </Disclosure>
          ))}
        </dl>
      </div>
    </section>
  )
}
