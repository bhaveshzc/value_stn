<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

json_success(fetch_site_settings(), 200, [
    'demo_mode' => is_demo_mode(['site_settings']),
    'source' => data_source_label(['site_settings']),
]);
