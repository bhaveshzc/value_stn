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
<<<<<<< HEAD
    static $cached = null;

    if ($cached !== null) {
        return $cached;
    }

=======
>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8
    $raw = file_get_contents('php://input');
    if (is_string($raw) && trim($raw) !== '') {
        $decoded = json_decode($raw, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
<<<<<<< HEAD
            $cached = $decoded;
            return $cached;
        }
    }

    $cached = is_array($_POST) ? $_POST : [];
    return $cached;
}

function request_int(string $key): ?int
{
    foreach ([$_GET, $_POST] as $source) {
        if (!isset($source[$key])) {
            continue;
        }

        $value = filter_var($source[$key], FILTER_VALIDATE_INT);
        return $value === false ? null : (int) $value;
    }

    return null;
}

function request_array_field(array $data, string $key): array
{
    if (!array_key_exists($key, $data)) {
        return [];
    }

    $value = $data[$key];
    if (is_array($value)) {
        return $value;
    }

    if (is_string($value) && trim($value) !== '') {
        $decoded = json_decode($value, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
=======
>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8
            return $decoded;
        }
    }

<<<<<<< HEAD
    return [];
=======
    return is_array($_POST) ? $_POST : [];
}

function request_int(string $key): ?int
{
    if (!isset($_GET[$key])) {
        return null;
    }

    $value = filter_var($_GET[$key], FILTER_VALIDATE_INT);
    return $value === false ? null : (int) $value;
>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8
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

<<<<<<< HEAD
function is_local_request(): bool
{
    $remoteAddress = $_SERVER['REMOTE_ADDR'] ?? '';
    $host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? ''));
    $host = preg_replace('/:\d+$/', '', $host) ?: $host;

    return in_array($remoteAddress, ['127.0.0.1', '::1'], true)
        || in_array($host, ['localhost', '127.0.0.1', '::1'], true);
}

function request_admin_token(): string
{
    $headerToken = trim((string) ($_SERVER['HTTP_X_ADMIN_TOKEN'] ?? ''));
    if ($headerToken !== '') {
        return $headerToken;
    }

    $authorization = trim((string) ($_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? ''));
    if (preg_match('/^Bearer\s+(.+)$/i', $authorization, $matches)) {
        return trim($matches[1]);
    }

    return '';
}

function require_admin_auth(): void
{
    $expectedToken = trim((string) (app_config()['admin_api_token'] ?? ''));

    if ($expectedToken === '') {
        if (is_local_request()) {
            return;
        }

        json_error('Admin API token is not configured.', 503);
    }

    if (!hash_equals($expectedToken, request_admin_token())) {
        json_error('Unauthorized.', 401);
    }
}

function uploaded_image_extension(string $path): ?string
{
    if (!is_file($path)) {
        return null;
    }

    $mimeType = '';
    if (class_exists('finfo')) {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = (string) $finfo->file($path);
    } elseif (function_exists('mime_content_type')) {
        $mimeType = (string) mime_content_type($path);
    }

    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    return $allowedTypes[$mimeType] ?? null;
}

function product_upload_directory(): string
{
    return dirname(__DIR__) . '/assets/uploads/products/';
}

function product_upload_public_path(string $filename): string
{
    return '/assets/uploads/products/' . ltrim($filename, '/');
}

=======
>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8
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
<<<<<<< HEAD
            // Get the script path: e.g., /store/api/products/get_all.php
            $scriptPath = $_SERVER['SCRIPT_NAME'] ?? '';
            
            // Find the base path by removing /api/* parts
            // e.g., /store/api/products/get_all.php -> /store/
=======
            // Get the script path: e.g., /value_S/api/products/get_all.php
            $scriptPath = $_SERVER['SCRIPT_NAME'] ?? '';
            
            // Find the base path by removing /api/* parts
            // e.g., /value_S/api/products/get_all.php -> /value_S/
>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8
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
