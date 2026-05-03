<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

json_success(fetch_active_hero_slides(), 200, [
    'demo_mode' => is_demo_mode(['hero_slides']),
    'source' => data_source_label(['hero_slides']),
]);
