<?php
// Define ComponentRegistrar early to avoid issues with autoload
if (!class_exists('Magento\Framework\Component\ComponentRegistrar', false)) {
    eval('namespace Magento\Framework\Component; class ComponentRegistrar { const MODULE = "MODULE"; public static function register($type, $name, $path) { /* no-op */ } }');
}

// Load vendor/autoload if available
$vendor = __DIR__ . '/../vendor/autoload.php';
if (file_exists($vendor)) {
    require $vendor;
}

// Fallback autoloader for Magento classes: creates dummy classes/interfaces on the fly
spl_autoload_register(function ($class) {
    if (class_exists($class, false) || interface_exists($class, false) || trait_exists($class, false)) {
        return true;
    }
    $prefix = 'Magento\\';
    if (strpos($class, $prefix) !== 0) {
        return false;
    }
    $parts = explode('\\', $class);
    $short = array_pop($parts);
    $ns = implode('\\', $parts);
    if (substr($short, -9) === 'Interface') {
        $code = sprintf('namespace %s; interface %s { }', $ns, $short);
    } else {
        $methods = '';
        if ($class === 'Magento\\Framework\\Model\\AbstractModel') {
            $methods = 'public function getData($key = null) { if ($key === null) return $this->data; return $this->data[$key] ?? null; } public function setData($key, $value = null) { if (is_array($key)) { $this->data = $key; } else { $this->data[$key] = $value; } return $this; } protected $data = [];';
        } elseif ($class === 'Magento\\Framework\\App\\Helper\\Context') {
            $methods = 'public function getScopeConfig() { return null; } public function __call($method, $args) { return null; }';
        }
        $code = sprintf('namespace %s; class %s { %s }', $ns, $short, $methods);
    }
    eval($code);
    return true;
}, true, true);
