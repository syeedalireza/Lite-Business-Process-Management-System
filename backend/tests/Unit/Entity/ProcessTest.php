<?php

namespace App\Tests\Unit\Entity;

use App\Entity\Process;
use App\Entity\WorkflowInstance;
use PHPUnit\Framework\TestCase;

/**
 * Unit tests for Process Entity
 * Tests workflow definition entity behavior
 */
class ProcessTest extends TestCase
{
    private Process $process;

    protected function setUp(): void
    {
        $this->process = new Process();
    }

    /**
     * Test constructor sets default values
     */
    public function testConstructorSetsDefaults(): void
    {
        $this->assertEmpty($this->process->getInstances());
        $this->assertInstanceOf(\DateTimeImmutable::class, $this->process->getCreatedAt());
        $this->assertInstanceOf(\DateTimeImmutable::class, $this->process->getUpdatedAt());
    }

    /**
     * Test name getter and setter
     */
    public function testNameGetterAndSetter(): void
    {
        $name = 'Leave Approval Process';
        $oldUpdatedAt = $this->process->getUpdatedAt();
        
        sleep(1); // Ensure timestamp changes
        $this->process->setName($name);
        
        $this->assertEquals($name, $this->process->getName());
        $this->assertGreaterThan($oldUpdatedAt, $this->process->getUpdatedAt());
    }

    /**
     * Test description getter and setter
     */
    public function testDescriptionGetterAndSetter(): void
    {
        $description = 'Process for handling employee leave requests';
        $this->process->setDescription($description);
        
        $this->assertEquals($description, $this->process->getDescription());
    }

    /**
     * Test description can be null
     */
    public function testDescriptionCanBeNull(): void
    {
        $this->process->setDescription(null);
        
        $this->assertNull($this->process->getDescription());
    }

    /**
     * Test BPMN XML getter and setter
     */
    public function testBpmnXmlGetterAndSetter(): void
    {
        $bpmnXml = '<?xml version="1.0" encoding="UTF-8"?><definitions>...</definitions>';
        $this->process->setBpmnXml($bpmnXml);
        
        $this->assertEquals($bpmnXml, $this->process->getBpmnXml());
    }

    /**
     * Test BPMN XML can be null
     */
    public function testBpmnXmlCanBeNull(): void
    {
        $this->process->setBpmnXml(null);
        
        $this->assertNull($this->process->getBpmnXml());
    }

    /**
     * Test status getter and setter
     */
    public function testStatusGetterAndSetter(): void
    {
        $this->assertEquals('draft', $this->process->getStatus());
        
        $this->process->setStatus('published');
        
        $this->assertEquals('published', $this->process->getStatus());
    }

    /**
     * Test process key getter and setter
     */
    public function testProcessKeyGetterAndSetter(): void
    {
        $processKey = 'leave_approval_v1';
        $this->process->setProcessKey($processKey);
        
        $this->assertEquals($processKey, $this->process->getProcessKey());
    }

    /**
     * Test version getter and setter
     */
    public function testVersionGetterAndSetter(): void
    {
        $this->assertEquals(1, $this->process->getVersion());
        
        $this->process->setVersion(2);
        
        $this->assertEquals(2, $this->process->getVersion());
    }

    /**
     * Test adding workflow instance
     */
    public function testAddInstance(): void
    {
        $instance = $this->createMock(WorkflowInstance::class);
        $instance->expects($this->once())
                 ->method('setProcess')
                 ->with($this->process);
        
        $this->process->addInstance($instance);
        
        $this->assertCount(1, $this->process->getInstances());
        $this->assertTrue($this->process->getInstances()->contains($instance));
    }

    /**
     * Test adding same instance twice doesn't duplicate
     */
    public function testAddInstanceDoesNotDuplicate(): void
    {
        $instance = $this->createMock(WorkflowInstance::class);
        
        $this->process->addInstance($instance);
        $this->process->addInstance($instance);
        
        $this->assertCount(1, $this->process->getInstances());
    }

    /**
     * Test removing workflow instance
     */
    public function testRemoveInstance(): void
    {
        $instance = $this->createMock(WorkflowInstance::class);
        $instance->method('getProcess')->willReturn($this->process);
        $instance->expects($this->once())
                 ->method('setProcess')
                 ->with(null);
        
        $this->process->addInstance($instance);
        $this->assertCount(1, $this->process->getInstances());
        
        $this->process->removeInstance($instance);
        
        $this->assertCount(0, $this->process->getInstances());
    }

    /**
     * Test process can have multiple instances
     */
    public function testProcessCanHaveMultipleInstances(): void
    {
        $instance1 = $this->createMock(WorkflowInstance::class);
        $instance2 = $this->createMock(WorkflowInstance::class);
        $instance3 = $this->createMock(WorkflowInstance::class);
        
        $this->process->addInstance($instance1);
        $this->process->addInstance($instance2);
        $this->process->addInstance($instance3);
        
        $this->assertCount(3, $this->process->getInstances());
    }

    /**
     * Test updatedAt changes when setting properties
     */
    public function testUpdatedAtChangesOnPropertyUpdate(): void
    {
        $initialUpdatedAt = $this->process->getUpdatedAt();
        
        sleep(1);
        $this->process->setName('New Name');
        
        $this->assertGreaterThan($initialUpdatedAt, $this->process->getUpdatedAt());
    }

    /**
     * Test updatedAt changes when setting description
     */
    public function testUpdatedAtChangesOnDescriptionUpdate(): void
    {
        $initialUpdatedAt = $this->process->getUpdatedAt();
        
        sleep(1);
        $this->process->setDescription('New Description');
        
        $this->assertGreaterThan($initialUpdatedAt, $this->process->getUpdatedAt());
    }

    /**
     * Test updatedAt changes when setting BPMN XML
     */
    public function testUpdatedAtChangesOnBpmnXmlUpdate(): void
    {
        $initialUpdatedAt = $this->process->getUpdatedAt();
        
        sleep(1);
        $this->process->setBpmnXml('<xml>new</xml>');
        
        $this->assertGreaterThan($initialUpdatedAt, $this->process->getUpdatedAt());
    }

    /**
     * Test updatedAt changes when setting status
     */
    public function testUpdatedAtChangesOnStatusUpdate(): void
    {
        $initialUpdatedAt = $this->process->getUpdatedAt();
        
        sleep(1);
        $this->process->setStatus('published');
        
        $this->assertGreaterThan($initialUpdatedAt, $this->process->getUpdatedAt());
    }

    /**
     * Test fluent interface for setters
     */
    public function testFluentInterface(): void
    {
        $result = $this->process
            ->setName('Process Name')
            ->setDescription('Description')
            ->setProcessKey('key_1')
            ->setVersion(1)
            ->setStatus('draft');
        
        $this->assertInstanceOf(Process::class, $result);
        $this->assertSame($this->process, $result);
    }

    /**
     * Test ID is null before persistence
     */
    public function testIdIsNullBeforePersistence(): void
    {
        $this->assertNull($this->process->getId());
    }

    /**
     * Test default status is draft
     */
    public function testDefaultStatusIsDraft(): void
    {
        $this->assertEquals('draft', $this->process->getStatus());
    }

    /**
     * Test default version is 1
     */
    public function testDefaultVersionIsOne(): void
    {
        $this->assertEquals(1, $this->process->getVersion());
    }
}
