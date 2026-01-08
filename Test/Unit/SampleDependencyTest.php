<?php
use PHPUnit\Framework\TestCase;

class SampleDependencyTest extends TestCase
{
    public function testMagentoInterfaceIsAvailable()
    {
        $fqcn = \Magento\Framework\App\Config\ScopeConfigInterface::class;
        $this->assertTrue(interface_exists($fqcn) || class_exists($fqcn));
    }

    public function testCanMockMissingMagentoType()
    {
        // Utilise un type qui n'existe pas physiquement ; le bootstrap doit le créer
        $fqcn = 'Magento\\Some\\NonExistent\\Api\\ThingInterface';
        $this->assertFalse(class_exists($fqcn, false) && interface_exists($fqcn, false)); // avant autoload
        $mock = $this->createMock($fqcn);
        $this->assertInstanceOf($fqcn, $mock);
    }

    public function testScopeConfigMockBehavior()
    {
        $mock = $this->createMock(\Magento\Framework\App\Config\ScopeConfigInterface::class);
        $mock->method('getValue')->willReturn('val_pipeline');
        $this->assertSame('val_pipeline', $mock->getValue('any/path'));
    }
}
