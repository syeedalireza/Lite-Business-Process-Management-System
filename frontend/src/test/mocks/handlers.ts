import { http, HttpResponse } from 'msw'

const API_URL = 'http://localhost/api'

export const handlers = [
  // Auth endpoints
  http.post(`${API_URL}/auth/register`, async ({ request }) => {
    const body = await request.json() as any
    
    return HttpResponse.json({
      message: 'User registered successfully',
      user: {
        id: 1,
        email: body.email,
        name: body.name,
      },
    }, { status: 201 })
  }),

  http.post(`${API_URL}/auth/login`, async ({ request }) => {
    const body = await request.json() as any
    
    if (body.email === 'test@example.com' && body.password === 'password') {
      return HttpResponse.json({
        token: 'mock-jwt-token',
        user: {
          id: 1,
          email: 'test@example.com',
          name: 'Test User',
        },
      })
    }
    
    return HttpResponse.json(
      { message: 'Invalid credentials' },
      { status: 401 }
    )
  }),

  // Process endpoints
  http.get(`${API_URL}/processes`, () => {
    return HttpResponse.json([
      {
        id: 1,
        name: 'Leave Approval',
        description: 'Employee leave request approval',
        processKey: 'leave_approval',
        status: 'active',
        version: 1,
      },
      {
        id: 2,
        name: 'Purchase Order',
        description: 'Purchase order approval process',
        processKey: 'purchase_order',
        status: 'active',
        version: 1,
      },
    ])
  }),

  http.post(`${API_URL}/processes`, async ({ request }) => {
    const body = await request.json() as any
    
    return HttpResponse.json({
      id: 3,
      ...body,
      createdAt: new Date().toISOString(),
      updatedAt: new Date().toISOString(),
    }, { status: 201 })
  }),

  // Task endpoints
  http.get(`${API_URL}/tasks`, () => {
    return HttpResponse.json([
      {
        id: 1,
        name: 'Review Document',
        description: 'Please review the attached document',
        taskKey: 'review_doc_001',
        status: 'pending',
        priority: 5,
      },
      {
        id: 2,
        name: 'Approve Request',
        description: 'Approve leave request',
        taskKey: 'approve_req_001',
        status: 'in_progress',
        priority: 3,
      },
    ])
  }),

  // User endpoints
  http.get(`${API_URL}/users`, () => {
    return HttpResponse.json([
      {
        id: 1,
        email: 'user1@example.com',
        name: 'User One',
        roles: ['ROLE_USER'],
      },
      {
        id: 2,
        email: 'user2@example.com',
        name: 'User Two',
        roles: ['ROLE_USER', 'ROLE_ADMIN'],
      },
    ])
  }),
]

// Error handlers for testing error scenarios
export const errorHandlers = [
  http.get(`${API_URL}/processes`, () => {
    return HttpResponse.json(
      { message: 'Internal server error' },
      { status: 500 }
    )
  }),

  http.post(`${API_URL}/auth/login`, () => {
    return HttpResponse.json(
      { message: 'Invalid credentials' },
      { status: 401 }
    )
  }),
]
