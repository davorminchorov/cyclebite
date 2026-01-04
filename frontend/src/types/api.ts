/**
 * JSON:API Response Types
 * Matches Laravel backend JSON:API specification
 */

export interface JsonApiResource<TAttributes> {
  type: string
  id: string
  attributes: TAttributes
  relationships?: Record<
    string,
    {
      links: {
        related: string
      }
    }
  >
}

export interface JsonApiResponse<T> {
  data: T
  links?: {
    self: string
    first?: string
    last?: string
    prev?: string
    next?: string
  }
  meta?: {
    current_page?: number
    last_page?: number
    per_page?: number
    total?: number
  }
}

export interface JsonApiError {
  status: string
  source?: {
    pointer?: string
    parameter?: string
  }
  title: string
  detail: string
}

export interface JsonApiErrorResponse {
  errors: JsonApiError[]
}

export interface PaginationMeta {
  current_page: number
  last_page: number
  per_page: number
  total: number
}

export interface PaginatedResponse<T> {
  data: T[]
  meta: PaginationMeta
  links: {
    self: string
    first: string
    last: string
    prev: string | null
    next: string | null
  }
}
