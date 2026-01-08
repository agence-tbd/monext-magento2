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
}
