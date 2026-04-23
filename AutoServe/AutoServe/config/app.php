<?php
/**
 * App-level configuration helpers.
 *
 * Environment variables supported:
 * - AUTO_SERVE_BASE_URL (e.g. /AutoServe or /projects/AutoServe)
 * - DB_HOST, DB_NAME, DB_USER, DB_PASS
 */

$envBase = getenv('AUTO_SERVE_BASE_URL');
$baseUrl = is_string($envBase) && $envBase !== '' ? $envBase : '/AutoServe';
$baseUrl = '/' . trim($baseUrl, '/');

define('AUTO_SERVE_BASE_URL', $baseUrl);

function app_url(string $path = ''): string
{
    $path = ltrim($path, '/');
    return AUTO_SERVE_BASE_URL . ($path !== '' ? '/' . $path : '');
}

function app_redirect(string $path): void
{
    header('Location: ' . app_url($path));
    exit;
}