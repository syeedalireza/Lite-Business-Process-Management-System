<?php

namespace App\Tests\Unit\Repository;

use App\Entity\Process;
use App\Repository\ProcessRepository;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

/**
 * Unit tests for ProcessRepository
 * Tests custom query methods and process-specific operations
 */
class ProcessRepositoryTest extends KernelTestCase
{
    private ProcessRepository $repository;
    private $entityManager;

    protected function setUp(): void
    {
        $kernel = self::bootKernel();
        $this->entityManager = $kernel->getContainer()
            ->get('doctrine')
            ->getManager();
        
        $this->repository = $this->entityManager->getRepository(Process::class);
        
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
        $this->assertInstanceOf(ProcessRepository::class, $this->repository);
    }

    /**
     * Test finding active processes
     */
    public function testFindActiveProcesses(): void
    {
        $activeProcess1 = new Process();
        $activeProcess1->setName('Active Process 1');
        $activeProcess1->setProcessKey('active_1');
        $activeProcess1->setStatus('active');
        
        $activeProcess2 = new Process();
        $activeProcess2->setName('Active Process 2');
        $activeProcess2->setProcessKey('active_2');
        $activeProcess2->setStatus('active');
        
        $draftProcess = new Process();
        $draftProcess->setName('Draft Process');
        $draftProcess->setProcessKey('draft_1');
        $draftProcess->setStatus('draft');
        
        $this->entityManager->persist($activeProcess1);
        $this->entityManager->persist($activeProcess2);
        $this->entityManager->persist($draftProcess);
        $this->entityManager->flush();
        
        $activeProcesses = $this->repository->findActiveProcesses();
        
        $this->assertCount(2, $activeProcesses);
        $this->assertEquals('active', $activeProcesses[0]->getStatus());
        $this->assertEquals('active', $activeProcesses[1]->getStatus());
    }

    /**
     * Test active processes are ordered by creation date descending
     */
    public function testActiveProcessesAreOrderedByCreationDateDesc(): void
    {
        // Create processes with slight delay to ensure different timestamps
        $process1 = new Process();
        $process1->setName('First Process');
        $process1->setProcessKey('first');
        $process1->setStatus('active');
        $this->entityManager->persist($process1);
        $this->entityManager->flush();
        
        usleep(10000); // 10ms delay
        
        $process2 = new Process();
        $process2->setName('Second Process');
        $process2->setProcessKey('second');
        $process2->setStatus('active');
        $this->entityManager->persist($process2);
        $this->entityManager->flush();
        
        $activeProcesses = $this->repository->findActiveProcesses();
        
        // Most recent should be first
        $this->assertEquals('Second Process', $activeProcesses[0]->getName());
        $this->assertEquals('First Process', $activeProcesses[1]->getName());
    }

    /**
     * Test finding process by key
     */
    public function testFindByProcessKey(): void
    {
        $process = new Process();
        $process->setName('Test Process');
        $process->setProcessKey('unique_key_123');
        
        $this->entityManager->persist($process);
        $this->entityManager->flush();
        
        $foundProcess = $this->repository->findOneBy(['processKey' => 'unique_key_123']);
        
        $this->assertInstanceOf(Process::class, $foundProcess);
        $this->assertEquals('Test Process', $foundProcess->getName());
    }

    /**
     * Test process key uniqueness
     */
    public function testProcessKeyMustBeUnique(): void
    {
        $process1 = new Process();
        $process1->setName('Process 1');
        $process1->setProcessKey('duplicate_key');
        
        $this->entityManager->persist($process1);
        $this->entityManager->flush();
        
        $process2 = new Process();
        $process2->setName('Process 2');
        $process2->setProcessKey('duplicate_key');
        
        $this->entityManager->persist($process2);
        
        $this->expectException(\Doctrine\DBAL\Exception\UniqueConstraintViolationException::class);
        $this->entityManager->flush();
    }

    /**
     * Test finding processes by status
     */
    public function testFindByStatus(): void
    {
        $draftProcess = new Process();
        $draftProcess->setName('Draft Process');
        $draftProcess->setProcessKey('draft_1');
        $draftProcess->setStatus('draft');
        
        $publishedProcess = new Process();
        $publishedProcess->setName('Published Process');
        $publishedProcess->setProcessKey('published_1');
        $publishedProcess->setStatus('published');
        
        $this->entityManager->persist($draftProcess);
        $this->entityManager->persist($publishedProcess);
        $this->entityManager->flush();
        
        $draftProcesses = $this->repository->findBy(['status' => 'draft']);
        $publishedProcesses = $this->repository->findBy(['status' => 'published']);
        
        $this->assertCount(1, $draftProcesses);
        $this->assertCount(1, $publishedProcesses);
        $this->assertEquals('draft', $draftProcesses[0]->getStatus());
        $this->assertEquals('published', $publishedProcesses[0]->getStatus());
    }

    /**
     * Test finding process by version
     */
    public function testFindByVersion(): void
    {
        $processV1 = new Process();
        $processV1->setName('My Process');
        $processV1->setProcessKey('my_process_v1');
        $processV1->setVersion(1);
        
        $processV2 = new Process();
        $processV2->setName('My Process');
        $processV2->setProcessKey('my_process_v2');
        $processV2->setVersion(2);
        
        $this->entityManager->persist($processV1);
        $this->entityManager->persist($processV2);
        $this->entityManager->flush();
        
        $v2Processes = $this->repository->findBy(['version' => 2]);
        
        $this->assertCount(1, $v2Processes);
        $this->assertEquals(2, $v2Processes[0]->getVersion());
    }

    /**
     * Test counting processes by status
     */
    public function testCountProcessesByStatus(): void
    {
        for ($i = 1; $i <= 3; $i++) {
            $process = new Process();
            $process->setName("Active Process $i");
            $process->setProcessKey("active_$i");
            $process->setStatus('active');
            $this->entityManager->persist($process);
        }
        
        for ($i = 1; $i <= 2; $i++) {
            $process = new Process();
            $process->setName("Draft Process $i");
            $process->setProcessKey("draft_$i");
            $process->setStatus('draft');
            $this->entityManager->persist($process);
        }
        
        $this->entityManager->flush();
        
        $activeCount = $this->repository->count(['status' => 'active']);
        $draftCount = $this->repository->count(['status' => 'draft']);
        
        $this->assertEquals(3, $activeCount);
        $this->assertEquals(2, $draftCount);
    }

    /**
     * Test persisting process with BPMN XML
     */
    public function testPersistProcessWithBpmnXml(): void
    {
        $bpmnXml = '<?xml version="1.0" encoding="UTF-8"?>
<definitions xmlns="http://www.omg.org/spec/BPMN/20100524/MODEL">
    <process id="test_process">
        <startEvent id="start"/>
        <endEvent id="end"/>
    </process>
</definitions>';
        
        $process = new Process();
        $process->setName('BPMN Process');
        $process->setProcessKey('bpmn_process');
        $process->setBpmnXml($bpmnXml);
        
        $this->entityManager->persist($process);
        $this->entityManager->flush();
        $this->entityManager->clear();
        
        $foundProcess = $this->repository->findOneBy(['processKey' => 'bpmn_process']);
        
        $this->assertNotNull($foundProcess);
        $this->assertEquals($bpmnXml, $foundProcess->getBpmnXml());
    }

    /**
     * Test finding all processes
     */
    public function testFindAllProcesses(): void
    {
        $process1 = new Process();
        $process1->setName('Process 1');
        $process1->setProcessKey('process_1');
        
        $process2 = new Process();
        $process2->setName('Process 2');
        $process2->setProcessKey('process_2');
        
        $this->entityManager->persist($process1);
        $this->entityManager->persist($process2);
        $this->entityManager->flush();
        
        $allProcesses = $this->repository->findAll();
        
        $this->assertCount(2, $allProcesses);
    }
}
