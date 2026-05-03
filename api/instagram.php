<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

json_success(fetch_instagram_videos(), 200, [
    'demo_mode' => is_demo_mode(['instagram_videos']),
    'source' => data_source_label(['instagram_videos']),
]);
