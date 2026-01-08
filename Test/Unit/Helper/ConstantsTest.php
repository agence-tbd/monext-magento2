<?php
namespace Monext\Payline\Test\Unit\Helper;

use PHPUnit\Framework\TestCase;

/**
 * @covers \Monext\Payline\Helper\Constants
 */
class ConstantsTest extends TestCase
{
    /**
     * Object to test
     *
     * @var \Monext\Payline\Helper\Constants
     */
    private $testObject;

    /**
     * Main set up method
     */
    public function setUp() : void
    {
        $this->testObject = new \Monext\Payline\Helper\Constants();
    }

    public function testConstantsDefined()
    {
        $this->assertEquals('payline_merchant_contract_import_flag', \Monext\Payline\Helper\Constants::CACHE_KEY_MERCHANT_CONTRACT_IMPORT_FLAG);
    }

    public function testAvailableWebPaymentPaylineContainsExpectedValues()
    {
        $expected = [
            \Monext\Payline\Helper\Constants::WEB_PAYMENT_CPT,
            \Monext\Payline\Helper\Constants::WEB_PAYMENT_NX,
            \Monext\Payline\Helper\Constants::WEB_PAYMENT_REC
        ];
        $this->assertEquals($expected, \Monext\Payline\Helper\Constants::AVAILABLE_WEB_PAYMENT_PAYLINE);
    }

    public function testTokenUsageConstantsAreDefined()
    {
        $this->assertEquals(1, \Monext\Payline\Helper\Constants::TOKEN_USAGE_ONCE);
        $this->assertEquals(2, \Monext\Payline\Helper\Constants::TOKEN_USAGE_ONCE_HISTORY);
        $this->assertEquals(3, \Monext\Payline\Helper\Constants::TOKEN_USAGE_RECYCLE);
    }
}
