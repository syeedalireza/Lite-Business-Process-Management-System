<?php

namespace App\Tests\Unit\Entity;

use App\Entity\User;
use App\Entity\Task;
use PHPUnit\Framework\TestCase;

/**
 * Unit tests for User Entity
 * Tests entity behavior, getters/setters, and business logic
 */
class UserTest extends TestCase
{
    private User $user;

    protected function setUp(): void
    {
        $this->user = new User();
    }

    /**
     * Test constructor sets default values correctly
     */
    public function testConstructorSetsDefaults(): void
    {
        $this->assertEmpty($this->user->getTasks());
        $this->assertInstanceOf(\DateTimeImmutable::class, $this->user->getCreatedAt());
        $this->assertContains('ROLE_USER', $this->user->getRoles());
    }

    /**
     * Test email getter and setter
     */
    public function testEmailGetterAndSetter(): void
    {
        $email = 'test@example.com';
        $this->user->setEmail($email);
        
        $this->assertEquals($email, $this->user->getEmail());
        $this->assertEquals($email, $this->user->getUserIdentifier());
    }

    /**
     * Test name getter and setter
     */
    public function testNameGetterAndSetter(): void
    {
        $name = 'John Doe';
        $this->user->setName($name);
        
        $this->assertEquals($name, $this->user->getName());
    }

    /**
     * Test password getter and setter
     */
    public function testPasswordGetterAndSetter(): void
    {
        $password = 'hashed_password_123';
        $this->user->setPassword($password);
        
        $this->assertEquals($password, $this->user->getPassword());
    }

    /**
     * Test plain password getter and setter
     */
    public function testPlainPasswordGetterAndSetter(): void
    {
        $plainPassword = 'plain_password';
        $this->user->setPlainPassword($plainPassword);
        
        $this->assertEquals($plainPassword, $this->user->getPlainPassword());
    }

    /**
     * Test eraseCredentials clears plain password
     */
    public function testEraseCredentialsClearsPlainPassword(): void
    {
        $this->user->setPlainPassword('plain_password');
        $this->assertNotNull($this->user->getPlainPassword());
        
        $this->user->eraseCredentials();
        
        $this->assertNull($this->user->getPlainPassword());
    }

    /**
     * Test roles getter and setter
     */
    public function testRolesGetterAndSetter(): void
    {
        $roles = ['ROLE_ADMIN', 'ROLE_MANAGER'];
        $this->user->setRoles($roles);
        
        $result = $this->user->getRoles();
        
        // Should contain ROLE_USER by default
        $this->assertContains('ROLE_USER', $result);
        $this->assertContains('ROLE_ADMIN', $result);
        $this->assertContains('ROLE_MANAGER', $result);
    }

    /**
     * Test getRoles returns unique values
     */
    public function testGetRolesReturnsUniqueValues(): void
    {
        $this->user->setRoles(['ROLE_USER', 'ROLE_USER', 'ROLE_ADMIN']);
        
        $roles = $this->user->getRoles();
        
        $this->assertCount(2, $roles);
        $this->assertContains('ROLE_USER', $roles);
        $this->assertContains('ROLE_ADMIN', $roles);
    }

    /**
     * Test getRoles always includes ROLE_USER
     */
    public function testGetRolesAlwaysIncludesRoleUser(): void
    {
        $this->user->setRoles(['ROLE_ADMIN']);
        
        $roles = $this->user->getRoles();
        
        $this->assertContains('ROLE_USER', $roles);
        $this->assertContains('ROLE_ADMIN', $roles);
    }

    /**
     * Test adding task to user
     */
    public function testAddTask(): void
    {
        $task = $this->createMock(Task::class);
        $task->expects($this->once())
             ->method('setAssignee')
             ->with($this->user);
        
        $this->user->addTask($task);
        
        $this->assertCount(1, $this->user->getTasks());
        $this->assertTrue($this->user->getTasks()->contains($task));
    }

    /**
     * Test adding same task twice doesn't duplicate
     */
    public function testAddTaskDoesNotDuplicate(): void
    {
        $task = $this->createMock(Task::class);
        
        // First add
        $this->user->addTask($task);
        // Second add (should be ignored)
        $this->user->addTask($task);
        
        $this->assertCount(1, $this->user->getTasks());
    }

    /**
     * Test removing task from user
     */
    public function testRemoveTask(): void
    {
        $task = $this->createMock(Task::class);
        $task->method('getAssignee')->willReturn($this->user);
        $task->expects($this->once())
             ->method('setAssignee')
             ->with(null);
        
        $this->user->addTask($task);
        $this->assertCount(1, $this->user->getTasks());
        
        $this->user->removeTask($task);
        
        $this->assertCount(0, $this->user->getTasks());
    }

    /**
     * Test createdAt is immutable
     */
    public function testCreatedAtIsImmutable(): void
    {
        $createdAt = $this->user->getCreatedAt();
        
        $this->assertInstanceOf(\DateTimeImmutable::class, $createdAt);
        
        // Try to modify (should not affect entity)
        $createdAt->modify('+1 day');
        
        $this->assertEquals($createdAt->format('Y-m-d'), $this->user->getCreatedAt()->format('Y-m-d'));
    }

    /**
     * Test setCreatedAt
     */
    public function testSetCreatedAt(): void
    {
        $now = new \DateTimeImmutable('2024-01-01 12:00:00');
        $this->user->setCreatedAt($now);
        
        $this->assertEquals($now, $this->user->getCreatedAt());
    }

    /**
     * Test fluent interface for setters
     */
    public function testFluentInterface(): void
    {
        $result = $this->user
            ->setEmail('test@example.com')
            ->setName('John Doe')
            ->setPassword('hashed_password');
        
        $this->assertInstanceOf(User::class, $result);
        $this->assertSame($this->user, $result);
    }

    /**
     * Test ID is null before persistence
     */
    public function testIdIsNullBeforePersistence(): void
    {
        $this->assertNull($this->user->getId());
    }

    /**
     * Test user can have multiple tasks
     */
    public function testUserCanHaveMultipleTasks(): void
    {
        $task1 = $this->createMock(Task::class);
        $task2 = $this->createMock(Task::class);
        $task3 = $this->createMock(Task::class);
        
        $this->user->addTask($task1);
        $this->user->addTask($task2);
        $this->user->addTask($task3);
        
        $this->assertCount(3, $this->user->getTasks());
    }

    /**
     * Test empty roles defaults to ROLE_USER
     */
    public function testEmptyRolesDefaultsToRoleUser(): void
    {
        $this->user->setRoles([]);
        
        $roles = $this->user->getRoles();
        
        $this->assertCount(1, $roles);
        $this->assertContains('ROLE_USER', $roles);
    }
}
