<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Client;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use PHPUnit\Framework\MockObject\MockObject;
use Doctrine\DBAL\Driver\PDOConnection;

class Testإدارة_المدرسة extends TestCase
{
    private $client;

    protected function setUp(): void
    {
        $this->client = new Client();
    }

    public function testGetAll(): void
    {
        $pdoMock = $this->createMock(PDOConnection::class);
        $pdoMock->method('query')->willReturn($pdoMock);

        $this->client->request('GET', '/api/إدارة_المدرسة');
        $response = $this->client->getResponse();

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertJson($response->getContent());
    }

    public function testGetById(): void
    {
        $pdoMock = $this->createMock(PDOConnection::class);
        $pdoMock->method('query')->willReturn($pdoMock);

        $this->client->request('GET', '/api/إدارة_المدرسة/1');
        $response = $this->client->getResponse();

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertJson($response->getContent());
    }

    public function testCreate(): void
    {
        $pdoMock = $this->createMock(PDOConnection::class);
        $pdoMock->method('query')->willReturn($pdoMock);

        $data = [
            'name' => 'إدارة المدرسة',
            'description' => 'وصف للمدرسة',
        ];

        $this->client->request('POST', '/api/إدارة_المدرسة', [], [], ['CONTENT_TYPE' => 'application/json'], json_encode($data));
        $response = $this->client->getResponse();

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertJson($response->getContent());
    }

    public function testUpdate(): void
    {
        $pdoMock = $this->createMock(PDOConnection::class);
        $pdoMock->method('query')->willReturn($pdoMock);

        $data = [
            'name' => 'إدارة المدرسة',
            'description' => 'وصف للمدرسة',
        ];

        $this->client->request('PUT', '/api/إدارة_المدرسة/1', [], [], ['CONTENT_TYPE' => 'application/json'], json_encode($data));
        $response = $this->client->getResponse();

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertJson($response->getContent());
    }

    public function testDelete(): void
    {
        $pdoMock = $this->createMock(PDOConnection::class);
        $pdoMock->method('query')->willReturn($pdoMock);

        $this->client->request('DELETE', '/api/إدارة_المدرسة/1');
        $response = $this->client->getResponse();

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


This test file uses the `Client` class from Symfony to simulate HTTP requests to the API. It uses the `createMock` method from PHPUnit to create mock objects for the PDO connection. The tests cover the following scenarios:

*   `testGetAll`: Tests the GET request to retrieve all records from the 'إدارة المدرسة' module.
*   `testGetById`: Tests the GET request to retrieve a single record from the 'إدارة المدرسة' module by ID.
*   `testCreate`: Tests the POST request to create a new record in the 'إدارة المدرسة' module.
*   `testUpdate`: Tests the PUT request to update an existing record in the 'إدارة المدرسة' module.
*   `testDelete`: Tests the DELETE request to delete a record from the 'إدارة المدرسة' module.

Each test method sends a request to the API, checks the response status code, and verifies that the response content is in JSON format.