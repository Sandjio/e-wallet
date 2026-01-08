<?php

namespace Emmanuel\EWallet\Tests\Core\Domain\ValueObject;

use Emmanuel\EWallet\Core\Domain\ValueObject\UserId;
use PHPUnit\Framework\TestCase;
use InvalidArgumentException;

class UserIdTest extends TestCase
{
    public function testUserIdCreation(): void
    {
        $userId = new UserId('user-123');
        $this->assertEquals('user-123', $userId->getValue());
    }

    public function testEmptyUserId(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('UserId cannot be empty');
        new UserId('');
    }

    public function testWhitespaceUserId(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new UserId('   ');
    }

    public function testEquals(): void
    {
        $userId1 = new UserId('user-123');
        $userId2 = new UserId('user-123');
        $userId3 = new UserId('user-456');
        
        $this->assertTrue($userId1->equals($userId2));
        $this->assertFalse($userId1->equals($userId3));
    }
}
