export interface User {
  id: number
  email: string
  name: string
  roles: string[]
  createdAt: string
}

export interface Process {
  id: number
  name: string
  description?: string
  bpmnXml?: string
  status: 'draft' | 'active' | 'archived'
  processKey: string
  version: number
  createdAt: string
  updatedAt: string
}

export interface WorkflowInstance {
  id: number
  process: Process
  status: 'active' | 'completed' | 'failed'
  variables?: Record<string, any>
  currentState?: string
  startedAt: string
  completedAt?: string
}

export interface Task {
  id: number
  instance: WorkflowInstance
  name: string
  description?: string
  status: 'pending' | 'in_progress' | 'completed'
  assignee?: User
  taskKey: string
  formData?: Record<string, any>
  priority: number
  createdAt: string
  completedAt?: string
}

export interface LoginCredentials {
  email: string
  password: string
}

export interface RegisterData {
  email: string
  password: string
  name: string
}

export interface AuthResponse {
  token: string
  user: User
}
