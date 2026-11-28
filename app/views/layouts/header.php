<?php
$loggedIn=!empty($_SESSION['user']);
$currentRoute=isset($_GET['route']) && is_string($_GET['route']) ? $_GET['route'] : '';
$routeIsActive=static function(string $section) use ($currentRoute): bool {
    return $section === 'dashboard'
        ? $currentRoute === 'dashboard'
        : str_starts_with($currentRoute,$section);
};
$styleVersion=filemtime(__DIR__ . '/../../../public/css/style.css');
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= e($title ?? APP_NAME) ?> | <?= e(APP_NAME) ?></title><link rel="stylesheet" href="public/css/style.css?v=<?= e((string)$styleVersion) ?>"></head><body>
<?php if($loggedIn): ?>
<aside class="sidebar">
    <a class="brand" href="index.php?route=dashboard"><span class="brand-mark">FC</span><span>Club Manager<small>TEAM OPERATIONS</small></span></a>
    <nav aria-label="Main navigation">
        <a class="<?= $routeIsActive('dashboard') ? 'active' : '' ?>" href="index.php?route=dashboard">Dashboard</a>
        <a class="<?= $routeIsActive('players') ? 'active' : '' ?>" href="index.php?route=players">Players</a>
        <a class="<?= $routeIsActive('matches') ? 'active' : '' ?>" href="index.php?route=matches">Matches</a>
        <a class="<?= $routeIsActive('trainings') ? 'active' : '' ?>" href="index.php?route=trainings">Training</a>
        <?php if(is_manager()): ?><a class="<?= $routeIsActive('users') ? 'active' : '' ?>" href="index.php?route=users">Staff accounts</a><?php endif; ?>
        <a class="<?= $routeIsActive('account/password') ? 'active' : '' ?>" href="index.php?route=account/password">Change password</a>
    </nav>
    <div class="side-bottom">
        <div class="account-name"><strong><?= e($_SESSION['user']['username']) ?></strong><span><?= e(ucfirst((string)$_SESSION['user']['role'])) ?></span></div>
        <form method="post" action="index.php?route=logout"><?= csrf_field() ?><button class="link-button">Sign out</button></form>
    </div>
</aside>
<main class="main">
    <header class="topbar">
        <div><span class="eyebrow">FOOTBALL CLUB / OPERATIONS</span><h1><?= e($title ?? '') ?></h1></div>
        <span class="user-pill"><span class="role-indicator"></span><?= e(ucfirst((string)$_SESSION['user']['role'])) ?></span>
    </header>
<?php if($m=flash('success')): ?><div class="alert success"><?= e($m) ?></div><?php endif; ?><?php if($m=flash('error')): ?><div class="alert danger"><?= e($m) ?></div><?php endif; ?>
<?php else: ?><main class="auth-page">
<?php endif; ?>
