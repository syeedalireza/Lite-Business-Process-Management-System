import { describe, it, expect, vi, beforeEach } from 'vitest'
import { render, screen, fireEvent } from '@/test/utils'
import { useAuthStore } from '@/stores/authStore'
import Layout from '@/components/layout/Layout'

// Mock the auth store
vi.mock('@/stores/authStore', () => ({
  useAuthStore: vi.fn(),
}))

// Mock react-router-dom
const mockNavigate = vi.fn()
vi.mock('react-router-dom', async () => {
  const actual = await vi.importActual('react-router-dom')
  return {
    ...actual,
    useNavigate: () => mockNavigate,
    Outlet: () => <div data-testid="outlet">Outlet Content</div>,
  }
})

describe('Layout', () => {
  beforeEach(() => {
    vi.clearAllMocks()
  })

  it('renders layout with user information', () => {
    (useAuthStore as any).mockReturnValue({
      user: { name: 'John Doe', email: 'john@example.com' },
      logout: vi.fn(),
    })

    render(<Layout />)

    expect(screen.getByText(/Welcome/i)).toBeInTheDocument()
    expect(screen.getByText(/John Doe/i)).toBeInTheDocument()
  })

  it('renders navigation links', () => {
    (useAuthStore as any).mockReturnValue({
      user: { name: 'Test User', email: 'test@example.com' },
      logout: vi.fn(),
    })

    render(<Layout />)

    expect(screen.getByText('Dashboard')).toBeInTheDocument()
    expect(screen.getByText('Processes')).toBeInTheDocument()
    expect(screen.getByText('My Tasks')).toBeInTheDocument()
  })

  it('calls logout and navigates when logout button is clicked', () => {
    const mockLogout = vi.fn()
    (useAuthStore as any).mockReturnValue({
      user: { name: 'Test User', email: 'test@example.com' },
      logout: mockLogout,
    })

    render(<Layout />)

    const logoutButton = screen.getByRole('button', { name: /logout/i })
    fireEvent.click(logoutButton)

    expect(mockLogout).toHaveBeenCalledTimes(1)
    expect(mockNavigate).toHaveBeenCalledWith('/login')
  })

  it('renders Lite BPMS title', () => {
    (useAuthStore as any).mockReturnValue({
      user: { name: 'Test User', email: 'test@example.com' },
      logout: vi.fn(),
    })

    render(<Layout />)

    expect(screen.getByText('Lite BPMS')).toBeInTheDocument()
  })

  it('renders outlet for nested routes', () => {
    (useAuthStore as any).mockReturnValue({
      user: { name: 'Test User', email: 'test@example.com' },
      logout: vi.fn(),
    })

    render(<Layout />)

    expect(screen.getByTestId('outlet')).toBeInTheDocument()
  })
})
