import { describe, it, expect, beforeEach } from 'vitest'
import { useAuthStore } from '@/stores/authStore'

describe('authStore', () => {
  beforeEach(() => {
    // Reset store before each test
    useAuthStore.getState().logout()
  })

  it('has correct initial state', () => {
    const state = useAuthStore.getState()

    expect(state.user).toBeNull()
    expect(state.token).toBeNull()
    expect(state.isAuthenticated).toBe(false)
  })

  it('sets authentication state', () => {
    const mockUser = { id: 1, email: 'test@example.com', name: 'Test User' }
    const mockToken = 'mock-jwt-token'

    useAuthStore.getState().setAuth(mockUser, mockToken)

    const state = useAuthStore.getState()
    expect(state.user).toEqual(mockUser)
    expect(state.token).toBe(mockToken)
    expect(state.isAuthenticated).toBe(true)
  })

  it('clears authentication state on logout', () => {
    const mockUser = { id: 1, email: 'test@example.com', name: 'Test User' }
    const mockToken = 'mock-jwt-token'

    // First set auth
    useAuthStore.getState().setAuth(mockUser, mockToken)
    expect(useAuthStore.getState().isAuthenticated).toBe(true)

    // Then logout
    useAuthStore.getState().logout()

    const state = useAuthStore.getState()
    expect(state.user).toBeNull()
    expect(state.token).toBeNull()
    expect(state.isAuthenticated).toBe(false)
  })

  it('maintains state after multiple setAuth calls', () => {
    const user1 = { id: 1, email: 'user1@example.com', name: 'User One' }
    const user2 = { id: 2, email: 'user2@example.com', name: 'User Two' }

    useAuthStore.getState().setAuth(user1, 'token1')
    expect(useAuthStore.getState().user).toEqual(user1)

    useAuthStore.getState().setAuth(user2, 'token2')
    expect(useAuthStore.getState().user).toEqual(user2)
    expect(useAuthStore.getState().token).toBe('token2')
  })
})
