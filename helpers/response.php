<?php
function redirect(string $path): never { header("Location: $path"); exit; }
function json_response(array $data, int $status=200): never { http_response_code($status); header('Content-Type: application/json'); echo json_encode($data); exit; }
function render(string $view, array $data=[]): void { extract($data); require BASE_PATH . '/views/layouts/header.php'; require BASE_PATH . "/views/$view.php"; require BASE_PATH . '/views/layouts/footer.php'; }
