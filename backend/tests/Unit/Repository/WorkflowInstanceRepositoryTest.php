<?php

namespace App\Tests\Unit\Repository;

use App\Entity\WorkflowInstance;
use App\Entity\Process;
use App\Repository\WorkflowInstanceRepository;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

/**
 * Unit tests for WorkflowInstanceRepository
 * Tests workflow instance query methods
 */
class WorkflowInstanceRepositoryTest extends KernelTestCase
{
    private WorkflowInstanceRepository $repository;
    private $entityManager;

    protected function setUp(): void
    {
        $kernel = self::bootKernel();
        $this->entityManager = $kernel->getContainer()
            ->get('doctrine')
            ->getManager();
        
        $this->repository = $this->entityManager->getRepository(WorkflowInstance::class);
        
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
    }

    /**
     * Test repository can be instantiated
     */
    public function testRepositoryCanBeInstantiated(): void
    {
        $this->assertInstanceOf(WorkflowInstanceRepository::class, $this->repository);
    }

    /**
     * Test finding active instances
     */
    public function testFindActiveInstances(): void
    {
        $process = $this->createProcess('Test Process', 'test_process');
        
        $activeInstance1 = $this->createInstance($process, 'active');
        $activeInstance2 = $this->createInstance($process, 'active');
        $completedInstance = $this->createInstance($process, 'completed');
        
        $this->entityManager->flush();
        
        $activeInstances = $this->repository->findActiveInstances();
        
        $this->assertCount(2, $activeInstances);
        $this->assertEquals('active', $activeInstances[0]->getStatus());
        $this->assertEquals('active', $activeInstances[1]->getStatus());
    }

    /**
     * Test active instances are ordered by started date descending
     */
    public function testActiveInstancesAreOrderedByStartedDateDesc(): void
    {
        $process = $this->createProcess('Test Process', 'test_process');
        
        $instance1 = $this->createInstance($process, 'active');
        $this->entityManager->flush();
        
        usleep(10000); // 10ms delay to ensure different timestamps
        
        $instance2 = $this->createInstance($process, 'active');
        $this->entityManager->flush();
        
        $activeInstances = $this->repository->findActiveInstances();
        
        // Most recent should be first
        $this->assertEquals($instance2->getId(), $activeInstances[0]->getId());
        $this->assertEquals($instance1->getId(), $activeInstances[1]->getId());
    }

    /**
     * Test finding instances by status
     */
    public function testFindByStatus(): void
    {
        $process = $this->createProcess('Test Process', 'test_process');
        
        $activeInstance = $this->createInstance($process, 'active');
        $completedInstance = $this->createInstance($process, 'completed');
        $suspendedInstance = $this->createInstance($process, 'suspended');
        
        $this->entityManager->flush();
        
        $activeInstances = $this->repository->findBy(['status' => 'active']);
        $completedInstances = $this->repository->findBy(['status' => 'completed']);
        $suspendedInstances = $this->repository->findBy(['status' => 'suspended']);
        
        $this->assertCount(1, $activeInstances);
        $this->assertCount(1, $completedInstances);
        $this->assertCount(1, $suspendedInstances);
    }

    /**
     * Test finding instances by process
     */
    public function testFindByProcess(): void
    {
        $process1 = $this->createProcess('Process 1', 'process_1');
        $process2 = $this->createProcess('Process 2', 'process_2');
        
        $instance1 = $this->createInstance($process1, 'active');
        $instance2 = $this->createInstance($process1, 'active');
        $instance3 = $this->createInstance($process2, 'active');
        
        $this->entityManager->flush();
        
        $process1Instances = $this->repository->findBy(['process' => $process1]);
        $process2Instances = $this->repository->findBy(['process' => $process2]);
        
        $this->assertCount(2, $process1Instances);
        $this->assertCount(1, $process2Instances);
    }

    /**
     * Test counting instances by status
     */
    public function testCountInstancesByStatus(): void
    {
        $process = $this->createProcess('Test Process', 'test_process');
        
        for ($i = 1; $i <= 4; $i++) {
            $this->createInstance($process, 'active');
        }
        
        for ($i = 1; $i <= 2; $i++) {
            $this->createInstance($process, 'completed');
        }
        
        $this->entityManager->flush();
        
        $activeCount = $this->repository->count(['status' => 'active']);
        $completedCount = $this->repository->count(['status' => 'completed']);
        
        $this->assertEquals(4, $activeCount);
        $this->assertEquals(2, $completedCount);
    }

    /**
     * Test finding instance by current state
     */
    public function testFindByCurrentState(): void
    {
        $process = $this->createProcess('Test Process', 'test_process');
        
        $instance1 = $this->createInstance($process, 'active', 'step_1');
        $instance2 = $this->createInstance($process, 'active', 'step_2');
        $instance3 = $this->createInstance($process, 'active', 'step_1');
        
        $this->entityManager->flush();
        
        $step1Instances = $this->repository->findBy(['currentState' => 'step_1']);
        
        $this->assertCount(2, $step1Instances);
    }

    /**
     * Test persisting instance with variables
     */
    public function testPersistInstanceWithVariables(): void
    {
        $process = $this->createProcess('Test Process', 'test_process');
        
        $variables = [
            'userId' => 123,
            'amount' => 5000.50,
            'department' => 'Engineering',
            'metadata' => ['key' => 'value']
        ];
        
        $instance = $this->createInstance($process, 'active');
        $instance->setVariables($variables);
        
        $this->entityManager->flush();
        $this->entityManager->clear();
        
        $foundInstance = $this->repository->find($instance->getId());
        
        $this->assertEquals($variables, $foundInstance->getVariables());
        $this->assertEquals(123, $foundInstance->getVariables()['userId']);
    }

    /**
     * Test finding completed instances
     */
    public function testFindCompletedInstances(): void
    {
        $process = $this->createProcess('Test Process', 'test_process');
        
        $activeInstance = $this->createInstance($process, 'active');
        
        $completedInstance = $this->createInstance($process, 'completed');
        $completedInstance->setCompletedAt(new \DateTimeImmutable());
        
        $this->entityManager->flush();
        
        $completedInstances = $this->repository->createQueryBuilder('wi')
            ->where('wi.status = :status')
            ->andWhere('wi.completedAt IS NOT NULL')
            ->setParameter('status', 'completed')
            ->getQuery()
            ->getResult();
        
        $this->assertCount(1, $completedInstances);
        $this->assertInstanceOf(\DateTimeImmutable::class, $completedInstances[0]->getCompletedAt());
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
    private function createInstance(
        Process $process,
        string $status = 'active',
        ?string $currentState = null
    ): WorkflowInstance {
        $instance = new WorkflowInstance();
        $instance->setProcess($process);
        $instance->setStatus($status);
        
        if ($currentState) {
            $instance->setCurrentState($currentState);
        }
        
        $this->entityManager->persist($instance);
        return $instance;
    }
}
