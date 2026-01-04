export interface DashboardStats {
  ordersToday: number
  ordersTodayChange: number
  pendingApprovals: number
  activeCustomers: number
  activeCustomersChange: number
  revenueThisMonth: number
  revenueThisMonthChange: number
}

export interface RecentOrder {
  id: string
  customerName: string
  status: 'placed' | 'confirmed' | 'in_preparation' | 'ready' | 'delivered' | 'completed' | 'cancelled'
  total: number
  createdAt: string
}

export interface UpcomingMenu {
  id: string
  name: string
  status: 'draft' | 'pending_review' | 'approved' | 'published'
  startsOn: string
  cycleLengthDays: number
}
