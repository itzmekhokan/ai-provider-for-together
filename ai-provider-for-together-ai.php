<?php

/**
 * Plugin Name: AI Provider for Together AI
 * Plugin URI: https://github.com/itzmekhokan/ai-provider-for-together
 * Description: AI Provider for Together AI for the WordPress AI Client.
 * Requires at least: 6.9
 * Requires PHP: 7.4
 * Version: 1.0.0
 * Author: Khokan Sardar
 * Author URI: https://profiles.wordpress.org/khokansardar/
 * License: GPL-2.0-or-later
 * License URI: https://spdx.org/licenses/GPL-2.0-or-later.html
 * Text Domain: ai-provider-for-together-ai
 *
 * @package WordPress\TogetherAiProvider
 */

declare(strict_types=1);

namespace WordPress\TogetherAiProvider;

use WordPress\AiClient\AiClient;
use WordPress\TogetherAiProvider\Provider\TogetherProvider;

if (!defined('ABSPATH')) {
    return;
}

require_once __DIR__ . '/src/autoload.php';

/**
 * Registers the AI Provider for Together AI with the AI Client.
 *
 * @since 1.0.0
 *
 * @return void
 */
function register_provider(): void
{
    if (!class_exists(AiClient::class)) {
        return;
    }

    $registry = AiClient::defaultRegistry();

    if ($registry->hasProvider(TogetherProvider::class)) {
        return;
    }

    $registry->registerProvider(TogetherProvider::class);
}

add_action('init', __NAMESPACE__ . '\\register_provider', 5);
