<?php

namespace App\Tests\Unit\Auth;

use App\Auth\AuthService;
use App\Auth\UserRepository;
use App\Auth\User;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\MockBuilder;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

class TestAuth extends TestCase
{
    private $authService;
    private $userRepository;
    private $entityManager;
    private $tokenStorage;
    private $session;

    protected function setUp(): void
    {
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->userRepository = $this->createMock(UserRepository::class);
        $this->tokenStorage = $this->createMock(TokenStorageInterface::class);
        $this->session = $this->createMock(SessionInterface::class);

        $this->authService = new AuthService(
            $this->entityManager,
            $this->userRepository,
            $this->tokenStorage,
            $this->session
        );
    }

    public function testLoginSuccess()
    {
        $user = new User();
        $user->setId(1);
        $user->setUsername('test_user');
        $user->setPassword('password');

        $this->userRepository->expects($this->once())
            ->method('findOneByUsername')
            ->with('test_user')
            ->willReturn($user);

        $token = $this->createMock(TokenInterface::class);
        $this->tokenStorage->expects($this->once())
            ->method('setToken')
            ->with($token);

        $this->authService->login('test_user', 'password');
    }

    public function testLoginFailure()
    {
        $this->userRepository->expects($this->once())
            ->method('findOneByUsername')
            ->with('test_user')
            ->willReturn(null);

        $this->authService->login('test_user', 'password');
    }

    public function testRegisterSuccess()
    {
        $user = new User();
        $user->setId(1);
        $user->setUsername('test_user');
        $user->setPassword('password');

        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($user);

        $this->entityManager->expects($this->once())
            ->method('flush')
            ->willReturn(null);

        $this->authService->register('test_user', 'password');
    }

    public function testRegisterFailure()
    {
        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($this->isInstanceOf(User::class))
            ->willThrowException(new \Exception('Error registering user'));

        $this->authService->register('test_user', 'password');
    }
}


This test file covers the following scenarios:

- `testLoginSuccess`: Tests that the `login` method of the `AuthService` class successfully logs in a user when the username and password are correct.
- `testLoginFailure`: Tests that the `login` method of the `AuthService` class fails to log in a user when the username and password are incorrect.
- `testRegisterSuccess`: Tests that the `register` method of the `AuthService` class successfully registers a new user when the username and password are correct.
- `testRegisterFailure`: Tests that the `register` method of the `AuthService` class fails to register a new user when there is an error persisting the user to the database.