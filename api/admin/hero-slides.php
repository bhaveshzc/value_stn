<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

switch ($method) {
    case 'GET':
        json_success(fetch_all_hero_slides(), 200, [
            'demo_mode' => is_demo_mode(['hero_slides']),
        ]);
        break;

    case 'POST':
        require_admin_auth();
        json_success(create_hero_slide(request_data()), 201, [
            'demo_mode' => false,
        ]);
        break;

    case 'PUT':
        require_admin_auth();
        $id = request_int('id');
        if ($id === null || $id < 1) {
            json_error('A valid slide ID is required for updates.', 422);
        }

        json_success(update_hero_slide($id, request_data()), 200, [
            'demo_mode' => false,
        ]);
        break;

    case 'DELETE':
        require_admin_auth();
        $id = request_int('id');
        if ($id === null || $id < 1) {
            json_error('A valid slide ID is required for deletion.', 422);
        }

        delete_hero_slide($id);
        json_success([
            'deleted' => true,
            'id' => $id,
        ], 200, [
            'demo_mode' => false,
        ]);
        break;

    default:
        json_error('Method not allowed.', 405);
}
