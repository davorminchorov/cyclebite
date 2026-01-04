import { apiPost, apiGet } from '@/lib/api/client'
import type { JsonApiResponse } from '@/types/api'
import type { User } from '@/types/auth'

const API_BASE = '/api/v1/auth'

interface UserAttributes {
  email: string
  name: string
  role: string
  tenant_id: string
}

interface AuthTokenAttributes {
  token: string
}

/**
 * Auth API functions for client-side use
 */
export const authApi = {
  /**
   * Get current authenticated user
   */
  me: async (): Promise<JsonApiResponse<{ id: string; type: string; attributes: UserAttributes }>> => {
    return apiGet(`${API_BASE}/me`)
  },

  /**
   * Logout current user
   */
  logout: async (): Promise<void> => {
    return apiPost(`${API_BASE}/logout`)
  },

  /**
   * Refresh auth token
   */
  refresh: async (): Promise<JsonApiResponse<{ id: string; type: string; attributes: AuthTokenAttributes }>> => {
    return apiPost(`${API_BASE}/refresh`)
  },
}

/**
 * Transform API user to User type
 */
export function transformUser(data: { id: string; attributes: UserAttributes }): User {
  return {
    id: data.id,
    email: data.attributes.email,
    name: data.attributes.name,
    role: data.attributes.role as User['role'],
    tenantId: data.attributes.tenant_id,
  }
}
