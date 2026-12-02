<?php
require_once __DIR__.'/includes/functions.php'; $page_title='Catálogo';
$q=trim($_GET['q']??''); $cat=trim($_GET['category']??'');
$sql="SELECT p.*,u.name producer_name FROM products p JOIN users u ON u.id=p.producer_id WHERE p.status='active'"; $params=[];
if($q!==''){ $sql.=" AND (p.name LIKE ? OR p.description LIKE ? OR u.name LIKE ?)"; $params=["%$q%","%$q%","%$q%"]; }
if($cat!==''){ $sql.=" AND p.category=?"; $params[]=$cat; }
$sql.=" ORDER BY p.created_at DESC"; $st=db()->prepare($sql); $st->execute($params); $products=$st->fetchAll();
$cats=db()->query("SELECT DISTINCT category FROM products WHERE status='active' ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
include __DIR__.'/includes/header.php'; ?>
<div class="page-heading"><span class="eyebrow">HECHO CERCA DE TI</span><h1>Explora el catálogo</h1><p>Encuentra productos con origen local y propósito sostenible.</p></div>
<form class="search-bar" method="get"><input name="q" placeholder="¿Qué estás buscando?" value="<?= e($q) ?>"><select name="category"><option value="">Todas las categorías</option><?php foreach($cats as $c): ?><option <?= $cat===$c?'selected':'' ?> value="<?= e($c) ?>"><?= e($c) ?></option><?php endforeach; ?></select><button class="btn btn-primary">Buscar</button></form>
<div class="catalog-meta"><?= count($products) ?> productos encontrados</div><div class="product-grid">
<?php foreach($products as $p): ?><article class="product-card"><a class="product-image" href="product.php?id=<?= (int)$p['id'] ?>"><img src="<?= e($p['image_url'] ?: 'https://images.unsplash.com/photo-1542838132-92c53300491e?w=700') ?>" alt="<?= e($p['name']) ?>"><span class="product-tag">LOCAL</span></a><div class="product-info"><small><?= e($p['category']) ?></small><h3><a href="product.php?id=<?= (int)$p['id'] ?>"><?= e($p['name']) ?></a></h3><p>Por <?= e($p['producer_name']) ?></p><b><?= money($p['price']) ?></b></div></article><?php endforeach; ?>
</div><?php if(!$products): ?><div class="empty-state">No encontramos productos con esos filtros. Prueba otra búsqueda.</div><?php endif; ?>
<?php include __DIR__.'/includes/footer.php'; ?>
