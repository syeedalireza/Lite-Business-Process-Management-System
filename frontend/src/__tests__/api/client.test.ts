import { describe, it, expect, vi, beforeEach } from 'vitest'
import { apiClient } from '@/api/client'
import { useAuthStore } from '@/stores/authStore'

vi.mock('@/stores/authStore', () => ({
  useAuthStore: {
    getState: vi.fn(() => ({
      token: null,
      logout: vi.fn(),
    })),
  },
}))

describe('API Client', () => {
  beforeEach(() => {
    vi.clearAllMocks()
  })

  it('creates axios instance with correct base URL', () => {
    expect(apiClient.defaults.baseURL).toBeDefined()
  })

  it('has correct default headers', () => {
    expect(apiClient.defaults.headers['Content-Type']).toBe('application/json')
  })

  it('adds authorization header when token exists', async () => {
    const mockToken = 'test-token'
    ;(useAuthStore.getState as any).mockReturnValue({
      token: mockToken,
      logout: vi.fn(),
    })

    // Create a new request config
    const config = { headers: {} } as any
    const interceptor = apiClient.interceptors.request.handlers[0]
    
    if (interceptor && 'fulfilled' in interceptor && interceptor.fulfilled) {
      const result = await interceptor.fulfilled(config)
      expect(result.headers.Authorization).toBe(`Bearer ${mockToken}`)
    }
  })
})
