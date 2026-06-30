<?php

declare(strict_types=1);

namespace App\Tests;

use App\Controllers\مدرسينController;
use App\Models\مدرسين;
use PHPUnit\Framework\TestCase;
use Prophecy\Prophet;
use Prophecy\PhpUnit\ProphecyTrait;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use Slim\Psr7\Factory\StreamFactory;
use Slim\Psr7\Response;

class Testمدرسين extends TestCase
{
    use ProphecyTrait;

    private $prophet;
    private $مدرسينController;
    private $request;
    private $response;

    protected function setUp(): void
    {
        $this->prophet = new Prophet();
        $this->مدرسينController = new مدرسينController();
        $this->request = $this->prophet->prophesize(ServerRequestInterface::class);
        $this->response = $this->prophet->prophesize(ResponseInterface::class);
    }

    public function testGetمدرسين(): void
    {
        $streamFactory = new StreamFactory();
        $response = new Response(200);
        $response->getBody()->write(json_encode(['message' => 'مدرسين retrieved successfully']));

        $this->request->getMethod()->willReturn('GET');
        $this->request->getUri()->willReturn('/مدرسين');
        $this->response->reveal()->willReturn($response);

        $result = $this->مدرسينController->getمدرسين($this->request->reveal(), $this->response->reveal());

        $this->assertInstanceOf(ResponseInterface::class, $result);
        $this->assertEquals(200, $result->getStatusCode());
    }

    public function testCreateمدرسين(): void
    {
        $streamFactory = new StreamFactory();
        $response = new Response(201);
        $response->getBody()->write(json_encode(['message' => 'مدرسين created successfully']));

        $this->request->getMethod()->willReturn('POST');
        $this->request->getParsedBody()->willReturn(['name' => 'Test Teacher', 'email' => 'test@example.com']);
        $this->request->getUri()->willReturn('/مدرسين');
        $this->response->reveal()->willReturn($response);

        $result = $this->مدرسينController->createمدرسين($this->request->reveal(), $this->response->reveal());

        $this->assertInstanceOf(ResponseInterface::class, $result);
        $this->assertEquals(201, $result->getStatusCode());
    }

    public function testUpdateمدرسين(): void
    {
        $streamFactory = new StreamFactory();
        $response = new Response(200);
        $response->getBody()->write(json_encode(['message' => 'مدرسين updated successfully']));

        $this->request->getMethod()->willReturn('PUT');
        $this->request->getParsedBody()->willReturn(['name' => 'Updated Teacher', 'email' => 'updated@example.com']);
        $this->request->getUri()->willReturn('/مدرسين/1');
        $this->response->reveal()->willReturn($response);

        $result = $this->مدرسينController->updateمدرسين($this->request->reveal(), $this->response->reveal(), ['id' => 1]);

        $this->assertInstanceOf(ResponseInterface::class, $result);
        $this->assertEquals(200, $result->getStatusCode());
    }

    public function testDeleteمدرسين(): void
    {
        $streamFactory = new StreamFactory();
        $response = new Response(200);
        $response->getBody()->write(json_encode(['message' => 'مدرسين deleted successfully']));

        $this->request->getMethod()->willReturn('DELETE');
        $this->request->getUri()->willReturn('/مدرسين/1');
        $this->response->reveal()->willReturn($response);

        $result = $this->مدرسينController->deleteمدرسين($this->request->reveal(), $this->response->reveal(), ['id' => 1]);

        $this->assertInstanceOf(ResponseInterface::class, $result);
        $this->assertEquals(200, $result->getStatusCode());
    }
}