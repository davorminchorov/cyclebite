import { CheckIcon } from '@heroicons/react/24/outline'
import Image from 'next/image'

import { cn } from '@/lib/utils/cn'

interface FeatureDetailSectionProps {
  feature: {
    id: string
    name: string
    headline: string
    description: string
    benefits: string[]
    image: string
  }
  reversed?: boolean
}

export function FeatureDetailSection({
  feature,
  reversed = false,
}: FeatureDetailSectionProps) {
  return (
    <section
      id={feature.id}
      className="scroll-mt-20 border-b border-gray-100 bg-white dark:border-gray-800 dark:bg-surface-dark"
    >
      <div className="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">
        <div
          className={cn(
            'grid items-center gap-12 lg:grid-cols-2 lg:gap-16',
            reversed && 'lg:[&>*:first-child]:order-2'
          )}
        >
          {/* Content */}
          <div>
            <span className="text-sm font-semibold uppercase tracking-wide text-primary-600 dark:text-primary-400">
              {feature.name}
            </span>
            <h2 className="mt-2 text-3xl font-bold text-gray-900 dark:text-white sm:text-4xl">
              {feature.headline}
            </h2>
            <p className="mt-4 text-lg text-gray-600 dark:text-gray-300">
              {feature.description}
            </p>
            <ul className="mt-8 space-y-4">
              {feature.benefits.map((benefit) => (
                <li key={benefit} className="flex items-start gap-3">
                  <span className="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-primary-100 dark:bg-primary-900">
                    <CheckIcon className="h-4 w-4 text-primary-600 dark:text-primary-400" />
                  </span>
                  <span className="text-gray-700 dark:text-gray-200">
                    {benefit}
                  </span>
                </li>
              ))}
            </ul>
          </div>

          {/* Image */}
          <div>
            <div className="overflow-hidden rounded-xl border border-gray-200 shadow-lg dark:border-gray-700">
              <Image
                src={feature.image}
                alt={`${feature.name} screenshot`}
                width={800}
                height={600}
                className="w-full"
              />
            </div>
          </div>
        </div>
      </div>
    </section>
  )
}
