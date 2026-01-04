import type { JsonApiErrorResponse, JsonApiError } from '@/types/api'

/**
 * API Error class for handling JSON:API errors
 */
export class ApiError extends Error {
  constructor(
    public status: number,
    public body: JsonApiErrorResponse
  ) {
    super(body.errors[0]?.detail || 'API Error')
    this.name = 'ApiError'
  }

  get errors(): JsonApiError[] {
    return this.body.errors
  }

  get isValidationError(): boolean {
    return this.status === 422
  }

  get isUnauthorized(): boolean {
    return this.status === 401
  }

  get isForbidden(): boolean {
    return this.status === 403
  }

  get isNotFound(): boolean {
    return this.status === 404
  }

  /**
   * Get validation errors mapped by field
   */
  getFieldErrors(): Record<string, string> {
    if (!this.isValidationError) return {}

    return this.errors.reduce(
      (acc, error) => {
        const field = error.source?.pointer?.replace('/data/attributes/', '') || 'general'
        acc[field] = error.detail
        return acc
      },
      {} as Record<string, string>
    )
  }
}

/**
 * Base fetch wrapper for JSON:API requests
 */
export async function apiFetch<T>(url: string, options: RequestInit = {}): Promise<T> {
  const response = await fetch(url, {
    ...options,
    headers: {
      'Content-Type': 'application/vnd.api+json',
      Accept: 'application/vnd.api+json',
      ...options.headers,
    },
    credentials: 'include', // Send cookies for auth
  })

  // Handle no content responses
  if (response.status === 204) {
    return undefined as T
  }

  const data = await response.json()

  if (!response.ok) {
    throw new ApiError(response.status, data)
  }

  return data
}

/**
 * GET request helper
 */
export async function apiGet<T>(url: string, options?: RequestInit): Promise<T> {
  return apiFetch<T>(url, { ...options, method: 'GET' })
}

/**
 * POST request helper
 */
export async function apiPost<T>(
  url: string,
  body?: Record<string, unknown>,
  options?: RequestInit
): Promise<T> {
  return apiFetch<T>(url, {
    ...options,
    method: 'POST',
    body: body ? JSON.stringify(body) : undefined,
  })
}

/**
 * PATCH request helper
 */
export async function apiPatch<T>(
  url: string,
  body: Record<string, unknown>,
  options?: RequestInit
): Promise<T> {
  return apiFetch<T>(url, {
    ...options,
    method: 'PATCH',
    body: JSON.stringify(body),
  })
}

/**
 * DELETE request helper
 */
export async function apiDelete<T = void>(url: string, options?: RequestInit): Promise<T> {
  return apiFetch<T>(url, { ...options, method: 'DELETE' })
}

/**
 * Build URL with query parameters
 */
export function buildUrl(base: string, params?: Record<string, string | number | boolean | undefined>): string {
  if (!params) return base

  const searchParams = new URLSearchParams()

  Object.entries(params).forEach(([key, value]) => {
    if (value !== undefined && value !== null && value !== '') {
      searchParams.set(key, String(value))
    }
  })

  const queryString = searchParams.toString()
  return queryString ? `${base}?${queryString}` : base
}

/**
 * Build JSON:API request body
 */
export function buildJsonApiBody<T extends Record<string, unknown>>(
  type: string,
  attributes: T,
  id?: string
): { data: { type: string; id?: string; attributes: T } } {
  return {
    data: {
      type,
      ...(id && { id }),
      attributes,
    },
  }
}
