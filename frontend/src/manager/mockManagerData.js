export const dateRanges = ['Today', '7 days', 'Month']

export const kpis = {
  totalCustomers: 12540,
  active: 12200,
  suspended: 340,
  newThisPeriod: 85,
  churn: 12
}

export const revenue = {
  collected: 452300.50,
  totalDue: 512000.00,
  overdue: 18250.00,
  efficiency: 88.4,
  trend: [42000, 43000, 44000, 45000, 46000, 47000, 48000]
}

export const complaints = {
  open: 38,
  slaBreaches: 3,
  avgResolutionMins: 240,
  escalated: 5
}

export const networkImpact = {
  activeIncidents: 2,
  affectedAreas: ['Sector 4', 'POP-3'],
  avgDowntimeMins: 52
}

export const teamPerformance = [
  { agent: 'Alice', closed: 34, aht: 12 },
  { agent: 'Bob', closed: 28, aht: 15 },
  { agent: 'Carlos', closed: 22, aht: 20 }
]

export const pendingApprovals = [
  { id: 'APP-101', type: 'Discount', requester: 'Sales', amount: 25, reason: 'New enterprise customer', date: '2026-02-06' },
  { id: 'APP-102', type: 'Suspension', requester: 'Support', account: 'C-3021', reason: 'Non-payment', date: '2026-02-07' },
  { id: 'APP-103', type: 'Invoice Adjustment', requester: 'Accounts', amount: 120.50, reason: 'Prorated refund', date: '2026-02-05' }
]
