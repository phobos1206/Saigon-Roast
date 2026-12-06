<?php
// Loaded by index.php (and by the tests): config, autoloading, helpers.

if (!defined('SR_ROOT')) {
    define('SR_ROOT', dirname(__DIR__, 2));
}

require_once SR_ROOT . '/app/core/Config.php';
Config::load(SR_ROOT . '/config/config.php');

spl_autoload_register(function ($class) {
    foreach (['core', 'models', 'services', 'controllers'] as $folder) {
        $file = SR_ROOT . '/app/' . $folder . '/' . $class . '.php';
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

require_once SR_ROOT . '/app/core/helpers.php';
