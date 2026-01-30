export const testUsers = {
  admin: {
    email: 'admin@example.com',
    password: 'admin123',
    name: 'Admin User',
  },
  user: {
    email: 'test@example.com',
    password: 'password123',
    name: 'Test User',
  },
}

export const testProcesses = {
  leaveApproval: {
    name: 'Leave Approval Process',
    description: 'Employee leave request approval workflow',
    processKey: 'leave_approval_e2e',
  },
  purchaseOrder: {
    name: 'Purchase Order Process',
    description: 'Purchase order approval workflow',
    processKey: 'purchase_order_e2e',
  },
}

export const testTasks = {
  reviewDocument: {
    name: 'Review Document',
    description: 'Review and approve the attached document',
    priority: 5,
  },
  approveRequest: {
    name: 'Approve Request',
    description: 'Approve the submitted request',
    priority: 3,
  },
}
