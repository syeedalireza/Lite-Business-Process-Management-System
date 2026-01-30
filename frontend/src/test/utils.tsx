import { ReactElement } from 'react'
import { render, RenderOptions } from '@testing-library/react'
import { BrowserRouter } from 'react-router-dom'
import { QueryClient, QueryClientProvider } from '@tanstack/react-query'

// Create a custom render function that includes common providers
const AllTheProviders = ({ children }: { children: React.ReactNode }) => {
  const queryClient = new QueryClient({
    defaultOptions: {
      queries: {
        retry: false,
      },
      mutations: {
        retry: false,
      },
    },
  })

  return (
    <QueryClientProvider client={queryClient}>
      <BrowserRouter>
        {children}
      </BrowserRouter>
    </QueryClientProvider>
  )
}

const customRender = (
  ui: ReactElement,
  options?: Omit<RenderOptions, 'wrapper'>
) => render(ui, { wrapper: AllTheProviders, ...options })

// Re-export everything
export * from '@testing-library/react'
export { customRender as render }

// Helper function to create mock user
export const createMockUser = () => ({
  id: 1,
  email: 'test@example.com',
  name: 'Test User',
  roles: ['ROLE_USER'],
  createdAt: new Date().toISOString(),
})

// Helper function to create mock process
export const createMockProcess = () => ({
  id: 1,
  name: 'Test Process',
  description: 'Test process description',
  processKey: 'test_process',
  status: 'active',
  version: 1,
  createdAt: new Date().toISOString(),
  updatedAt: new Date().toISOString(),
})

// Helper function to create mock task
export const createMockTask = () => ({
  id: 1,
  name: 'Test Task',
  description: 'Test task description',
  taskKey: 'test_task',
  status: 'pending',
  priority: 0,
  createdAt: new Date().toISOString(),
})
