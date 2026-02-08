<?php
/**
 * Laravel Public Index
 * This file forwards all requests to the public/index.php
 * Allows MAMP to serve the Laravel app from /nativelaravel
 */

// Set the public path
$_ENV['APP_PUBLIC_PATH'] = __DIR__ . '/public';

// Change to public directory
chdir(__DIR__ . '/public');

require __DIR__.'/public/index.php';
