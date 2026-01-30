<?php

namespace App\Tests\Integration\Controller;

use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

/**
 * Integration tests for AuthController
 * Tests authentication endpoints and flows
 */
class AuthControllerTest extends WebTestCase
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
        $connection->executeStatement('DELETE FROM users');
    }

    /**
     * Test user registration with valid data
     */
    public function testRegisterWithValidData(): void
    {
        $this->client->request('POST', '/api/auth/register', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'email' => 'newuser@example.com',
            'name' => 'New User',
            'password' => 'SecurePassword123!'
        ]));

        $this->assertResponseStatusCodeSame(Response::HTTP_CREATED);
        $this->assertResponseHeaderSame('content-type', 'application/json');

        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertArrayHasKey('message', $responseData);
        $this->assertArrayHasKey('user', $responseData);
        $this->assertEquals('newuser@example.com', $responseData['user']['email']);
        $this->assertEquals('New User', $responseData['user']['name']);
        $this->assertArrayHasKey('id', $responseData['user']);
    }

    /**
     * Test registration with missing email
     */
    public function testRegisterWithMissingEmail(): void
    {
        $this->client->request('POST', '/api/auth/register', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'name' => 'Test User',
            'password' => 'password123'
        ]));

        $this->assertResponseStatusCodeSame(Response::HTTP_BAD_REQUEST);
        
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('errors', $responseData);
    }

    /**
     * Test registration with invalid email format
     */
    public function testRegisterWithInvalidEmailFormat(): void
    {
        $this->client->request('POST', '/api/auth/register', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'email' => 'invalid-email',
            'name' => 'Test User',
            'password' => 'password123'
        ]));

        $this->assertResponseStatusCodeSame(Response::HTTP_BAD_REQUEST);
        
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('errors', $responseData);
        $this->assertArrayHasKey('email', $responseData['errors']);
    }

    /**
     * Test registration with missing name
     */
    public function testRegisterWithMissingName(): void
    {
        $this->client->request('POST', '/api/auth/register', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'email' => 'test@example.com',
            'password' => 'password123'
        ]));

        $this->assertResponseStatusCodeSame(Response::HTTP_BAD_REQUEST);
        
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('errors', $responseData);
    }

    /**
     * Test registration with missing password
     */
    public function testRegisterWithMissingPassword(): void
    {
        $this->client->request('POST', '/api/auth/register', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'email' => 'test@example.com',
            'name' => 'Test User'
        ]));

        $this->assertResponseStatusCodeSame(Response::HTTP_BAD_REQUEST);
    }

    /**
     * Test registration with duplicate email
     */
    public function testRegisterWithDuplicateEmail(): void
    {
        // First registration
        $this->client->request('POST', '/api/auth/register', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'email' => 'duplicate@example.com',
            'name' => 'First User',
            'password' => 'password123'
        ]));

        $this->assertResponseStatusCodeSame(Response::HTTP_CREATED);

        // Second registration with same email
        $this->client->request('POST', '/api/auth/register', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'email' => 'duplicate@example.com',
            'name' => 'Second User',
            'password' => 'password456'
        ]));

        // Should fail due to unique constraint
        $this->assertResponseStatusCodeSame(Response::HTTP_INTERNAL_SERVER_ERROR);
    }

    /**
     * Test password is hashed in database
     */
    public function testPasswordIsHashedInDatabase(): void
    {
        $plainPassword = 'MySecurePassword123!';
        
        $this->client->request('POST', '/api/auth/register', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'email' => 'hashtest@example.com',
            'name' => 'Hash Test User',
            'password' => $plainPassword
        ]));

        $this->assertResponseStatusCodeSame(Response::HTTP_CREATED);

        // Verify password is hashed in database
        $user = $this->entityManager->getRepository(User::class)
            ->findOneBy(['email' => 'hashtest@example.com']);

        $this->assertNotNull($user);
        $this->assertNotEquals($plainPassword, $user->getPassword());
        $this->assertStringStartsWith('$', $user->getPassword()); // Bcrypt/Argon hash starts with $
    }

    /**
     * Test registration creates user with default role
     */
    public function testRegistrationCreatesUserWithDefaultRole(): void
    {
        $this->client->request('POST', '/api/auth/register', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'email' => 'roletest@example.com',
            'name' => 'Role Test User',
            'password' => 'password123'
        ]));

        $this->assertResponseStatusCodeSame(Response::HTTP_CREATED);

        $user = $this->entityManager->getRepository(User::class)
            ->findOneBy(['email' => 'roletest@example.com']);

        $this->assertNotNull($user);
        $this->assertContains('ROLE_USER', $user->getRoles());
    }

    /**
     * Test registration with empty JSON
     */
    public function testRegisterWithEmptyJson(): void
    {
        $this->client->request('POST', '/api/auth/register', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([]));

        $this->assertResponseStatusCodeSame(Response::HTTP_BAD_REQUEST);
    }

    /**
     * Test registration with malformed JSON
     */
    public function testRegisterWithMalformedJson(): void
    {
        $this->client->request('POST', '/api/auth/register', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], '{invalid json}');

        $this->assertResponseStatusCodeSame(Response::HTTP_BAD_REQUEST);
    }

    /**
     * Test registration response does not include password
     */
    public function testRegistrationResponseDoesNotIncludePassword(): void
    {
        $this->client->request('POST', '/api/auth/register', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'email' => 'security@example.com',
            'name' => 'Security Test',
            'password' => 'SecurePassword123!'
        ]));

        $this->assertResponseStatusCodeSame(Response::HTTP_CREATED);
        
        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertArrayNotHasKey('password', $responseData['user']);
        $this->assertArrayNotHasKey('plainPassword', $responseData['user']);
    }

    /**
     * Test registration with very long name
     */
    public function testRegisterWithVeryLongName(): void
    {
        $longName = str_repeat('A', 101); // Assuming max length is 100
        
        $this->client->request('POST', '/api/auth/register', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'email' => 'longname@example.com',
            'name' => $longName,
            'password' => 'password123'
        ]));

        $this->assertResponseStatusCodeSame(Response::HTTP_BAD_REQUEST);
    }

    /**
     * Test registration creates user with createdAt timestamp
     */
    public function testRegistrationCreatesUserWithTimestamp(): void
    {
        $this->client->request('POST', '/api/auth/register', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'email' => 'timestamp@example.com',
            'name' => 'Timestamp User',
            'password' => 'password123'
        ]));

        $this->assertResponseStatusCodeSame(Response::HTTP_CREATED);

        $user = $this->entityManager->getRepository(User::class)
            ->findOneBy(['email' => 'timestamp@example.com']);

        $this->assertNotNull($user);
        $this->assertInstanceOf(\DateTimeImmutable::class, $user->getCreatedAt());
        
        // Verify timestamp is recent (within last minute)
        $now = new \DateTimeImmutable();
        $diff = $now->getTimestamp() - $user->getCreatedAt()->getTimestamp();
        $this->assertLessThan(60, $diff);
    }

    /**
     * Test login endpoint exists
     */
    public function testLoginEndpointExists(): void
    {
        $this->client->request('POST', '/api/auth/login');
        
        // Should not return 404
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
    }

    /**
     * Test registration with special characters in name
     */
    public function testRegisterWithSpecialCharactersInName(): void
    {
        $this->client->request('POST', '/api/auth/register', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'email' => 'special@example.com',
            'name' => 'José María Pérez',
            'password' => 'password123'
        ]));

        $this->assertResponseStatusCodeSame(Response::HTTP_CREATED);
        
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertEquals('José María Pérez', $responseData['user']['name']);
    }
}
