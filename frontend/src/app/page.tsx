import { Button } from '@/components/ui/Button'

export default function Home() {
  return (
    <main className="min-h-screen bg-gray-50 p-8">
      <div className="mx-auto max-w-4xl">
        <h1 className="text-3xl font-bold text-gray-900">CycleBite Frontend</h1>
        <p className="mt-2 text-gray-600">
          Frontend infrastructure is set up and ready for development.
        </p>

        {/* Design System Preview */}
        <section className="mt-8">
          <h2 className="text-xl font-semibold text-gray-900">Design System Preview</h2>

          {/* Colors */}
          <div className="mt-4">
            <h3 className="text-sm font-medium text-gray-700">Primary Colors</h3>
            <div className="mt-2 flex gap-2">
              <div className="h-10 w-10 rounded-md bg-primary-100" title="primary-100" />
              <div className="h-10 w-10 rounded-md bg-primary-300" title="primary-300" />
              <div className="h-10 w-10 rounded-md bg-primary-500" title="primary-500" />
              <div className="h-10 w-10 rounded-md bg-primary-700" title="primary-700" />
              <div className="h-10 w-10 rounded-md bg-primary-900" title="primary-900" />
            </div>
          </div>

          <div className="mt-4">
            <h3 className="text-sm font-medium text-gray-700">Secondary Colors</h3>
            <div className="mt-2 flex gap-2">
              <div className="h-10 w-10 rounded-md bg-secondary-100" title="secondary-100" />
              <div className="h-10 w-10 rounded-md bg-secondary-300" title="secondary-300" />
              <div className="h-10 w-10 rounded-md bg-secondary-500" title="secondary-500" />
              <div className="h-10 w-10 rounded-md bg-secondary-700" title="secondary-700" />
              <div className="h-10 w-10 rounded-md bg-secondary-900" title="secondary-900" />
            </div>
          </div>

          <div className="mt-4">
            <h3 className="text-sm font-medium text-gray-700">Semantic Colors</h3>
            <div className="mt-2 flex gap-2">
              <div className="h-10 w-10 rounded-md bg-success" title="success" />
              <div className="h-10 w-10 rounded-md bg-warning" title="warning" />
              <div className="h-10 w-10 rounded-md bg-error" title="error" />
              <div className="h-10 w-10 rounded-md bg-info" title="info" />
            </div>
          </div>

          {/* Buttons */}
          <div className="mt-6">
            <h3 className="text-sm font-medium text-gray-700">Buttons</h3>
            <div className="mt-2 flex flex-wrap gap-4">
              <Button variant="primary">Primary</Button>
              <Button variant="secondary">Secondary</Button>
              <Button variant="danger">Danger</Button>
              <Button variant="ghost">Ghost</Button>
              <Button variant="primary" loading>
                Loading
              </Button>
              <Button variant="primary" disabled>
                Disabled
              </Button>
            </div>
          </div>

          <div className="mt-4">
            <h3 className="text-sm font-medium text-gray-700">Button Sizes</h3>
            <div className="mt-2 flex items-center gap-4">
              <Button size="sm">Small</Button>
              <Button size="md">Medium</Button>
              <Button size="lg">Large</Button>
            </div>
          </div>

          {/* Typography */}
          <div className="mt-6">
            <h3 className="text-sm font-medium text-gray-700">Typography</h3>
            <div className="mt-2 space-y-2">
              <p className="text-3xl font-bold">Page Title (3xl bold)</p>
              <p className="text-xl font-semibold">Section Heading (xl semibold)</p>
              <p className="text-lg font-semibold">Card Title (lg semibold)</p>
              <p className="text-base">Body Text (base)</p>
              <p className="text-sm text-gray-500">Small/Helper Text (sm)</p>
              <p className="price">$12.99 (Price - Monospace)</p>
            </div>
          </div>
        </section>

        {/* Tech Stack */}
        <section className="mt-12 rounded-lg border border-gray-200 bg-white p-6">
          <h2 className="text-xl font-semibold text-gray-900">Tech Stack Installed</h2>
          <ul className="mt-4 space-y-2 text-sm text-gray-600">
            <li>Next.js 16 with App Router</li>
            <li>TypeScript (strict mode)</li>
            <li>Tailwind CSS v4 with design system</li>
            <li>TanStack Query v5</li>
            <li>Zustand v5</li>
            <li>React Hook Form + Zod</li>
            <li>Headless UI + Heroicons</li>
            <li>Laravel Echo + Pusher</li>
            <li>Vitest + Testing Library</li>
          </ul>
        </section>
      </div>
    </main>
  )
}
