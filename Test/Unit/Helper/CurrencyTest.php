<?php
namespace Monext\Payline\Test\Unit\Helper;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;

/**
 * @covers \Monext\Payline\Helper\Currency
 */
class CurrencyTest extends TestCase
{
    /**
     * Object to test
     *
     * @var \Monext\Payline\Helper\Currency
     */
    private $testObject;

    /**
     * Main set up method
     */
    public function setUp() : void
    {
        $this->testObject = new \Monext\Payline\Helper\Currency();
    }

    /**
     * @return array
     */
    public function currencyCodeProvider()
    {
        return [
            'EUR' => ['EUR', '978'],
            'USD' => ['USD', '840'],
            'GBP' => ['GBP', '826'],
            'JPY' => ['JPY', '392'],
            'Invalid' => ['XYZ', '0000']
        ];
    }

    /**
     * @dataProvider currencyCodeProvider
     */
    public function testGetNumericCurrencyCode($alphaCode, $expectedNumeric)
    {
        $result = $this->testObject->getNumericCurrencyCode($alphaCode);
        $this->assertEquals($expectedNumeric, $result);
    }
}
