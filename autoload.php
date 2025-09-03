<?php
function autoload(string $classname) {
    $fileName = __DIR__ . DIRECTORY_SEPARATOR . str_replace('\\', DIRECTORY_SEPARATOR, $classname).'.php';
    if (is_file($fileName)) {
        require_once($fileName);
        return;
    }
    throw new Exception('Autoload error: File ' . $fileName . ' not found');
}

spl_autoload_register('autoload');