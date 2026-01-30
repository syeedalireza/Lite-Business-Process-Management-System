import apiClient from './client'
import type { Process } from '../types/api'

export const processesApi = {
  getAll: async (): Promise<Process[]> => {
    const response = await apiClient.get('/processes')
    return response.data['hydra:member'] || response.data
  },

  getById: async (id: number): Promise<Process> => {
    const response = await apiClient.get(`/processes/${id}`)
    return response.data
  },

  create: async (data: Partial<Process>): Promise<Process> => {
    const response = await apiClient.post('/processes', data)
    return response.data
  },

  update: async (id: number, data: Partial<Process>): Promise<Process> => {
    const response = await apiClient.patch(`/processes/${id}`, data, {
      headers: { 'Content-Type': 'application/merge-patch+json' },
    })
    return response.data
  },

  delete: async (id: number): Promise<void> => {
    await apiClient.delete(`/processes/${id}`)
  },
}
