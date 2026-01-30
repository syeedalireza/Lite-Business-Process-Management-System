<?php

namespace App\Tests\Unit\Entity;

use App\Entity\Task;
use App\Entity\WorkflowInstance;
use App\Entity\User;
use PHPUnit\Framework\TestCase;

/**
 * Unit tests for Task Entity
 * Tests task lifecycle and management
 */
class TaskTest extends TestCase
{
    private Task $task;

    protected function setUp(): void
    {
        $this->task = new Task();
    }

    /**
     * Test constructor sets default values
     */
    public function testConstructorSetsDefaults(): void
    {
        $this->assertInstanceOf(\DateTimeImmutable::class, $this->task->getCreatedAt());
        $this->assertEquals('pending', $this->task->getStatus());
    }

    /**
     * Test name getter and setter
     */
    public function testNameGetterAndSetter(): void
    {
        $name = 'Review Document';
        $this->task->setName($name);
        
        $this->assertEquals($name, $this->task->getName());
    }

    /**
     * Test description getter and setter
     */
    public function testDescriptionGetterAndSetter(): void
    {
        $description = 'Please review the attached document';
        $this->task->setDescription($description);
        
        $this->assertEquals($description, $this->task->getDescription());
    }

    /**
     * Test description can be null
     */
    public function testDescriptionCanBeNull(): void
    {
        $this->task->setDescription(null);
        
        $this->assertNull($this->task->getDescription());
    }

    /**
     * Test status getter and setter
     */
    public function testStatusGetterAndSetter(): void
    {
        $this->assertEquals('pending', $this->task->getStatus());
        
        $this->task->setStatus('in_progress');
        $this->assertEquals('in_progress', $this->task->getStatus());
        
        $this->task->setStatus('completed');
        $this->assertEquals('completed', $this->task->getStatus());
    }

    /**
     * Test task key getter and setter
     */
    public function testTaskKeyGetterAndSetter(): void
    {
        $taskKey = 'review_task_001';
        $this->task->setTaskKey($taskKey);
        
        $this->assertEquals($taskKey, $this->task->getTaskKey());
    }

    /**
     * Test priority getter and setter
     */
    public function testPriorityGetterAndSetter(): void
    {
        $this->assertEquals(0, $this->task->getPriority());
        
        $this->task->setPriority(5);
        
        $this->assertEquals(5, $this->task->getPriority());
    }

    /**
     * Test priority can be null
     */
    public function testPriorityCanBeNull(): void
    {
        $this->task->setPriority(null);
        
        $this->assertNull($this->task->getPriority());
    }

    /**
     * Test form data getter and setter
     */
    public function testFormDataGetterAndSetter(): void
    {
        $formData = ['field1' => 'value1', 'field2' => 'value2'];
        $this->task->setFormData($formData);
        
        $this->assertEquals($formData, $this->task->getFormData());
    }

    /**
     * Test form data can be null
     */
    public function testFormDataCanBeNull(): void
    {
        $this->task->setFormData(null);
        
        $this->assertNull($this->task->getFormData());
    }

    /**
     * Test workflow instance getter and setter
     */
    public function testInstanceGetterAndSetter(): void
    {
        $instance = $this->createMock(WorkflowInstance::class);
        $this->task->setInstance($instance);
        
        $this->assertSame($instance, $this->task->getInstance());
    }

    /**
     * Test assignee getter and setter
     */
    public function testAssigneeGetterAndSetter(): void
    {
        $user = $this->createMock(User::class);
        $this->task->setAssignee($user);
        
        $this->assertSame($user, $this->task->getAssignee());
    }

    /**
     * Test assignee can be null (unassigned task)
     */
    public function testAssigneeCanBeNull(): void
    {
        $this->task->setAssignee(null);
        
        $this->assertNull($this->task->getAssignee());
    }

    /**
     * Test completed at getter and setter
     */
    public function testCompletedAtGetterAndSetter(): void
    {
        $this->assertNull($this->task->getCompletedAt());
        
        $completedAt = new \DateTimeImmutable('2024-01-15 10:30:00');
        $this->task->setCompletedAt($completedAt);
        
        $this->assertEquals($completedAt, $this->task->getCompletedAt());
    }

    /**
     * Test completed at can be set to null
     */
    public function testCompletedAtCanBeSetToNull(): void
    {
        $completedAt = new \DateTimeImmutable();
        $this->task->setCompletedAt($completedAt);
        
        $this->task->setCompletedAt(null);
        
        $this->assertNull($this->task->getCompletedAt());
    }

    /**
     * Test fluent interface for setters
     */
    public function testFluentInterface(): void
    {
        $result = $this->task
            ->setName('Task Name')
            ->setDescription('Description')
            ->setTaskKey('key_1')
            ->setStatus('pending')
            ->setPriority(3);
        
        $this->assertInstanceOf(Task::class, $result);
        $this->assertSame($this->task, $result);
    }

    /**
     * Test ID is null before persistence
     */
    public function testIdIsNullBeforePersistence(): void
    {
        $this->assertNull($this->task->getId());
    }

    /**
     * Test default status is pending
     */
    public function testDefaultStatusIsPending(): void
    {
        $this->assertEquals('pending', $this->task->getStatus());
    }

    /**
     * Test default priority is 0
     */
    public function testDefaultPriorityIsZero(): void
    {
        $this->assertEquals(0, $this->task->getPriority());
    }

    /**
     * Test task can store complex form data
     */
    public function testTaskCanStoreComplexFormData(): void
    {
        $complexData = [
            'requestType' => 'leave',
            'startDate' => '2024-01-10',
            'endDate' => '2024-01-15',
            'reason' => 'Personal reasons',
            'attachments' => ['file1.pdf', 'file2.pdf'],
            'metadata' => [
                'submittedBy' => 'user123',
                'department' => 'Engineering'
            ]
        ];
        
        $this->task->setFormData($complexData);
        
        $this->assertEquals($complexData, $this->task->getFormData());
        $this->assertEquals('leave', $this->task->getFormData()['requestType']);
        $this->assertIsArray($this->task->getFormData()['attachments']);
    }

    /**
     * Test task lifecycle simulation
     */
    public function testTaskLifecycle(): void
    {
        // Create task
        $this->task->setName('Approval Task');
        $this->task->setStatus('pending');
        $this->assertNull($this->task->getCompletedAt());
        
        // Assign to user
        $user = $this->createMock(User::class);
        $this->task->setAssignee($user);
        $this->assertSame($user, $this->task->getAssignee());
        
        // Start working
        $this->task->setStatus('in_progress');
        $this->assertEquals('in_progress', $this->task->getStatus());
        
        // Complete task
        $this->task->setStatus('completed');
        $this->task->setCompletedAt(new \DateTimeImmutable());
        
        $this->assertEquals('completed', $this->task->getStatus());
        $this->assertInstanceOf(\DateTimeImmutable::class, $this->task->getCompletedAt());
    }
}
