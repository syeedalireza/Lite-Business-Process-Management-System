<?php

namespace App\Tests\Unit\Repository;

use App\Entity\Task;
use App\Entity\User;
use App\Entity\Process;
use App\Entity\WorkflowInstance;
use App\Repository\TaskRepository;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

/**
 * Unit tests for TaskRepository
 * Tests task-specific query methods
 */
class TaskRepositoryTest extends KernelTestCase
{
    private TaskRepository $repository;
    private $entityManager;

    protected function setUp(): void
    {
        $kernel = self::bootKernel();
        $this->entityManager = $kernel->getContainer()
            ->get('doctrine')
            ->getManager();
        
        $this->repository = $this->entityManager->getRepository(Task::class);
        
        // Clean database before each test
        $this->cleanDatabase();
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        $this->cleanDatabase();
        $this->entityManager->close();
        $this->entityManager = null;
    }

    private function cleanDatabase(): void
    {
        $connection = $this->entityManager->getConnection();
        $connection->executeStatement('DELETE FROM tasks');
        $connection->executeStatement('DELETE FROM workflow_instances');
        $connection->executeStatement('DELETE FROM processes');
        $connection->executeStatement('DELETE FROM users');
    }

    /**
     * Test repository can be instantiated
     */
    public function testRepositoryCanBeInstantiated(): void
    {
        $this->assertInstanceOf(TaskRepository::class, $this->repository);
    }

    /**
     * Test finding user tasks
     */
    public function testFindUserTasks(): void
    {
        $user = $this->createUser('test@example.com', 'Test User');
        $process = $this->createProcess('Test Process', 'test_process');
        $instance = $this->createWorkflowInstance($process);
        
        $task1 = $this->createTask('Task 1', $instance, $user, 'pending', 5);
        $task2 = $this->createTask('Task 2', $instance, $user, 'in_progress', 3);
        $task3 = $this->createTask('Task 3', $instance, $user, 'completed', 1);
        
        $this->entityManager->flush();
        
        $userTasks = $this->repository->findUserTasks($user);
        
        // Should return only non-completed tasks
        $this->assertCount(2, $userTasks);
        
        // Should be ordered by priority DESC, then createdAt ASC
        $this->assertEquals('Task 1', $userTasks[0]->getName());
        $this->assertEquals(5, $userTasks[0]->getPriority());
    }

    /**
     * Test user tasks excludes completed tasks
     */
    public function testFindUserTasksExcludesCompletedTasks(): void
    {
        $user = $this->createUser('test@example.com', 'Test User');
        $process = $this->createProcess('Test Process', 'test_process');
        $instance = $this->createWorkflowInstance($process);
        
        $pendingTask = $this->createTask('Pending Task', $instance, $user, 'pending');
        $completedTask = $this->createTask('Completed Task', $instance, $user, 'completed');
        
        $this->entityManager->flush();
        
        $userTasks = $this->repository->findUserTasks($user);
        
        $this->assertCount(1, $userTasks);
        $this->assertEquals('Pending Task', $userTasks[0]->getName());
    }

    /**
     * Test user tasks are ordered by priority descending
     */
    public function testUserTasksAreOrderedByPriorityDesc(): void
    {
        $user = $this->createUser('test@example.com', 'Test User');
        $process = $this->createProcess('Test Process', 'test_process');
        $instance = $this->createWorkflowInstance($process);
        
        $lowPriority = $this->createTask('Low', $instance, $user, 'pending', 1);
        $highPriority = $this->createTask('High', $instance, $user, 'pending', 10);
        $mediumPriority = $this->createTask('Medium', $instance, $user, 'pending', 5);
        
        $this->entityManager->flush();
        
        $userTasks = $this->repository->findUserTasks($user);
        
        $this->assertEquals('High', $userTasks[0]->getName());
        $this->assertEquals('Medium', $userTasks[1]->getName());
        $this->assertEquals('Low', $userTasks[2]->getName());
    }

    /**
     * Test finding tasks by status
     */
    public function testFindByStatus(): void
    {
        $user = $this->createUser('test@example.com', 'Test User');
        $process = $this->createProcess('Test Process', 'test_process');
        $instance = $this->createWorkflowInstance($process);
        
        $task1 = $this->createTask('Pending Task', $instance, $user, 'pending');
        $task2 = $this->createTask('In Progress Task', $instance, $user, 'in_progress');
        
        $this->entityManager->flush();
        
        $pendingTasks = $this->repository->findBy(['status' => 'pending']);
        $inProgressTasks = $this->repository->findBy(['status' => 'in_progress']);
        
        $this->assertCount(1, $pendingTasks);
        $this->assertCount(1, $inProgressTasks);
    }

    /**
     * Test finding tasks by assignee
     */
    public function testFindByAssignee(): void
    {
        $user1 = $this->createUser('user1@example.com', 'User 1');
        $user2 = $this->createUser('user2@example.com', 'User 2');
        $process = $this->createProcess('Test Process', 'test_process');
        $instance = $this->createWorkflowInstance($process);
        
        $task1 = $this->createTask('User 1 Task', $instance, $user1);
        $task2 = $this->createTask('User 2 Task', $instance, $user2);
        
        $this->entityManager->flush();
        
        $user1Tasks = $this->repository->findBy(['assignee' => $user1]);
        $user2Tasks = $this->repository->findBy(['assignee' => $user2]);
        
        $this->assertCount(1, $user1Tasks);
        $this->assertCount(1, $user2Tasks);
        $this->assertEquals('User 1 Task', $user1Tasks[0]->getName());
    }

    /**
     * Test counting tasks by status
     */
    public function testCountTasksByStatus(): void
    {
        $user = $this->createUser('test@example.com', 'Test User');
        $process = $this->createProcess('Test Process', 'test_process');
        $instance = $this->createWorkflowInstance($process);
        
        for ($i = 1; $i <= 3; $i++) {
            $this->createTask("Pending Task $i", $instance, $user, 'pending');
        }
        
        for ($i = 1; $i <= 2; $i++) {
            $this->createTask("Completed Task $i", $instance, $user, 'completed');
        }
        
        $this->entityManager->flush();
        
        $pendingCount = $this->repository->count(['status' => 'pending']);
        $completedCount = $this->repository->count(['status' => 'completed']);
        
        $this->assertEquals(3, $pendingCount);
        $this->assertEquals(2, $completedCount);
    }

    /**
     * Helper method to create user
     */
    private function createUser(string $email, string $name): User
    {
        $user = new User();
        $user->setEmail($email);
        $user->setName($name);
        $user->setPassword('password');
        $this->entityManager->persist($user);
        return $user;
    }

    /**
     * Helper method to create process
     */
    private function createProcess(string $name, string $key): Process
    {
        $process = new Process();
        $process->setName($name);
        $process->setProcessKey($key);
        $this->entityManager->persist($process);
        return $process;
    }

    /**
     * Helper method to create workflow instance
     */
    private function createWorkflowInstance(Process $process): WorkflowInstance
    {
        $instance = new WorkflowInstance();
        $instance->setProcess($process);
        $this->entityManager->persist($instance);
        return $instance;
    }

    /**
     * Helper method to create task
     */
    private function createTask(
        string $name,
        WorkflowInstance $instance,
        ?User $assignee = null,
        string $status = 'pending',
        int $priority = 0
    ): Task {
        $task = new Task();
        $task->setName($name);
        $task->setInstance($instance);
        $task->setTaskKey(strtolower(str_replace(' ', '_', $name)));
        $task->setStatus($status);
        $task->setPriority($priority);
        
        if ($assignee) {
            $task->setAssignee($assignee);
        }
        
        $this->entityManager->persist($task);
        return $task;
    }
}
