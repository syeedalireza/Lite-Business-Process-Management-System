import { useQuery } from '@tanstack/react-query'
import { processesApi } from '../api/processes'
import { tasksApi } from '../api/tasks'
import { Workflow, ListTodo, CheckCircle, Clock } from 'lucide-react'

export default function DashboardPage() {
  const { data: processes, isLoading: processesLoading } = useQuery({
    queryKey: ['processes'],
    queryFn: processesApi.getAll,
  })

  const { data: tasks, isLoading: tasksLoading } = useQuery({
    queryKey: ['tasks'],
    queryFn: tasksApi.getAll,
  })

  const activeProcesses = processes?.filter((p) => p.status === 'active').length || 0
  const pendingTasks = tasks?.filter((t) => t.status === 'pending').length || 0
  const completedTasks = tasks?.filter((t) => t.status === 'completed').length || 0

  return (
    <div className="space-y-6">
      <h1 className="text-3xl font-bold text-gray-900">Dashboard</h1>

      {/* Stats */}
      <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div className="bg-white rounded-lg shadow p-6">
          <div className="flex items-center justify-between">
            <div>
              <p className="text-sm font-medium text-gray-600">Active Processes</p>
              <p className="text-3xl font-bold text-primary mt-2">{activeProcesses}</p>
            </div>
            <Workflow className="text-primary" size={40} />
          </div>
        </div>

        <div className="bg-white rounded-lg shadow p-6">
          <div className="flex items-center justify-between">
            <div>
              <p className="text-sm font-medium text-gray-600">Pending Tasks</p>
              <p className="text-3xl font-bold text-orange-500 mt-2">{pendingTasks}</p>
            </div>
            <Clock className="text-orange-500" size={40} />
          </div>
        </div>

        <div className="bg-white rounded-lg shadow p-6">
          <div className="flex items-center justify-between">
            <div>
              <p className="text-sm font-medium text-gray-600">Completed Tasks</p>
              <p className="text-3xl font-bold text-green-500 mt-2">{completedTasks}</p>
            </div>
            <CheckCircle className="text-green-500" size={40} />
          </div>
        </div>
      </div>

      {/* Recent Activity */}
      <div className="bg-white rounded-lg shadow">
        <div className="px-6 py-4 border-b">
          <h2 className="text-xl font-semibold text-gray-900">Recent Activity</h2>
        </div>
        <div className="p-6">
          {processesLoading || tasksLoading ? (
            <p className="text-gray-500">Loading...</p>
          ) : (
            <p className="text-gray-500">
              Welcome to Lite BPMS! Start by creating a new process or check your tasks.
            </p>
          )}
        </div>
      </div>
    </div>
  )
}
