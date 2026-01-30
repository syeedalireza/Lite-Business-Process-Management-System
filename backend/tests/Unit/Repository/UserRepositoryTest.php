<?php

namespace App\Tests\Unit\Repository;

use App\Entity\User;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;

/**
 * Unit tests for UserRepository
 * Tests repository methods and database operations
 */
class UserRepositoryTest extends KernelTestCase
{
    private UserRepository $repository;
    private $entityManager;

    protected function setUp(): void
    {
        $kernel = self::bootKernel();
        $this->entityManager = $kernel->getContainer()
            ->get('doctrine')
            ->getManager();
        
        $this->repository = $this->entityManager->getRepository(User::class);
        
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
        $connection->executeStatement('DELETE FROM users');
    }

    /**
     * Test repository can be instantiated
     */
    public function testRepositoryCanBeInstantiated(): void
    {
        $this->assertInstanceOf(UserRepository::class, $this->repository);
    }

    /**
     * Test finding user by email
     */
    public function testFindByEmail(): void
    {
        $user = new User();
        $user->setEmail('test@example.com');
        $user->setName('Test User');
        $user->setPassword('hashed_password');
        
        $this->entityManager->persist($user);
        $this->entityManager->flush();
        
        $foundUser = $this->repository->findOneBy(['email' => 'test@example.com']);
        
        $this->assertInstanceOf(User::class, $foundUser);
        $this->assertEquals('test@example.com', $foundUser->getEmail());
        $this->assertEquals('Test User', $foundUser->getName());
    }

    /**
     * Test finding user by non-existent email returns null
     */
    public function testFindByNonExistentEmailReturnsNull(): void
    {
        $foundUser = $this->repository->findOneBy(['email' => 'nonexistent@example.com']);
        
        $this->assertNull($foundUser);
    }

    /**
     * Test finding all users
     */
    public function testFindAllUsers(): void
    {
        $user1 = new User();
        $user1->setEmail('user1@example.com');
        $user1->setName('User One');
        $user1->setPassword('password1');
        
        $user2 = new User();
        $user2->setEmail('user2@example.com');
        $user2->setName('User Two');
        $user2->setPassword('password2');
        
        $this->entityManager->persist($user1);
        $this->entityManager->persist($user2);
        $this->entityManager->flush();
        
        $users = $this->repository->findAll();
        
        $this->assertCount(2, $users);
    }

    /**
     * Test upgrading user password
     */
    public function testUpgradePassword(): void
    {
        $user = new User();
        $user->setEmail('test@example.com');
        $user->setName('Test User');
        $user->setPassword('old_hashed_password');
        
        $this->entityManager->persist($user);
        $this->entityManager->flush();
        
        $newHashedPassword = 'new_hashed_password';
        $this->repository->upgradePassword($user, $newHashedPassword);
        
        $this->entityManager->refresh($user);
        
        $this->assertEquals($newHashedPassword, $user->getPassword());
    }

    /**
     * Test upgrading password with unsupported user throws exception
     */
    public function testUpgradePasswordWithUnsupportedUserThrowsException(): void
    {
        $this->expectException(UnsupportedUserException::class);
        
        $unsupportedUser = $this->createMock(\Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface::class);
        
        $this->repository->upgradePassword($unsupportedUser, 'new_password');
    }

    /**
     * Test finding user by ID
     */
    public function testFindById(): void
    {
        $user = new User();
        $user->setEmail('test@example.com');
        $user->setName('Test User');
        $user->setPassword('password');
        
        $this->entityManager->persist($user);
        $this->entityManager->flush();
        
        $userId = $user->getId();
        $foundUser = $this->repository->find($userId);
        
        $this->assertInstanceOf(User::class, $foundUser);
        $this->assertEquals($userId, $foundUser->getId());
    }

    /**
     * Test email uniqueness constraint
     */
    public function testEmailMustBeUnique(): void
    {
        $user1 = new User();
        $user1->setEmail('duplicate@example.com');
        $user1->setName('User One');
        $user1->setPassword('password');
        
        $this->entityManager->persist($user1);
        $this->entityManager->flush();
        
        $user2 = new User();
        $user2->setEmail('duplicate@example.com');
        $user2->setName('User Two');
        $user2->setPassword('password');
        
        $this->entityManager->persist($user2);
        
        $this->expectException(\Doctrine\DBAL\Exception\UniqueConstraintViolationException::class);
        $this->entityManager->flush();
    }

    /**
     * Test finding users by role
     */
    public function testFindByRole(): void
    {
        $admin = new User();
        $admin->setEmail('admin@example.com');
        $admin->setName('Admin User');
        $admin->setPassword('password');
        $admin->setRoles(['ROLE_ADMIN']);
        
        $regularUser = new User();
        $regularUser->setEmail('user@example.com');
        $regularUser->setName('Regular User');
        $regularUser->setPassword('password');
        $regularUser->setRoles(['ROLE_USER']);
        
        $this->entityManager->persist($admin);
        $this->entityManager->persist($regularUser);
        $this->entityManager->flush();
        
        // Find users with ROLE_ADMIN
        $admins = $this->repository->createQueryBuilder('u')
            ->where('u.roles LIKE :role')
            ->setParameter('role', '%ROLE_ADMIN%')
            ->getQuery()
            ->getResult();
        
        $this->assertCount(1, $admins);
        $this->assertEquals('admin@example.com', $admins[0]->getEmail());
    }

    /**
     * Test persisting user persists all properties
     */
    public function testPersistingUserPersistsAllProperties(): void
    {
        $user = new User();
        $user->setEmail('complete@example.com');
        $user->setName('Complete User');
        $user->setPassword('hashed_password');
        $user->setRoles(['ROLE_USER', 'ROLE_MANAGER']);
        
        $this->entityManager->persist($user);
        $this->entityManager->flush();
        $this->entityManager->clear();
        
        $foundUser = $this->repository->findOneBy(['email' => 'complete@example.com']);
        
        $this->assertNotNull($foundUser);
        $this->assertEquals('Complete User', $foundUser->getName());
        $this->assertContains('ROLE_MANAGER', $foundUser->getRoles());
        $this->assertInstanceOf(\DateTimeImmutable::class, $foundUser->getCreatedAt());
    }
}
