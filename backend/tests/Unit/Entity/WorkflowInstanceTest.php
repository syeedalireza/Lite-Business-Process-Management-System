<?php

namespace App\Tests\Unit\Entity;

use App\Entity\WorkflowInstance;
use App\Entity\Process;
use App\Entity\Task;
use PHPUnit\Framework\TestCase;

/**
 * Unit tests for WorkflowInstance Entity
 * Tests workflow execution instance behavior
 */
class WorkflowInstanceTest extends TestCase
{
    private WorkflowInstance $instance;

    protected function setUp(): void
    {
        $this->instance = new WorkflowInstance();
    }

    /**
     * Test constructor sets default values
     */
    public function testConstructorSetsDefaults(): void
    {
        $this->assertEmpty($this->instance->getTasks());
        $this->assertInstanceOf(\DateTimeImmutable::class, $this->instance->getStartedAt());
        $this->assertEquals('active', $this->instance->getStatus());
    }

    /**
     * Test process getter and setter
     */
    public function testProcessGetterAndSetter(): void
    {
        $process = $this->createMock(Process::class);
        $this->instance->setProcess($process);
        
        $this->assertSame($process, $this->instance->getProcess());
    }

    /**
     * Test status getter and setter
     */
    public function testStatusGetterAndSetter(): void
    {
        $this->assertEquals('active', $this->instance->getStatus());
        
        $this->instance->setStatus('completed');
        
        $this->assertEquals('completed', $this->instance->getStatus());
    }

    /**
     * Test variables getter and setter
     */
    public function testVariablesGetterAndSetter(): void
    {
        $variables = [
            'userId' => 123,
            'requestAmount' => 5000,
            'department' => 'Finance'
        ];
        
        $this->instance->setVariables($variables);
        
        $this->assertEquals($variables, $this->instance->getVariables());
    }

    /**
     * Test variables can be null
     */
    public function testVariablesCanBeNull(): void
    {
        $this->instance->setVariables(null);
        
        $this->assertNull($this->instance->getVariables());
    }

    /**
     * Test current state getter and setter
     */
    public function testCurrentStateGetterAndSetter(): void
    {
        $state = 'awaiting_approval';
        $this->instance->setCurrentState($state);
        
        $this->assertEquals($state, $this->instance->getCurrentState());
    }

    /**
     * Test current state can be null
     */
    public function testCurrentStateCanBeNull(): void
    {
        $this->instance->setCurrentState(null);
        
        $this->assertNull($this->instance->getCurrentState());
    }

    /**
     * Test adding task
     */
    public function testAddTask(): void
    {
        $task = $this->createMock(Task::class);
        $task->expects($this->once())
             ->method('setInstance')
             ->with($this->instance);
        
        $this->instance->addTask($task);
        
        $this->assertCount(1, $this->instance->getTasks());
        $this->assertTrue($this->instance->getTasks()->contains($task));
    }

    /**
     * Test adding same task twice doesn't duplicate
     */
    public function testAddTaskDoesNotDuplicate(): void
    {
        $task = $this->createMock(Task::class);
        
        $this->instance->addTask($task);
        $this->instance->addTask($task);
        
        $this->assertCount(1, $this->instance->getTasks());
    }

    /**
     * Test removing task
     */
    public function testRemoveTask(): void
    {
        $task = $this->createMock(Task::class);
        $task->method('getInstance')->willReturn($this->instance);
        $task->expects($this->once())
             ->method('setInstance')
             ->with(null);
        
        $this->instance->addTask($task);
        $this->assertCount(1, $this->instance->getTasks());
        
        $this->instance->removeTask($task);
        
        $this->assertCount(0, $this->instance->getTasks());
    }

    /**
     * Test instance can have multiple tasks
     */
    public function testInstanceCanHaveMultipleTasks(): void
    {
        $task1 = $this->createMock(Task::class);
        $task2 = $this->createMock(Task::class);
        $task3 = $this->createMock(Task::class);
        
        $this->instance->addTask($task1);
        $this->instance->addTask($task2);
        $this->instance->addTask($task3);
        
        $this->assertCount(3, $this->instance->getTasks());
    }

    /**
     * Test started at getter
     */
    public function testStartedAtGetter(): void
    {
        $startedAt = $this->instance->getStartedAt();
        
        $this->assertInstanceOf(\DateTimeImmutable::class, $startedAt);
    }

    /**
     * Test completed at getter and setter
     */
    public function testCompletedAtGetterAndSetter(): void
    {
        $this->assertNull($this->instance->getCompletedAt());
        
        $completedAt = new \DateTimeImmutable('2024-01-20 15:45:00');
        $this->instance->setCompletedAt($completedAt);
        
        $this->assertEquals($completedAt, $this->instance->getCompletedAt());
    }

    /**
     * Test completed at can be set to null
     */
    public function testCompletedAtCanBeSetToNull(): void
    {
        $completedAt = new \DateTimeImmutable();
        $this->instance->setCompletedAt($completedAt);
        
        $this->instance->setCompletedAt(null);
        
        $this->assertNull($this->instance->getCompletedAt());
    }

    /**
     * Test fluent interface for setters
     */
    public function testFluentInterface(): void
    {
        $process = $this->createMock(Process::class);
        
        $result = $this->instance
            ->setProcess($process)
            ->setStatus('active')
            ->setCurrentState('start')
            ->setVariables(['key' => 'value']);
        
        $this->assertInstanceOf(WorkflowInstance::class, $result);
        $this->assertSame($this->instance, $result);
    }

    /**
     * Test ID is null before persistence
     */
    public function testIdIsNullBeforePersistence(): void
    {
        $this->assertNull($this->instance->getId());
    }

    /**
     * Test default status is active
     */
    public function testDefaultStatusIsActive(): void
    {
        $this->assertEquals('active', $this->instance->getStatus());
    }

    /**
     * Test workflow instance lifecycle simulation
     */
    public function testWorkflowInstanceLifecycle(): void
    {
        // Start workflow
        $process = $this->createMock(Process::class);
        $this->instance->setProcess($process);
        $this->instance->setStatus('active');
        $this->instance->setCurrentState('initial');
        $this->assertInstanceOf(\DateTimeImmutable::class, $this->instance->getStartedAt());
        $this->assertNull($this->instance->getCompletedAt());
        
        // Add workflow variables
        $this->instance->setVariables([
            'initiator' => 'user_123',
            'priority' => 'high',
            'data' => ['key' => 'value']
        ]);
        
        // Progress through states
        $this->instance->setCurrentState('step_1');
        $this->assertEquals('step_1', $this->instance->getCurrentState());
        
        $this->instance->setCurrentState('step_2');
        $this->assertEquals('step_2', $this->instance->getCurrentState());
        
        // Complete workflow
        $this->instance->setStatus('completed');
        $this->instance->setCurrentState('end');
        $this->instance->setCompletedAt(new \DateTimeImmutable());
        
        $this->assertEquals('completed', $this->instance->getStatus());
        $this->assertEquals('end', $this->instance->getCurrentState());
        $this->assertInstanceOf(\DateTimeImmutable::class, $this->instance->getCompletedAt());
    }

    /**
     * Test storing complex variables
     */
    public function testStoringComplexVariables(): void
    {
        $complexVariables = [
            'user' => [
                'id' => 123,
                'name' => 'John Doe',
                'email' => 'john@example.com'
            ],
            'request' => [
                'type' => 'purchase_order',
                'amount' => 15000.50,
                'items' => [
                    ['name' => 'Laptop', 'qty' => 2],
                    ['name' => 'Monitor', 'qty' => 4]
                ]
            ],
            'approvals' => [
                'manager' => true,
                'finance' => false,
                'ceo' => null
            ]
        ];
        
        $this->instance->setVariables($complexVariables);
        
        $this->assertEquals($complexVariables, $this->instance->getVariables());
        $this->assertEquals(123, $this->instance->getVariables()['user']['id']);
        $this->assertTrue($this->instance->getVariables()['approvals']['manager']);
    }
}
