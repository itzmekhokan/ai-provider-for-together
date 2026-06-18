<?php

/**
 * PSR-4 autoloader for the AI Provider for Together AI package.
 *
 * @since 1.0.0
 *
 * @package WordPress\TogetherAiProvider
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit; // Prevent direct file access.
}

spl_autoload_register(static function (string $class): void {
    $prefix = 'WordPress\\TogetherAiProvider\\';
    $baseDir = __DIR__ . '/';

    $len = strlen($prefix);

    if (strncmp($class, $prefix, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});
