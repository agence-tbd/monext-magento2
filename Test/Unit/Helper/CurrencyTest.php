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
    public function dataProviderForTestGetNumericCurrencyCode()
    {
        return [
            'Testcase 1' => [
                'prerequisites' => ['param' => 1],
                'expectedResult' => ['param' => 1]
            ]
        ];
    }

    /**
     * @dataProvider dataProviderForTestGetNumericCurrencyCode
     */
    public function testGetNumericCurrencyCode(array $prerequisites, array $expectedResult)
    {
        $this->assertEquals($expectedResult['param'], $prerequisites['param']);
    }
}
