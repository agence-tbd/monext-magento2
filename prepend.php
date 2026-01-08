<?php
// Define a dummy ComponentRegistrar to bypass the registration.php error
if (!class_exists('Magento\Framework\Component\ComponentRegistrar', false)) {
    eval('namespace Magento\Framework\Component; class ComponentRegistrar { const MODULE = "MODULE"; public static function register($type, $name, $path) { /* no-op */ } }');
}