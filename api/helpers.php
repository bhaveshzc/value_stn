<?php
declare(strict_types=1);

function json_response(array $payload, int $status = 200): never
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

function json_success($data, int $status = 200, array $meta = []): never
{
    json_response(array_merge([
        'success' => true,
        'data' => $data,
    ], $meta), $status);
}

function json_error(string $message, int $status = 400, array $extra = []): never
{
    json_response(array_merge([
        'success' => false,
        'message' => $message,
    ], $extra), $status);
}

function request_data(): array
{
    $raw = file_get_contents('php://input');
    if (is_string($raw) && trim($raw) !== '') {
        $decoded = json_decode($raw, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return $decoded;
        }
    }

    return is_array($_POST) ? $_POST : [];
}

function request_int(string $key): ?int
{
    if (!isset($_GET[$key])) {
        return null;
    }

    $value = filter_var($_GET[$key], FILTER_VALIDATE_INT);
    return $value === false ? null : (int) $value;
}

function as_bool_int($value): int
{
    $normalized = filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
    return $normalized ? 1 : 0;
}

function trim_or_empty($value): string
{
    return trim((string) ($value ?? ''));
}

function api_log_context_value($value): string
{
    if ($value === null) {
        return 'null';
    }

    if (is_bool($value)) {
        return $value ? 'true' : 'false';
    }

    if (is_scalar($value)) {
        return (string) $value;
    }

    $encoded = json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    return $encoded === false ? '[unserializable]' : $encoded;
}

function api_log(string $event, array $context = []): void
{
    $parts = [];

    foreach ($context as $key => $value) {
        $parts[] = sprintf('%s=%s', $key, api_log_context_value($value));
    }

    error_log('[VALUE STATION API] ' . $event . ($parts ? ' | ' . implode(', ', $parts) : ''));
}

function normalize_asset_url(string $url): string
{
    $url = trim($url);
    
    // If empty, return as-is
    if ($url === '') {
        return $url;
    }
    
    // If it's already a full URL (http:// or https://), return as-is
    if (preg_match('~^https?://~', $url)) {
        return $url;
    }
    
    // If it starts with /, it's an absolute path - need to prepend site base
    if (strpos($url, '/') === 0) {
        // Calculate the site base path from the current script location
        // For API endpoints like /api/products/get_all.php, we need to go up one level
        static $basePath = null;
        
        if ($basePath === null) {
            // Get the script path: e.g., /value_S/api/products/get_all.php
            $scriptPath = $_SERVER['SCRIPT_NAME'] ?? '';
            
            // Find the base path by removing /api/* parts
            // e.g., /value_S/api/products/get_all.php -> /value_S/
            if (preg_match('~^(.+?)/api/~', $scriptPath, $matches)) {
                $basePath = $matches[1] . '/';
            } else {
                // Fallback: assume site is at root
                $basePath = '/';
            }
        }
        
        // If the url doesn't already start with basePath, prepend it
        if ($basePath !== '/' && strpos($url, $basePath) !== 0) {
            return $basePath . ltrim($url, '/');
        }
    }
    
    return $url;
}

function normalize_asset_urls(array $urls): array
{
    return array_map(static fn(string $url): string => normalize_asset_url($url), $urls);
}
