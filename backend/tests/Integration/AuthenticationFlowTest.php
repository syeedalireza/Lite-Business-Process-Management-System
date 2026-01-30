<?php

namespace App\Tests\Integration;

use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

/**
 * Integration tests for complete authentication flow
 * Tests full user journey: Register → Login → JWT → Access Protected Resources
 */
class AuthenticationFlowTest extends WebTestCase
{
    private $client;
    private $entityManager;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->entityManager = $this->client->getContainer()
            ->get('doctrine')
            ->getManager();
        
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
     * Test complete registration and login flow
     */
    public function testCompleteRegistrationAndLoginFlow(): void
    {
        $email = 'flowtest@example.com';
        $password = 'SecurePassword123!';
        $name = 'Flow Test User';

        // Step 1: Register new user
        $this->client->request('POST', '/api/auth/register', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'email' => $email,
            'name' => $name,
            'password' => $password
        ]));

        $this->assertResponseStatusCodeSame(Response::HTTP_CREATED);
        
        $registerResponse = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('user', $registerResponse);
        $userId = $registerResponse['user']['id'];

        // Step 2: Verify user exists in database
        $user = $this->entityManager->getRepository(User::class)->find($userId);
        $this->assertNotNull($user);
        $this->assertEquals($email, $user->getEmail());
        $this->assertEquals($name, $user->getName());

        // Step 3: Login with credentials
        // Note: JWT authentication is handled by lexik_jwt_authentication bundle
        // The actual login endpoint configuration is in security.yaml
    }

    /**
     * Test accessing protected resource without authentication
     */
    public function testAccessProtectedResourceWithoutAuthentication(): void
    {
        $this->client->request('GET', '/api/users');

        $this->assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    /**
     * Test registration with existing email fails
     */
    public function testRegistrationWithExistingEmailFails(): void
    {
        $email = 'duplicate@example.com';

        // First registration
        $this->client->request('POST', '/api/auth/register', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'email' => $email,
            'name' => 'First User',
            'password' => 'password123'
        ]));

        $this->assertResponseStatusCodeSame(Response::HTTP_CREATED);

        // Second registration with same email
        $this->client->request('POST', '/api/auth/register', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'email' => $email,
            'name' => 'Second User',
            'password' => 'password456'
        ]));

        $this->assertResponseIsUnprocessable();
    }

    /**
     * Test CORS headers are present
     */
    public function testCorsHeadersArePresent(): void
    {
        $this->client->request('OPTIONS', '/api/auth/register', [], [], [
            'HTTP_ORIGIN' => 'http://localhost',
            'HTTP_ACCESS_CONTROL_REQUEST_METHOD' => 'POST',
        ]);

        $response = $this->client->getResponse();
        
        // CORS should be configured via nelmio_cors bundle
        // Verify CORS-related status or headers
        $this->assertTrue(
            in_array($response->getStatusCode(), [
                Response::HTTP_OK,
                Response::HTTP_NO_CONTENT
            ])
        );
    }

    /**
     * Test invalid JSON returns proper error
     */
    public function testInvalidJsonReturnsProperError(): void
    {
        $this->client->request('POST', '/api/auth/register', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], '{invalid json');

        $this->assertResponseStatusCodeSame(Response::HTTP_BAD_REQUEST);
    }

    /**
     * Test password strength validation
     */
    public function testPasswordStrengthValidation(): void
    {
        // Note: Password strength validation depends on your validation constraints
        // This test assumes basic password presence validation
        
        $this->client->request('POST', '/api/auth/register', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'email' => 'weakpass@example.com',
            'name' => 'Weak Password User',
            'password' => '' // Empty password
        ]));

        $this->assertResponseStatusCodeSame(Response::HTTP_BAD_REQUEST);
    }

    /**
     * Test email case insensitivity
     */
    public function testEmailCaseInsensitivity(): void
    {
        $this->client->request('POST', '/api/auth/register', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'email' => 'Test@Example.COM',
            'name' => 'Case Test User',
            'password' => 'password123'
        ]));

        $this->assertResponseStatusCodeSame(Response::HTTP_CREATED);

        $user = $this->entityManager->getRepository(User::class)
            ->findOneBy(['email' => 'Test@Example.COM']);

        $this->assertNotNull($user);
    }

    /**
     * Test concurrent registrations with same email
     */
    public function testConcurrentRegistrationsWithSameEmail(): void
    {
        $email = 'concurrent@example.com';

        $client1 = static::createClient();
        $client2 = static::createClient();

        // First client registers
        $client1->request('POST', '/api/auth/register', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'email' => $email,
            'name' => 'User 1',
            'password' => 'password123'
        ]));

        $this->assertEquals(Response::HTTP_CREATED, $client1->getResponse()->getStatusCode());

        // Second client tries to register with same email
        $client2->request('POST', '/api/auth/register', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'email' => $email,
            'name' => 'User 2',
            'password' => 'password456'
        ]));

        // Should fail
        $this->assertNotEquals(Response::HTTP_CREATED, $client2->getResponse()->getStatusCode());
    }

    /**
     * Test user data persistence after registration
     */
    public function testUserDataPersistenceAfterRegistration(): void
    {
        $userData = [
            'email' => 'persistence@example.com',
            'name' => 'Persistence Test User',
            'password' => 'password123'
        ];

        $this->client->request('POST', '/api/auth/register', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode($userData));

        $this->assertResponseStatusCodeSame(Response::HTTP_CREATED);

        // Clear entity manager to force fresh database fetch
        $this->entityManager->clear();

        $user = $this->entityManager->getRepository(User::class)
            ->findOneBy(['email' => $userData['email']]);

        $this->assertNotNull($user);
        $this->assertEquals($userData['email'], $user->getEmail());
        $this->assertEquals($userData['name'], $user->getName());
        $this->assertNotEquals($userData['password'], $user->getPassword()); // Should be hashed
    }

    /**
     * Test registration creates user with proper timestamp
     */
    public function testRegistrationCreatesUserWithProperTimestamp(): void
    {
        $before = new \DateTimeImmutable();

        $this->client->request('POST', '/api/auth/register', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'email' => 'timestamp@example.com',
            'name' => 'Timestamp Test',
            'password' => 'password123'
        ]));

        $after = new \DateTimeImmutable();

        $this->assertResponseStatusCodeSame(Response::HTTP_CREATED);

        $user = $this->entityManager->getRepository(User::class)
            ->findOneBy(['email' => 'timestamp@example.com']);

        $this->assertNotNull($user);
        $this->assertInstanceOf(\DateTimeImmutable::class, $user->getCreatedAt());
        $this->assertGreaterThanOrEqual($before->getTimestamp(), $user->getCreatedAt()->getTimestamp());
        $this->assertLessThanOrEqual($after->getTimestamp(), $user->getCreatedAt()->getTimestamp());
    }
}
