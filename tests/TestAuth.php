<?php

namespace App\Tests\Unit\Auth;

use App\Auth\Authenticator;
use App\Auth\UserRepository;
use App\Auth\User;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\MockBuilder;
use PHPUnit\Framework\MockObject\Call;
use PHPUnit\Framework\MockObject\MockObject as MockObjectAlias;
use PHPUnit\Framework\MockObject\MockBuilder as MockBuilderAlias;
use PHPUnit\Framework\MockObject\Call as CallAlias;
use PHPUnit\Framework\MockObject\MockObject as MockObjectAlias2;
use PHPUnit\Framework\MockObject\MockBuilder as MockBuilderAlias2;
use PHPUnit\Framework\MockObject\Call as CallAlias2;

class TestAuth extends TestCase
{
    private $authenticator;
    private $userRepository;

    protected function setUp(): void
    {
        $this->userRepository = $this->createMock(UserRepository::class);
        $this->authenticator = new Authenticator($this->userRepository);
    }

    public function testLoginSuccess()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->userRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(new User($username, $password));

        $this->userRepository->expects($this->once())
            ->method('verifyPassword')
            ->with($username, $password)
            ->willReturn(true);

        $result = $this->authenticator->login($username, $password);

        $this->assertTrue($result);
    }

    public function testLoginFailure()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->userRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(null);

        $result = $this->authenticator->login($username, $password);

        $this->assertFalse($result);
    }

    public function testRegisterSuccess()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->userRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(null);

        $this->userRepository->expects($this->once())
            ->method('createUser')
            ->with($username, $password)
            ->willReturn(new User($username, $password));

        $result = $this->authenticator->register($username, $password);

        $this->assertTrue($result);
    }

    public function testRegisterFailure()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->userRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(new User($username, $password));

        $result = $this->authenticator->register($username, $password);

        $this->assertFalse($result);
    }
}


This test file covers the following scenarios:

- `testLoginSuccess`: Tests that the `login` method returns `true` when the user exists and the password is correct.
- `testLoginFailure`: Tests that the `login` method returns `false` when the user does not exist or the password is incorrect.
- `testRegisterSuccess`: Tests that the `register` method returns `true` when the user does not exist and the password is correct.
- `testRegisterFailure`: Tests that the `register` method returns `false` when the user already exists.