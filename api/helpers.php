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
