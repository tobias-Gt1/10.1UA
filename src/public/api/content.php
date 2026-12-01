<?php
/**
 * GET /api/content.php – alle inhoud voor de webapplicatie als JSON.
 * De app haalt dit periodiek op, zodat wijzigingen uit het CMS zonder
 * herladen zichtbaar worden.
 */
declare(strict_types=1);

require dirname(__DIR__, 2) . '/app/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    http_response_code(405);
    header('Allow: GET');
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

try {
    echo json_encode(Content::forApp(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
} catch (Throwable $e) {
    log_error($e);
    http_response_code(503);
    echo json_encode(['error' => 'Inhoud tijdelijk niet beschikbaar']);
}
