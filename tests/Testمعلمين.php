<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\ProfessorController;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use PDOException;

class TestProfessorController extends TestCase
{
    private $controller;
    private $pdoMock;

    protected function setUp(): void
    {
        $this->pdoMock = $this->createMock(PDO::class);
        $this->controller = new ProfessorController($this->pdoMock);
    }

    public function testGetProfessors()
    {
        $this->pdoMock->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM professors')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->controller->getProfessors();
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testCreateProfessor()
    {
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO professors (name, email) VALUES (:name, :email)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->controller->createProfessor(['name' => 'John Doe', 'email' => 'john@example.com']);
        $this->assertEquals(201, $response->getStatusCode());
    }

    public function testUpdateProfessor()
    {
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('UPDATE professors SET name = :name, email = :email WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->controller->updateProfessor(1, ['name' => 'Jane Doe', 'email' => 'jane@example.com']);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testDeleteProfessor()
    {
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM professors WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->controller->deleteProfessor(1);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testGetProfessorNotFound()
    {
        $this->pdoMock->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM professors WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->controller->getProfessor(1);
        $this->assertEquals(404, $response->getStatusCode());
    }

    public function testCreateProfessorInvalidData()
    {
        $response = $this->controller->createProfessor([]);
        $this->assertEquals(400, $response->getStatusCode());
    }

    public function testUpdateProfessorNotFound()
    {
        $response = $this->controller->updateProfessor(1, ['name' => 'Jane Doe', 'email' => 'jane@example.com']);
        $this->assertEquals(404, $response->getStatusCode());
    }

    public function testDeleteProfessorNotFound()
    {
        $response = $this->controller->deleteProfessor(1);
        $this->assertEquals(404, $response->getStatusCode());
    }
}


Note: This code assumes that the `ProfessorController` class has methods for each CRUD operation and that it uses a PDO instance to interact with the database. The tests are written using the PHPUnit framework and use mocking to isolate the dependencies of the controller.