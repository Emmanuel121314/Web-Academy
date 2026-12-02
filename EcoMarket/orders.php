<?php
require_once __DIR__.'/includes/functions.php';require_login();$page_title='Mis pedidos';
$s=db()->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC");$s->execute([user()['id']]);$orders=$s->fetchAll();
include __DIR__.'/includes/header.php'; ?>
<div class="page-heading"><span class="eyebrow">TUS COMPRAS</span><h1>Mis pedidos</h1><p>Consulta el estado de tus compras.</p></div>
<?php if($orders): foreach($orders as $o): ?><div class="order-card"><div class="order-head"><div><small>PEDIDO #<?= (int)$o['id'] ?></small><b><?= date('d/m/Y H:i',strtotime($o['created_at'])) ?></b></div><span class="status"><?= e(strtoupper($o['status'])) ?></span></div><p>Total: <b><?= money($o['total']) ?></b></p><p>Entrega: <?= e($o['delivery_address']) ?></p><?php $it=db()->prepare("SELECT oi.*,p.name FROM order_items oi JOIN products p ON p.id=oi.product_id WHERE oi.order_id=?");$it->execute([$o['id']]);foreach($it as $i): ?><div class="order-line"><?= e($i['name']) ?> × <?= (int)$i['quantity'] ?> <span><?= money($i['subtotal']) ?></span></div><?php endforeach; ?></div><?php endforeach; else: ?><div class="empty-state">Todavía no tienes pedidos. <a href="catalog.php">Explora el catálogo</a>.</div><?php endif; ?>
<?php include __DIR__.'/includes/footer.php'; ?>
