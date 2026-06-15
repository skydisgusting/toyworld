<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';

session_start();

const ROLE_ADMIN   = 'Администратор';
const ROLE_MANAGER = 'Менеджер';
const ROLE_CLIENT  = 'Авторизированный клиент';

function current_user(): ?array { return $_SESSION['user'] ?? null; }
function role(): string         { return current_user()['role'] ?? 'Гость'; }
function is_admin(): bool        { return role() === ROLE_ADMIN; }
function is_manager(): bool      { return role() === ROLE_MANAGER; }
function can_manage(): bool      { return is_admin() || is_manager(); }

function require_admin(): void {
    if (!is_admin()) { http_response_code(403); exit('Доступ только для администратора.'); }
}
function require_manage(): void {
    if (!can_manage()) { http_response_code(403); exit('Недостаточно прав.'); }
}

function e(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function photo_src(?string $photo): string {
    if ($photo && is_file(__DIR__ . '/images/' . $photo)) return 'images/' . rawurlencode($photo);
    return 'images/picture.png';
}

function layout_header(string $title): void {
    $u = current_user();
    ?><!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="images/icon.png">
<title><?= e($title) ?> — МирИгрушек</title>
<style>
  body { margin:0; padding:0; font-family:Arial, sans-serif; background:#F5DEB3; color:#2c2723; }
  a { color:#2c2723; }

  header { background:#DEB887; padding:10px 20px; display:flex; align-items:center; gap:12px; border-bottom:2px solid #c9a06a; }
  header img.logo { height:38px; }
  header h1 { margin:0; font-size:17px; flex:1; }
  .who { font-size:12px; background:#fff; padding:5px 12px; border:1px solid #c9a06a; }

  nav { background:#fff; padding:10px 20px; border-bottom:1px solid #efe7d8; }
  nav a { display:inline-block; margin-right:6px; padding:6px 14px; background:#F5DEB3; border:1px solid #DEB887; text-decoration:none; color:#2c2723; font-size:13px; }
  nav a:hover { background:#DEB887; }
  nav a.accent { background:#DEB887; font-weight:bold; }

  main { padding:20px; max-width:1100px; margin:0 auto; }

  .grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(220px,1fr)); gap:12px; }
  .card { background:#fff; border:1px solid #efe7d8; }
  .card.sale { background:#FFDEAD; border-color:#DEB887; }
  .card.oos  { background:#D6ECFF; border-color:#9cc6ec; }
  .card img.photo { width:100%; height:160px; object-fit:contain; background:#f9f6f1; display:block; }
  .card-info { padding:10px; }
  .card h3 { font-size:13px; font-weight:bold; margin:0 0 6px; line-height:1.4; }
  .badge { display:inline-block; background:#DEB887; color:#3a2c16; font-size:11px; padding:2px 8px; margin-bottom:6px; }
  .card .meta { font-size:11px; color:#8a7f72; line-height:1.5; margin-bottom:6px; }
  .price { font-size:18px; font-weight:bold; margin:6px 0; }
  .price .old { color:#e0322f; text-decoration:line-through; font-size:13px; font-weight:normal; margin-right:4px; }
  .price .new { color:#2c2723; }

  table { width:100%; border-collapse:collapse; background:#fff; }
  th { background:#F5DEB3; padding:9px 10px; text-align:left; border:1px solid #efe7d8; font-size:12px; text-transform:uppercase; }
  td { padding:9px 10px; border:1px solid #efe7d8; font-size:13px; }
  tr:nth-child(even) td { background:#fdfaf5; }

  .btn { display:inline-block; padding:6px 14px; background:#fff; border:1px solid #DEB887; color:#2c2723; text-decoration:none; cursor:pointer; font-size:13px; font-family:Arial,sans-serif; }
  .btn:hover { background:#F5DEB3; }
  .btn.accent { background:#DEB887; border-color:#c9a06a; font-weight:bold; }
  .btn.accent:hover { background:#c9a06a; }

  form.bar { background:#fff; border:1px solid #efe7d8; padding:12px 16px; margin-bottom:16px; display:flex; gap:10px; flex-wrap:wrap; align-items:flex-end; }
  label { font-size:13px; font-weight:bold; display:flex; flex-direction:column; gap:4px; color:#2c2723; }
  input, select, textarea { padding:7px 10px; border:1px solid #DEB887; font-size:13px; font-family:Arial,sans-serif; color:#2c2723; background:#fff; }
  input:focus, select:focus, textarea:focus { outline:2px solid #DEB887; outline-offset:0; }

  .msg { background:#FFDEAD; border:1px solid #DEB887; padding:10px 14px; margin-bottom:12px; font-size:13px; }
  h2 { font-size:16px; font-weight:bold; margin:0 0 14px; }
</style>
</head>
<body>
<header>
  <img class="logo" src="images/icon.png" alt="логотип">
  <h1><?= e($title) ?></h1>
  <div class="who">
    <?php if ($u): ?>
      <?= e($u['full_name']) ?> &mdash; <b><?= e($u['role']) ?></b>
    <?php else: ?>
      Гость
    <?php endif; ?>
  </div>
</header>
<nav>
  <a href="index.php?page=catalog">Товары</a>
  <?php if (can_manage()): ?><a href="index.php?page=orders">Заказы</a><?php endif; ?>
  <?php if (is_admin()): ?><a class="accent" href="index.php?page=product_edit">+ Товар</a><?php endif; ?>
  <span style="float:right;">
    <?php if ($u): ?>
      <a href="index.php?page=logout">Выйти</a>
    <?php else: ?>
      <a class="accent" href="index.php?page=login">Войти</a>
      &nbsp;<a href="index.php?page=register">Регистрация</a>
    <?php endif; ?>
  </span>
</nav>
<main>
<?php
}

function layout_footer(): void {
    echo "</main></body></html>";
}
