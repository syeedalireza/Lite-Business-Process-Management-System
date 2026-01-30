import { describe, it, expect, vi } from 'vitest'
import { render, screen, waitFor } from '@/test/utils'
import DashboardPage from '@/pages/DashboardPage'
import { processesApi } from '@/api/processes'
import { tasksApi } from '@/api/tasks'

vi.mock('@/api/processes', () => ({
  processesApi: {
    getAll: vi.fn(),
  },
}))

vi.mock('@/api/tasks', () => ({
  tasksApi: {
    getAll: vi.fn(),
  },
}))

describe('DashboardPage', () => {
  it('renders dashboard title', () => {
    ;(processesApi.getAll as any).mockResolvedValue([])
    ;(tasksApi.getAll as any).mockResolvedValue([])

    render(<DashboardPage />)

    expect(screen.getByText('Dashboard')).toBeInTheDocument()
  })

  it('displays statistics correctly', async () => {
    const mockProcesses = [
      { id: 1, status: 'active' },
      { id: 2, status: 'active' },
      { id: 3, status: 'draft' },
    ]

    const mockTasks = [
      { id: 1, status: 'pending' },
      { id: 2, status: 'completed' },
      { id: 3, status: 'completed' },
    ]

    ;(processesApi.getAll as any).mockResolvedValue(mockProcesses)
    ;(tasksApi.getAll as any).mockResolvedValue(mockTasks)

    render(<DashboardPage />)

    await waitFor(() => {
      expect(screen.getByText('Active Processes')).toBeInTheDocument()
      expect(screen.getByText('2')).toBeInTheDocument() // 2 active processes
      expect(screen.getByText('1')).toBeInTheDocument() // 1 pending task
    })
  })
})
