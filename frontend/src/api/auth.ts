import apiClient from './client'
import type { LoginCredentials, RegisterData, AuthResponse } from '../types/api'

export const authApi = {
  login: async (credentials: LoginCredentials): Promise<AuthResponse> => {
    const response = await apiClient.post('/auth/login', credentials)
    return response.data
  },

  register: async (data: RegisterData): Promise<{ message: string; user: any }> => {
    const response = await apiClient.post('/auth/register', data)
    return response.data
  },
}
