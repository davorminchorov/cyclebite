/**
 * Authentication Types
 */

export type UserRole = 'admin' | 'menu_manager' | 'sales_manager' | 'kitchen_staff'

export interface User {
  id: string
  email: string
  name: string
  role: UserRole
  tenantId: string | null
}

export interface Session {
  user: User | null
  isAuthenticated: boolean
}

export interface LoginCredentials {
  email: string
  password: string
}

export interface RegisterData {
  name: string
  email: string
  password: string
  password_confirmation: string
}

export interface CustomerUser {
  id: string
  email: string
  name: string
  tenantId: string
  phone?: string
  address?: string
}

export interface CustomerSession {
  customer: CustomerUser | null
  isAuthenticated: boolean
}
