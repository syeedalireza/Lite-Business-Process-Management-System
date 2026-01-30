import apiClient from './client'
import type { Task } from '../types/api'

export const tasksApi = {
  getAll: async (): Promise<Task[]> => {
    const response = await apiClient.get('/tasks')
    return response.data['hydra:member'] || response.data
  },

  getById: async (id: number): Promise<Task> => {
    const response = await apiClient.get(`/tasks/${id}`)
    return response.data
  },

  update: async (id: number, data: Partial<Task>): Promise<Task> => {
    const response = await apiClient.patch(`/tasks/${id}`, data, {
      headers: { 'Content-Type': 'application/merge-patch+json' },
    })
    return response.data
  },

  complete: async (id: number): Promise<Task> => {
    const response = await apiClient.patch(
      `/tasks/${id}`,
      { status: 'completed', completedAt: new Date().toISOString() },
      { headers: { 'Content-Type': 'application/merge-patch+json' } }
    )
    return response.data
  },
}
