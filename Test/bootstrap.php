<?php
// Define ComponentRegistrar early to avoid issues with autoload
if (!class_exists('Magento\Framework\Component\ComponentRegistrar', false)) {
    eval('namespace Magento\Framework\Component; class ComponentRegistrar { const MODULE = "MODULE"; public static function register($type, $name, $path) { /* no-op */ } }');
}

// Charger vendor/autoload si disponible (préféré)
// Avant de require, définir un stub no-op pour ComponentRegistrar afin d'éviter la fatal error si
// composer autoload inclut registration.php qui appelle Magento\Framework\Component\ComponentRegistrar::register(...)
$vendor = __DIR__ . '/../vendor/autoload.php';
if (file_exists($vendor)) {
    require $vendor;
    // Continue to register fallback autoloader even with vendor/autoload
}

// PSR-4 / simple file autoloader pour le module (cherche sous src/, lib/, app/)
spl_autoload_register(function ($class) {
    // Mappe namespace en chemin relatif (essaye quelques racines usuelles)
    $relative = str_replace('\\', '/', $class) . '.php';
    $roots = [
        __DIR__ . '/../src/',
        __DIR__ . '/../lib/',
        __DIR__ . '/../../', // racine possible du module
        __DIR__ . '/_stubs/', // stubs fournis
    ];
    foreach ($roots as $root) {
        $path = rtrim($root, '/') . '/' . $relative;
        if (file_exists($path)) {
            require $path;
            return true;
        }
    }
    return false;
}, true, true);

// Fallback autoloader pour Magento\* : crée des classes/interfaces minimales à la volée.
// Cela permet d'exécuter les tests et de mocker les types sans le core Magento.
spl_autoload_register(function ($class) {
    if (class_exists($class, false) || interface_exists($class, false) || trait_exists($class, false)) {
        return true;
    }
    $prefix = 'Magento\\';
    if (strpos($class, $prefix) !== 0) {
        return false;
    }
    // Découpe namespace et nom
    $parts = explode('\\', $class);
    $short = array_pop($parts);
    $ns = implode('\\', $parts);
    // Choisir interface/class selon le suffixe
    if (substr($short, -9) === 'Interface') {
        $code = sprintf('namespace %s; interface %s { }', $ns, $short);
    } else {
        // Créer une classe simple (non finale) pour permettre createMock et instantiation si nécessaire
        $methods = '';
        if ($class === 'Magento\\Framework\\Model\\AbstractModel') {
            $methods = 'public function getData($key = null) { if ($key === null) return $this->data; return $this->data[$key] ?? null; } public function setData($key, $value = null) { if (is_array($key)) { $this->data = $key; } else { $this->data[$key] = $value; } return $this; } protected $data = [];';
        }
        $code = sprintf('namespace %s; class %s { %s }', $ns, $short, $methods);
    }
    // Eval sécurisé (contenu contrôlé par le script)
    eval($code);
    return true;
}, true, true);

// Quelques helpers utiles pour les tests : fonctions globales ou constantes si besoin
// ...existing code...
