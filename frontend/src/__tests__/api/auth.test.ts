import { describe, it, expect, vi } from 'vitest'
import { authApi } from '@/api/auth'
import apiClient from '@/api/client'

vi.mock('@/api/client', () => ({
  default: {
    post: vi.fn(),
  },
}))

describe('authApi', () => {
  it('calls login endpoint with credentials', async () => {
    const credentials = { email: 'test@example.com', password: 'password123' }
    const mockResponse = {
      data: {
        user: { id: 1, email: 'test@example.com', name: 'Test User' },
        token: 'mock-token',
      },
    }

    ;(apiClient.post as any).mockResolvedValue(mockResponse)

    const result = await authApi.login(credentials)

    expect(apiClient.post).toHaveBeenCalledWith('/auth/login', credentials)
    expect(result).toEqual(mockResponse.data)
  })

  it('calls register endpoint with user data', async () => {
    const userData = {
      email: 'new@example.com',
      name: 'New User',
      password: 'password123',
    }
    const mockResponse = {
      data: {
        message: 'User registered successfully',
        user: { id: 1, email: 'new@example.com', name: 'New User' },
      },
    }

    ;(apiClient.post as any).mockResolvedValue(mockResponse)

    const result = await authApi.register(userData)

    expect(apiClient.post).toHaveBeenCalledWith('/auth/register', userData)
    expect(result).toEqual(mockResponse.data)
  })
})
