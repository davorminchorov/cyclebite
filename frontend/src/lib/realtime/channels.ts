/**
 * Channel name generators for Laravel Echo subscriptions.
 * These match the channel definitions in the Laravel backend.
 */

export const channels = {
  /**
   * Tenant-specific channel for organization-wide events.
   * Events: order.status.changed, menu.status.changed, etc.
   */
  tenant: (tenantId: string) => `tenant.${tenantId}`,

  /**
   * User-specific channel for personal notifications.
   * Events: notification
   */
  user: (userId: string) => `user.${userId}`,

  /**
   * Kitchen display channel for real-time order updates.
   * Events: order.created, order.status.changed, order.cancelled
   */
  kitchen: (tenantId: string) => `kitchen.${tenantId}`,

  /**
   * Customer portal channel for order status updates.
   * Events: order.status.changed, menu.published
   */
  customerPortal: (tenantId: string, customerId: string) =>
    `customer.${tenantId}.${customerId}`,
}

/**
 * Event names for Laravel Echo subscriptions.
 * Prefixed with '.' for Laravel broadcast event naming convention.
 */
export const events = {
  // Order events
  orderCreated: '.order.created',
  orderStatusChanged: '.order.status.changed',
  orderCancelled: '.order.cancelled',

  // Menu events
  menuStatusChanged: '.menu.status.changed',
  menuPublished: '.menu.published',

  // Notification events
  notification: '.notification',

  // Approval queue events
  approvalRequired: '.approval.required',
  approvalCompleted: '.approval.completed',
}
