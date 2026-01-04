import { http, HttpResponse } from 'msw'

const API_BASE = '/api/v1'

// Mock data
export const mockRecipes = [
  {
    type: 'recipes',
    id: '1',
    attributes: {
      name: 'Caesar Salad',
      description: 'Fresh romaine with parmesan and caesar dressing',
      base_price: 1200,
      is_active: true,
      created_at: '2024-01-01T00:00:00Z',
      updated_at: '2024-01-01T00:00:00Z',
    },
  },
  {
    type: 'recipes',
    id: '2',
    attributes: {
      name: 'Grilled Chicken',
      description: 'Herb-marinated grilled chicken breast',
      base_price: 1800,
      is_active: true,
      created_at: '2024-01-01T00:00:00Z',
      updated_at: '2024-01-01T00:00:00Z',
    },
  },
]

export const mockCategories = [
  {
    type: 'categories',
    id: '1',
    attributes: {
      name: 'Appetizers',
      description: 'Starters and small plates',
      sort_order: 1,
    },
  },
  {
    type: 'categories',
    id: '2',
    attributes: {
      name: 'Main Courses',
      description: 'Entrees and main dishes',
      sort_order: 2,
    },
  },
]

export const mockUser = {
  type: 'users',
  id: '1',
  attributes: {
    name: 'Test User',
    email: 'test@example.com',
    role: 'admin',
    tenant_id: 'tenant-1',
  },
}

// Handlers
export const handlers = [
  // Auth
  http.get(`${API_BASE}/auth/me`, () => {
    return HttpResponse.json({
      data: mockUser,
    })
  }),

  http.post(`${API_BASE}/auth/login`, async ({ request }) => {
    const body = (await request.json()) as { data: { attributes: { email: string; password: string } } }
    const { email } = body.data.attributes

    if (email === 'test@example.com') {
      return HttpResponse.json({
        data: {
          type: 'auth',
          attributes: {
            token: 'mock-token-12345',
            user: mockUser,
          },
        },
      })
    }

    return HttpResponse.json(
      {
        errors: [
          {
            status: '401',
            title: 'Unauthorized',
            detail: 'Invalid credentials',
          },
        ],
      },
      { status: 401 }
    )
  }),

  // Recipes
  http.get(`${API_BASE}/recipes`, () => {
    return HttpResponse.json({
      data: mockRecipes,
      meta: {
        current_page: 1,
        last_page: 1,
        per_page: 15,
        total: mockRecipes.length,
      },
    })
  }),

  http.get(`${API_BASE}/recipes/:id`, ({ params }) => {
    const recipe = mockRecipes.find((r) => r.id === params.id)

    if (!recipe) {
      return HttpResponse.json(
        {
          errors: [
            {
              status: '404',
              title: 'Not Found',
              detail: 'Recipe not found',
            },
          ],
        },
        { status: 404 }
      )
    }

    return HttpResponse.json({ data: recipe })
  }),

  // Categories
  http.get(`${API_BASE}/categories`, () => {
    return HttpResponse.json({
      data: mockCategories,
    })
  }),
]
