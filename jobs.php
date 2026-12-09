<?php
require_once __DIR__ . '/includes/header.php';

$keyword = trim($_GET['keyword'] ?? '');
$location = trim($_GET['location'] ?? '');
$category = (int)($_GET['category'] ?? 0);
$type = trim($_GET['type'] ?? '');
$sql = "SELECT j.*, c.name category_name, co.name company_name FROM jobs j
        JOIN categories c ON c.id=j.category_id JOIN companies co ON co.id=j.company_id
        WHERE j.status='approved'";
$params = [];
if ($keyword !== '') { $sql .= ' AND (j.title LIKE ? OR j.description LIKE ? OR co.name LIKE ?)'; $params[]="%$keyword%";$params[]="%$keyword%";$params[]="%$keyword%"; }
if ($location !== '') { $sql .= ' AND j.location LIKE ?'; $params[]="%$location%"; }
if ($category) { $sql .= ' AND j.category_id=?'; $params[]=$category; }
if ($type !== '') { $sql .= ' AND j.contract_type=?'; $params[]=$type; }
$sql .= ' ORDER BY j.created_at DESC';
$stmt=$pdo->prepare($sql);$stmt->execute($params);$jobs=$stmt->fetchAll();
$categories=$pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();
?>
<section class="container">
    <h1 class="section-title">Toutes les offres</h1>
    <form class="filters" method="get">
        <input name="keyword" value="<?php echo e($keyword); ?>" placeholder="Mot-clé">
        <input name="location" value="<?php echo e($location); ?>" placeholder="Ville">
        <select name="category"><option value="0">Toutes catégories</option><?php foreach($categories as $c): ?><option value="<?php echo $c['id']; ?>" <?php echo $category==$c['id']?'selected':''; ?>><?php echo e($c['name']); ?></option><?php endforeach; ?></select>
        <select name="type"><option value="">Tous contrats</option><?php foreach(['CDI','CDD','Stage','Freelance','Alternance'] as $t): ?><option <?php echo $type==$t?'selected':''; ?>><?php echo $t; ?></option><?php endforeach; ?></select>
        <button class="btn btn-primary">Filtrer</button>
    </form>
    <div class="job-grid">
    <?php foreach($jobs as $job): ?>
        <article class="job-card"><span class="badge"><?php echo e($job['contract_type']); ?></span><h3><?php echo e($job['title']); ?></h3><p><strong><?php echo e($job['company_name']); ?></strong></p><p class="meta">📍 <?php echo e($job['location']); ?> · <?php echo e($job['category_name']); ?></p><a class="btn btn-outline" href="job_details.php?id=<?php echo (int)$job['id']; ?>">Voir l’offre</a></article>
    <?php endforeach; if(!$jobs): ?><p>Aucune offre ne correspond à votre recherche.</p><?php endif; ?>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
