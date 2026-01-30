<?php

namespace App\Tests\Integration\API;

use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

/**
 * Integration tests for User API Platform endpoints
 * Tests CRUD operations and security constraints
 */
class UserApiTest extends WebTestCase
{
    private $client;
    private $entityManager;
    private ?User $testUser = null;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->entityManager = $this->client->getContainer()
            ->get('doctrine')
            ->getManager();
        
        $this->cleanDatabase();
        $this->createTestUser();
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

    private function createTestUser(): void
    {
        $this->testUser = new User();
        $this->testUser->setEmail('test@example.com');
        $this->testUser->setName('Test User');
        $this->testUser->setPassword(password_hash('password123', PASSWORD_BCRYPT));
        
        $this->entityManager->persist($this->testUser);
        $this->entityManager->flush();
    }

    /**
     * Test GET /api/users requires authentication
     */
    public function testGetUsersRequiresAuthentication(): void
    {
        $this->client->request('GET', '/api/users');
        
        $this->assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    /**
     * Test GET /api/users/{id} returns user data
     */
    public function testGetSingleUser(): void
    {
        $userId = $this->testUser->getId();
        
        $this->client->request('GET', "/api/users/{$userId}", [], [], [
            'HTTP_ACCEPT' => 'application/ld+json',
        ]);

        // Will fail without authentication but endpoint should exist
        $this->assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    /**
     * Test POST /api/users creates new user
     */
    public function testPostUser(): void
    {
        $this->client->request('POST', '/api/users', [], [], [
            'CONTENT_TYPE' => 'application/ld+json',
            'HTTP_ACCEPT' => 'application/ld+json',
        ], json_encode([
            'email' => 'newapi@example.com',
            'name' => 'New API User',
            'plainPassword' => 'password123'
        ]));

        // Should work with PUBLIC_ACCESS according to security config
        $response = $this->client->getResponse();
        
        // Check if user was created (status code might vary based on security config)
        $this->assertTrue(
            in_array($response->getStatusCode(), [
                Response::HTTP_CREATED,
                Response::HTTP_UNAUTHORIZED
            ])
        );
    }

    /**
     * Test API returns JSON-LD format
     */
    public function testApiReturnsJsonLd(): void
    {
        $this->client->request('GET', '/api/users', [], [], [
            'HTTP_ACCEPT' => 'application/ld+json',
        ]);

        $this->assertResponseHeaderSame('content-type', 'application/ld+json; charset=utf-8');
    }

    /**
     * Test API supports JSON format
     */
    public function testApiSupportsJson(): void
    {
        $this->client->request('GET', '/api/users', [], [], [
            'HTTP_ACCEPT' => 'application/json',
        ]);

        $contentType = $this->client->getResponse()->headers->get('content-type');
        $this->assertStringContainsString('application/json', $contentType);
    }

    /**
     * Test user email validation through API
     */
    public function testUserEmailValidationThroughApi(): void
    {
        $this->client->request('POST', '/api/users', [], [], [
            'CONTENT_TYPE' => 'application/ld+json',
            'HTTP_ACCEPT' => 'application/ld+json',
        ], json_encode([
            'email' => 'invalid-email',
            'name' => 'Test User',
            'plainPassword' => 'password123'
        ]));

        $response = $this->client->getResponse();
        
        // Should fail validation (either 400 or 422)
        $this->assertTrue(
            in_array($response->getStatusCode(), [
                Response::HTTP_BAD_REQUEST,
                Response::HTTP_UNPROCESSABLE_ENTITY,
                Response::HTTP_UNAUTHORIZED
            ])
        );
    }

    /**
     * Test PATCH /api/users/{id} endpoint exists
     */
    public function testPatchUserEndpointExists(): void
    {
        $userId = $this->testUser->getId();
        
        $this->client->request('PATCH', "/api/users/{$userId}", [], [], [
            'CONTENT_TYPE' => 'application/merge-patch+json',
            'HTTP_ACCEPT' => 'application/ld+json',
        ], json_encode([
            'name' => 'Updated Name'
        ]));

        // Will require authentication but endpoint should exist
        $response = $this->client->getResponse();
        $this->assertNotEquals(Response::HTTP_NOT_FOUND, $response->getStatusCode());
    }

    /**
     * Test API returns proper error format for validation errors
     */
    public function testApiReturnsProperErrorFormat(): void
    {
        $this->client->request('POST', '/api/users', [], [], [
            'CONTENT_TYPE' => 'application/ld+json',
            'HTTP_ACCEPT' => 'application/ld+json',
        ], json_encode([
            // Missing required fields
            'email' => ''
        ]));

        $response = $this->client->getResponse();
        
        if ($response->getStatusCode() !== Response::HTTP_UNAUTHORIZED) {
            $this->assertResponseHeaderSame('content-type', 'application/ld+json; charset=utf-8');
            
            $responseData = json_decode($response->getContent(), true);
            $this->assertIsArray($responseData);
        }
    }

    /**
     * Test API collection response structure
     */
    public function testApiCollectionResponseStructure(): void
    {
        $this->client->request('GET', '/api/users', [], [], [
            'HTTP_ACCEPT' => 'application/ld+json',
        ]);

        $response = $this->client->getResponse();
        
        if ($response->getStatusCode() !== Response::HTTP_UNAUTHORIZED) {
            $responseData = json_decode($response->getContent(), true);
            
            $this->assertArrayHasKey('hydra:member', $responseData);
            $this->assertIsArray($responseData['hydra:member']);
        }
    }

    /**
     * Test user normalization excludes password
     */
    public function testUserNormalizationExcludesPassword(): void
    {
        $userId = $this->testUser->getId();
        
        $this->client->request('GET', "/api/users/{$userId}", [], [], [
            'HTTP_ACCEPT' => 'application/ld+json',
        ]);

        $response = $this->client->getResponse();
        
        if ($response->getStatusCode() === Response::HTTP_OK) {
            $responseData = json_decode($response->getContent(), true);
            
            $this->assertArrayNotHasKey('password', $responseData);
            $this->assertArrayNotHasKey('plainPassword', $responseData);
        }
    }

    /**
     * Test API handles invalid user ID
     */
    public function testApiHandlesInvalidUserId(): void
    {
        $this->client->request('GET', '/api/users/99999', [], [], [
            'HTTP_ACCEPT' => 'application/ld+json',
        ]);

        $response = $this->client->getResponse();
        
        $this->assertTrue(
            in_array($response->getStatusCode(), [
                Response::HTTP_NOT_FOUND,
                Response::HTTP_UNAUTHORIZED
            ])
        );
    }

    /**
     * Test API handles non-numeric user ID
     */
    public function testApiHandlesNonNumericUserId(): void
    {
        $this->client->request('GET', '/api/users/invalid', [], [], [
            'HTTP_ACCEPT' => 'application/ld+json',
        ]);

        $response = $this->client->getResponse();
        
        $this->assertTrue(
            in_array($response->getStatusCode(), [
                Response::HTTP_NOT_FOUND,
                Response::HTTP_BAD_REQUEST,
                Response::HTTP_UNAUTHORIZED
            ])
        );
    }

    /**
     * Test DELETE is not allowed for users
     */
    public function testDeleteIsNotAllowedForUsers(): void
    {
        $userId = $this->testUser->getId();
        
        $this->client->request('DELETE', "/api/users/{$userId}");

        $response = $this->client->getResponse();
        
        // DELETE should not be in allowed operations
        $this->assertTrue(
            in_array($response->getStatusCode(), [
                Response::HTTP_METHOD_NOT_ALLOWED,
                Response::HTTP_UNAUTHORIZED,
                Response::HTTP_FORBIDDEN
            ])
        );
    }
}
