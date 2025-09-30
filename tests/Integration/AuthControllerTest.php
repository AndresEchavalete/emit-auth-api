<?php

namespace SlimSeed\Tests\Integration;

use PHPUnit\Framework\TestCase;
use Slim\App;
use Slim\Factory\AppFactory;
use Slim\Psr7\Environment;
use Slim\Psr7\Factory\ServerRequestFactory;
use Slim\Psr7\Factory\ResponseFactory;
use SlimSeed\Shared\Container\ContainerBuilder;

class AuthControllerTest extends TestCase
{
    private App $app;

    protected function setUp(): void
    {
        // Set up test environment
        $_ENV['APP_ENV'] = 'testing';
        $_ENV['JWT_SECRET'] = 'test-secret-key';
        $_ENV['JWT_ALGORITHM'] = 'HS256';
        $_ENV['JWT_ACCESS_TOKEN_TTL'] = '3600';
        $_ENV['JWT_REFRESH_TOKEN_TTL'] = '86400';
        $_ENV['MAIL_FROM_ADDRESS'] = 'test@example.com';
        $_ENV['MAIL_FROM_NAME'] = 'Test App';
        $_ENV['APP_URL'] = 'http://localhost';
        $_ENV['REDIS_HOST'] = 'localhost';
        $_ENV['REDIS_PORT'] = '6379';

        $container = ContainerBuilder::build();
        $this->app = AppFactory::createFromContainer($container);
        
        // Register routes
        \SlimSeed\Presentation\Routes\ApiRoutes::register($this->app);
    }

    public function testRegisterUser(): void
    {
        $request = $this->createRequest('POST', '/api/auth/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'Password123'
        ]);

        $response = $this->app->handle($request);
        $responseBody = json_decode($response->getBody()->getContents(), true);

        $this->assertEquals(201, $response->getStatusCode());
        $this->assertTrue($responseBody['success']);
        $this->assertArrayHasKey('data', $responseBody);
        $this->assertEquals('Test User', $responseBody['data']['name']);
        $this->assertEquals('test@example.com', $responseBody['data']['email']);
    }

    public function testRegisterUserWithInvalidData(): void
    {
        $request = $this->createRequest('POST', '/api/auth/register', [
            'name' => 'T', // Too short
            'email' => 'invalid-email',
            'password' => '123' // Too short
        ]);

        $response = $this->app->handle($request);
        $responseBody = json_decode($response->getBody()->getContents(), true);

        $this->assertEquals(400, $response->getStatusCode());
        $this->assertFalse($responseBody['success']);
        $this->assertStringContainsString('inválidos', $responseBody['message']);
    }

    public function testLoginWithValidCredentials(): void
    {
        // First register a user
        $this->registerTestUser();

        $request = $this->createRequest('POST', '/api/auth/login', [
            'email' => 'test@example.com',
            'password' => 'Password123'
        ]);

        $response = $this->app->handle($request);
        $responseBody = json_decode($response->getBody()->getContents(), true);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertTrue($responseBody['success']);
        $this->assertArrayHasKey('data', $responseBody);
        $this->assertArrayHasKey('access_token', $responseBody['data']);
        $this->assertArrayHasKey('refresh_token', $responseBody['data']);
        $this->assertArrayHasKey('user', $responseBody['data']);
    }

    public function testLoginWithInvalidCredentials(): void
    {
        $request = $this->createRequest('POST', '/api/auth/login', [
            'email' => 'nonexistent@example.com',
            'password' => 'wrongpassword'
        ]);

        $response = $this->app->handle($request);
        $responseBody = json_decode($response->getBody()->getContents(), true);

        $this->assertEquals(401, $response->getStatusCode());
        $this->assertFalse($responseBody['success']);
        $this->assertStringContainsString('inválidas', $responseBody['message']);
    }

    public function testRefreshToken(): void
    {
        // First register and login to get tokens
        $this->registerTestUser();
        $tokens = $this->loginTestUser();

        $request = $this->createRequest('POST', '/api/auth/refresh', [
            'refresh_token' => $tokens['refresh_token']
        ]);

        $response = $this->app->handle($request);
        $responseBody = json_decode($response->getBody()->getContents(), true);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertTrue($responseBody['success']);
        $this->assertArrayHasKey('access_token', $responseBody['data']);
        $this->assertArrayHasKey('refresh_token', $responseBody['data']);
    }

    public function testGetCurrentUser(): void
    {
        // First register and login to get tokens
        $this->registerTestUser();
        $tokens = $this->loginTestUser();

        $request = $this->createRequest('GET', '/api/auth/me');
        $request = $request->withHeader('Authorization', 'Bearer ' . $tokens['access_token']);

        $response = $this->app->handle($request);
        $responseBody = json_decode($response->getBody()->getContents(), true);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertTrue($responseBody['success']);
        $this->assertArrayHasKey('user', $responseBody['data']);
        $this->assertEquals('test@example.com', $responseBody['data']['user']['email']);
    }

    public function testGetCurrentUserWithoutToken(): void
    {
        $request = $this->createRequest('GET', '/api/auth/me');

        $response = $this->app->handle($request);
        $responseBody = json_decode($response->getBody()->getContents(), true);

        $this->assertEquals(401, $response->getStatusCode());
        $this->assertFalse($responseBody['success']);
        $this->assertStringContainsString('requerido', $responseBody['message']);
    }

    public function testLogout(): void
    {
        // First register and login to get tokens
        $this->registerTestUser();
        $tokens = $this->loginTestUser();

        $request = $this->createRequest('POST', '/api/auth/logout');
        $request = $request->withHeader('Authorization', 'Bearer ' . $tokens['access_token']);

        $response = $this->app->handle($request);
        $responseBody = json_decode($response->getBody()->getContents(), true);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertTrue($responseBody['success']);
    }

    private function createRequest(string $method, string $path, array $body = null): \Psr\Http\Message\ServerRequestInterface
    {
        $request = (new ServerRequestFactory())->createServerRequest($method, $path);
        
        if ($body) {
            $request = $request->withHeader('Content-Type', 'application/json');
            $request->getBody()->write(json_encode($body));
        }
        
        return $request;
    }

    private function registerTestUser(): void
    {
        $request = $this->createRequest('POST', '/api/auth/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'Password123'
        ]);

        $this->app->handle($request);
    }

    private function loginTestUser(): array
    {
        $request = $this->createRequest('POST', '/api/auth/login', [
            'email' => 'test@example.com',
            'password' => 'Password123'
        ]);

        $response = $this->app->handle($request);
        $responseBody = json_decode($response->getBody()->getContents(), true);
        
        return $responseBody['data'];
    }
}
