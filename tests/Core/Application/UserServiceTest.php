<?php

namespace Emmanuel\EWallet\Tests\Core\Application;

use Emmanuel\EWallet\Core\Application\UserService;
use Emmanuel\EWallet\Core\Domain\Entity\User;
use Emmanuel\EWallet\Core\Port\Out\UserRepository;
use Emmanuel\EWallet\Core\Port\Out\WalletRepository;
use PHPUnit\Framework\TestCase;

class UserServiceTest extends TestCase
{
    private UserService $userService;
    private UserRepository&\PHPUnit\Framework\MockObject\MockObject $userRepository;
    private WalletRepository&\PHPUnit\Framework\MockObject\Stub $walletRepository;

    protected function setUp(): void
    {
        $this->userRepository = $this->createMock(UserRepository::class);
        $this->walletRepository = $this->createStub(WalletRepository::class);
        $this->userService = new UserService($this->userRepository, $this->walletRepository);
    }

    public function testRegisterSuccess(): void
    {
        $walletRepository = $this->createMock(WalletRepository::class);
        $userService = new UserService($this->userRepository, $walletRepository);

        $this->userRepository
            ->expects($this->once())
            ->method('findByEmail')
            ->with('test@example.com')
            ->willReturn(null);

        $savedUser = new User(1, 'test@example.com', 'hashed_password', 'John', 'Doe', '237123456789');
        
        $this->userRepository
            ->expects($this->once())
            ->method('save')
            ->willReturn($savedUser);

        $walletRepository
            ->expects($this->once())
            ->method('create')
            ->with(1);

        $user = $userService->register(
            'test@example.com',
            'password123',
            'John',
            'Doe',
            '237123456789'
        );

        $this->assertEquals(1, $user->getId());
        $this->assertEquals('test@example.com', $user->getEmail());
    }

    public function testRegisterWithExistingEmail(): void
    {
        $existingUser = new User(1, 'test@example.com', 'hashed', 'John', 'Doe', '237123456789');
        
        $this->userRepository
            ->expects($this->once())
            ->method('findByEmail')
            ->with('test@example.com')
            ->willReturn($existingUser);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('User with this email already exists');

        $this->userService->register(
            'test@example.com',
            'password123',
            'John',
            'Doe',
            '237123456789'
        );
    }

    public function testRegisterWithInvalidOrangeMoneyNumber(): void
    {
        $this->userRepository
            ->expects($this->once())
            ->method('findByEmail')
            ->willReturn(null);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid Orange Money number format');

        $this->userService->register(
            'test@example.com',
            'password123',
            'John',
            'Doe',
            'invalid'
        );
    }

    public function testLoginSuccess(): void
    {
        $hashedPassword = password_hash('password123', PASSWORD_DEFAULT);
        $user = new User(1, 'test@example.com', $hashedPassword, 'John', 'Doe', '237123456789');

        $this->userRepository
            ->expects($this->once())
            ->method('findByEmail')
            ->with('test@example.com')
            ->willReturn($user);

        $loggedInUser = $this->userService->login('test@example.com', 'password123');

        $this->assertEquals($user->getId(), $loggedInUser->getId());
    }

    public function testLoginWithInvalidEmail(): void
    {
        $this->userRepository
            ->expects($this->once())
            ->method('findByEmail')
            ->with('wrong@example.com')
            ->willReturn(null);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid email or password');

        $this->userService->login('wrong@example.com', 'password123');
    }

    public function testLoginWithInvalidPassword(): void
    {
        $hashedPassword = password_hash('correct_password', PASSWORD_DEFAULT);
        $user = new User(1, 'test@example.com', $hashedPassword, 'John', 'Doe', '237123456789');

        $this->userRepository
            ->expects($this->once())
            ->method('findByEmail')
            ->with('test@example.com')
            ->willReturn($user);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid email or password');

        $this->userService->login('test@example.com', 'wrong_password');
    }
}

