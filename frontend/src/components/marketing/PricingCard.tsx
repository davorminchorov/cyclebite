import { CheckIcon } from '@heroicons/react/24/outline'
import Link from 'next/link'


import { includedFeatures, pricingTiers } from './pricing-data'

export function PricingCard() {
  return (
    <section className="bg-white dark:bg-gray-950">
      <div className="mx-auto max-w-4xl px-4 py-16 sm:px-6 lg:px-8">
        <div className="rounded-2xl border border-gray-200 bg-white p-8 shadow-lg dark:border-gray-700 dark:bg-gray-800 lg:p-12">
          {/* Trial Banner */}
          <div className="mb-8 rounded-lg bg-primary-50 p-4 text-center dark:bg-primary-900/30">
            <span className="font-medium text-primary-700 dark:text-primary-300">
              30-day free trial with full access. No credit card required.
            </span>
          </div>

          <h2 className="text-2xl font-bold text-gray-900 dark:text-white">
            Usage-based pricing
          </h2>
          <p className="mt-2 text-gray-600 dark:text-gray-300">
            Pay based on the number of active customers you serve each month.
            All features included at every level.
          </p>

          {/* Pricing Tiers */}
          <div className="mt-8 overflow-hidden rounded-lg border border-gray-200 dark:border-gray-700">
            <table className="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
              <thead className="bg-gray-50 dark:bg-gray-900">
                <tr>
                  <th className="px-6 py-3 text-left text-sm font-semibold text-gray-900 dark:text-white">
                    Active Customers
                  </th>
                  <th className="px-6 py-3 text-right text-sm font-semibold text-gray-900 dark:text-white">
                    Monthly Price
                  </th>
                </tr>
              </thead>
              <tbody className="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                {pricingTiers.map((tier) => (
                  <tr
                    key={tier.customers}
                    className="transition-colors hover:bg-gray-50 dark:hover:bg-gray-700/50"
                  >
                    <td className="px-6 py-4 text-sm text-gray-700 dark:text-gray-300">
                      {tier.customers} customers
                    </td>
                    <td className="px-6 py-4 text-right text-sm font-semibold text-gray-900 dark:text-white">
                      {tier.price !== null ? (
                        <>
                          <span className="text-2xl">${tier.price}</span>
                          <span className="text-gray-500 dark:text-gray-400">
                            /mo
                          </span>
                        </>
                      ) : (
                        <Link
                          href="/contact"
                          className="text-primary-600 hover:text-primary-700 dark:text-primary-400 dark:hover:text-primary-300"
                        >
                          Contact us
                        </Link>
                      )}
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>

          {/* Included Features */}
          <div className="mt-8">
            <h3 className="text-lg font-semibold text-gray-900 dark:text-white">
              Everything included
            </h3>
            <p className="mt-1 text-sm text-gray-600 dark:text-gray-400">
              No feature gates. No add-ons. Every plan includes:
            </p>
            <ul className="mt-4 grid gap-3 sm:grid-cols-2">
              {includedFeatures.map((feature) => (
                <li key={feature} className="flex items-center gap-2">
                  <CheckIcon className="h-5 w-5 flex-shrink-0 text-primary-600 dark:text-primary-400" />
                  <span className="text-gray-700 dark:text-gray-300">
                    {feature}
                  </span>
                </li>
              ))}
            </ul>
          </div>

          {/* CTA */}
          <div className="mt-8 text-center">
            <Link
              href="/register"
              className="inline-flex items-center justify-center rounded-md bg-primary-600 px-8 py-3 text-base font-medium text-white transition-colors hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800"
            >
              Start Free Trial
            </Link>
            <p className="mt-3 text-sm text-gray-500 dark:text-gray-400">
              30 days free, then pay based on your usage
            </p>
          </div>
        </div>
      </div>
    </section>
  )
}
