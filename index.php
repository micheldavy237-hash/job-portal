<?php
require_once __DIR__ . '/includes/header.php';

$stmt = $pdo->query("SELECT j.*, c.name AS category_name, co.name AS company_name
                     FROM jobs j JOIN categories c ON c.id=j.category_id
                     JOIN companies co ON co.id=j.company_id
                     WHERE j.status='approved' ORDER BY j.created_at DESC LIMIT 6");
$jobs = $stmt->fetchAll();
?>
<section class="hero">
    <h1>Trouvez l’emploi qui vous correspond</h1>
    <p>Explorez des opportunités professionnelles près de chez vous.</p>
    <form class="search-box" action="jobs.php" method="get">
        <input type="text" name="keyword" placeholder="Poste, entreprise ou mot-clé">
        <input type="text" name="location" placeholder="Ville ou région">
        <button class="btn btn-primary" type="submit">Rechercher</button>
    </form>
</section>
<section class="container">
    <h2 class="section-title">Offres récentes</h2>
    <div class="job-grid">
    <?php foreach ($jobs as $job): ?>
        <article class="job-card">
            <span class="badge"><?php echo e($job['contract_type']); ?></span>
            <h3><?php echo e($job['title']); ?></h3>
            <p><strong><?php echo e($job['company_name']); ?></strong></p>
            <p class="meta">📍 <?php echo e($job['location']); ?> · <?php echo e($job['category_name']); ?></p>
            <?php if ($job['salary_min']): ?><p class="meta">💰 <?php echo number_format($job['salary_min']); ?> – <?php echo number_format($job['salary_max']); ?> FCFA</p><?php endif; ?>
            <a class="btn btn-outline" href="job_details.php?id=<?php echo (int)$job['id']; ?>">Voir l’offre</a>
        </article>
    <?php endforeach; ?>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
