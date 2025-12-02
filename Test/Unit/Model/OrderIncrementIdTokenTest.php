<?php

namespace Monext\Payline\Test\Unit\Model;

use Monext\Payline\Model\OrderIncrementIdToken;
use PHPUnit\Framework\TestCase;

class OrderIncrementIdTokenTest extends TestCase
{
    /**
     * @var OrderIncrementIdToken
     */
    private $model;

    protected function setUp(): void
    {
        $this->model = new OrderIncrementIdToken();
    }

    /**
     * Test expireSoon returns true when created_from_second is not set
     */
    public function testExpireSoonReturnsTrueWhenCreatedFromSecondIsNotSet(): void
    {
        // When created_from_second is not set, getData returns null/false
        // expireSoon should return true (!null = true)
        $result = $this->model->expireSoon();
        $this->assertTrue($result);
    }

    /**
     * Test expireSoon returns true when token has expired (created_from_second > expire time)
     */
    public function testExpireSoonReturnsTrueWhenTokenHasExpired(): void
    {
        // Set created_from_second to 800 (more than 12*60 = 720 seconds)
        $this->model->setData('created_from_second', 800);
        $result = $this->model->expireSoon(12);
        $this->assertTrue($result);
    }

    /**
     * Test expireSoon returns false when token is still valid (created_from_second <= expire time)
     */
    public function testExpireSoonReturnsFalseWhenTokenIsStillValid(): void
    {
        // Set created_from_second to 600 (less than 12*60 = 720 seconds)
        $this->model->setData('created_from_second', 600);
        $result = $this->model->expireSoon(12);
        $this->assertFalse($result);
    }

    /**
     * Test expireSoon with custom expireIn parameter
     */
    public function testExpireSoonWithCustomExpireInParameter(): void
    {
        // expireIn = 5 minutes = 300 seconds
        // created_from_second = 350 (more than 300)
        $this->model->setData('created_from_second', 350);
        $result = $this->model->expireSoon(5);
        $this->assertTrue($result);
    }

    /**
     * Test expireSoon returns false when created_from_second equals expire time
     */
    public function testExpireSoonReturnsFalseWhenCreatedFromSecondEqualsExpireTime(): void
    {
        // Set created_from_second to exactly 12*60 = 720 seconds
        $this->model->setData('created_from_second', 720);
        $result = $this->model->expireSoon(12);
        $this->assertFalse($result);
    }

    /**
     * Test expireSoon with float value (testing floor behavior)
     */
    public function testExpireSoonWithFloatValue(): void
    {
        // Set created_from_second to 725.9 (will be floored to 725)
        // 725 > 720, so token is expired
        $this->model->setData('created_from_second', 725.9);
        $result = $this->model->expireSoon(12);
        $this->assertTrue($result);
    }

    /**
     * Test expireSoon with float value just below expire time
     */
    public function testExpireSoonWithFloatValueJustBelowExpireTime(): void
    {
        // Set created_from_second to 719.9 (will be floored to 719)
        // 719 < 720, so token is still valid
        $this->model->setData('created_from_second', 719.9);
        $result = $this->model->expireSoon(12);
        $this->assertFalse($result);
    }

    /**
     * Test expireSoon with zero value
     */
    public function testExpireSoonWithZeroValue(): void
    {
        $this->model->setData('created_from_second', 0);
        $result = $this->model->expireSoon(12);
        $this->assertFalse($result);
    }

    /**
     * Test expireSoon returns true when created_from_second is empty string
     */
    public function testExpireSoonReturnsTrueWhenCreatedFromSecondIsEmptyString(): void
    {
        $this->model->setData('created_from_second', '');
        $result = $this->model->expireSoon(12);
        $this->assertTrue($result);
    }

    /**
     * Test expireSoon with negative value
     */
    public function testExpireSoonWithNegativeValue(): void
    {
        $this->model->setData('created_from_second', -100);
        $result = $this->model->expireSoon(12);
        $this->assertFalse($result);
    }

    /**
     * Test expireSoon with very large expireIn value
     */
    public function testExpireSoonWithLargeExpireInValue(): void
    {
        // expireIn = 1000 minutes = 60000 seconds
        // created_from_second = 50000 (less than 60000)
        $this->model->setData('created_from_second', 50000);
        $result = $this->model->expireSoon(1000);
        $this->assertFalse($result);
    }
}
