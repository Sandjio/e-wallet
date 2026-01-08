<?php

namespace Emmanuel\EWallet\Tests\Core\Domain\ValueObject;

use Emmanuel\EWallet\Core\Domain\ValueObject\WalletId;
use PHPUnit\Framework\TestCase;
use InvalidArgumentException;

class WalletIdTest extends TestCase
{
    public function testWalletIdCreation(): void
    {
        $walletId = new WalletId('wallet-123');
        $this->assertEquals('wallet-123', $walletId->getValue());
    }

    public function testEmptyWalletId(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('WalletId cannot be empty');
        new WalletId('');
    }

    public function testWhitespaceWalletId(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new WalletId('   ');
    }

    public function testEquals(): void
    {
        $walletId1 = new WalletId('wallet-123');
        $walletId2 = new WalletId('wallet-123');
        $walletId3 = new WalletId('wallet-456');
        
        $this->assertTrue($walletId1->equals($walletId2));
        $this->assertFalse($walletId1->equals($walletId3));
    }
}
