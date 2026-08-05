<?php
function e(?string $value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function csrf_token(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function verify_csrf(): void { if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '')) { http_response_code(419); exit('Invalid CSRF token'); } }
function require_login(): void { if (empty($_SESSION['user'])) { header('Location: /login'); exit; } }
function has_role(array|string $roles): bool { $roles=(array)$roles; return in_array($_SESSION['user']['role'] ?? '', $roles, true); }
function require_role(array|string $roles): void { require_login(); if (!has_role($roles)) { http_response_code(403); exit('Forbidden'); } }
function tenant_filter_sql(string $alias=''): string { return has_role(['super_admin','support_engineer']) ? '1=1' : (($alias ? "$alias." : '') . 'customer_id = :tenant_customer_id'); }
function tenant_params(): array { return has_role(['super_admin','support_engineer']) ? [] : ['tenant_customer_id'=>$_SESSION['user']['customer_id']]; }
