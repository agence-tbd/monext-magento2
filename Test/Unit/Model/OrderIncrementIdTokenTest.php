<?php

use PHPUnit\Framework\TestCase;
use Monext\Payline\Model\OrderIncrementIdToken;

class OrderIncrementIdTokenTest extends TestCase
{
    public function testExpireSoonWithNoCreatedFromSecond()
    {
        $token = new OrderIncrementIdToken();
        $this->assertTrue($token->expireSoon());
    }

    public function testExpireSoonWithRecentCreation()
    {
        $token = new OrderIncrementIdToken();
        $token->setData('created_from_second', 60); // 1 minute
        $this->assertFalse($token->expireSoon(12));
    }

    public function testExpireSoonWithOldCreation()
    {
        $token = new OrderIncrementIdToken();
        $token->setData('created_from_second', 13 * 60); // 13 minutes
        $this->assertTrue($token->expireSoon(12));
    }
}