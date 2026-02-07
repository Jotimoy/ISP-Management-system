export const adminUser = { name: 'Super Admin', role: 'super_admin' }

export const systemHealth = {
  uptime: '72 days',
  cpu: 32, // percent
  memory: 58, // percent
  alerts: 2
}

export const billingOverview = {
  totalDue: 12450.50,
  overdue: 4200.00,
  invoicesToday: 12
}

export const ticketsOverview = {
  open: 18,
  inProgress: 7,
  slaBreaches: 2
}

export const networkStatus = {
  nodesUp: 28,
  nodesDown: 1,
  lastIncident: '2026-02-06 14:22'
}

export const actionItems = [
  { id: 'C-1001', type: 'Customer', action: 'Confirm install', priority: 'high', assigned: 'Field Team' },
  { id: 'B-442', type: 'Billing', action: 'Resolve failed payment', priority: 'medium', assigned: 'Billing' },
  { id: 'T-87', type: 'Ticket', action: 'Assign to tech', priority: 'high', assigned: 'Support' }
]

export const alerts = [
  { id: 'A-9001', severity: 'critical', title: 'Core Router Down', message: 'Core router in POP-3 is unreachable. Packet loss > 80%.', timestamp: '2026-02-07 09:12', source: 'POP-3' },
  { id: 'A-9002', severity: 'warning', title: 'Billing Queue Delay', message: 'Batch billing job delayed by 45 minutes.', timestamp: '2026-02-07 08:05', source: 'Billing Service' },
  { id: 'A-9003', severity: 'info', title: 'Maintenance Window', message: 'Planned maintenance scheduled for 2026-02-10 02:00-04:00.', timestamp: '2026-02-06 17:30', source: 'Scheduler' }
]
