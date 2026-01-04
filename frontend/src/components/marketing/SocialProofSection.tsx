const metrics = [
  {
    value: '5+',
    label: 'Hours saved per week',
    description: 'on menu planning',
  },
  {
    value: '90%',
    label: 'Fewer menu errors',
    description: 'and conflicts',
  },
  {
    value: '3x',
    label: 'More menus managed',
    description: 'with the same team',
  },
]

export function SocialProofSection() {
  return (
    <section className="bg-gray-50 dark:bg-gray-900">
      <div className="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div className="grid gap-8 sm:grid-cols-3">
          {metrics.map((metric) => (
            <div key={metric.label} className="text-center">
              <div className="text-4xl font-bold text-primary-600 dark:text-primary-400 sm:text-5xl">
                {metric.value}
              </div>
              <div className="mt-2 text-lg font-semibold text-gray-900 dark:text-white">
                {metric.label}
              </div>
              <div className="text-sm text-gray-500 dark:text-gray-400">
                {metric.description}
              </div>
            </div>
          ))}
        </div>
      </div>
    </section>
  )
}
