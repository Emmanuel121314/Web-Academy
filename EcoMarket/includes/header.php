<?php require_once __DIR__.'/functions.php'; $u=user(); ?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= e($page_title ?? 'EcoMarket') ?> | EcoMarket</title><link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css"></head><body>
<header class="site-header"><a class="brand" href="<?= BASE_URL ?>/index.php"><span class="brand-mark">🌿</span><span>Eco<span>Market</span><small>CONSUME LOCAL, VIVE SOSTENIBLE</small></span></a>
<button class="menu-toggle" id="menuToggle" aria-label="Abrir menú">☰</button><nav id="mainNav"><a href="<?= BASE_URL ?>/catalog.php">Productos</a><a href="<?= BASE_URL ?>/index.php#productores">Productores</a><a href="<?= BASE_URL ?>/index.php#nosotros">Nosotros</a>
<?php if($u): ?><a href="<?= BASE_URL ?>/orders.php">Mis pedidos</a><?php if($u['role']==='producer'): ?><a href="<?= BASE_URL ?>/producer/index.php">Mi panel</a><?php elseif($u['role']==='admin'): ?><a href="<?= BASE_URL ?>/admin/index.php">Administración</a><?php endif; ?><span class="nav-user">Hola, <?= e($u['name']) ?></span><a class="nav-login" href="<?= BASE_URL ?>/logout.php">Salir</a>
<?php else: ?><a href="<?= BASE_URL ?>/login.php">Iniciar sesión</a><a class="nav-login" href="<?= BASE_URL ?>/register.php">Crear cuenta</a><?php endif; ?>
<a class="cart-link" href="<?= BASE_URL ?>/cart.php">🛒 <span><?= current_cart_count() ?></span></a></nav></header>
<main class="container">
<?php if(!empty($_SESSION['flash'])): $f=$_SESSION['flash']; unset($_SESSION['flash']); ?><div class="alert <?= e($f['type']) ?>"><?= e($f['message']) ?></div><?php endif; ?>
