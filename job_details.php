<?php
require_once __DIR__ . '/includes/header.php';
csrf_check();
$id=(int)($_GET['id'] ?? 0);
$stmt=$pdo->prepare("SELECT j.*, c.name category_name, co.* FROM jobs j JOIN categories c ON c.id=j.category_id JOIN companies co ON co.id=j.company_id WHERE j.id=? AND j.status='approved'");
$stmt->execute([$id]);$job=$stmt->fetch();
if(!$job){ http_response_code(404); exit('Offre introuvable.'); }
$message=null;

if($_SERVER['REQUEST_METHOD']==='POST' && is_logged_in() && $_SESSION['user']['role']==='candidate') {
    $userId=(int)$_SESSION['user']['id'];
    $candidate=$pdo->prepare('SELECT id FROM candidates WHERE user_id=?');$candidate->execute([$userId]);$candidate=$candidate->fetch();
    if(isset($_POST['favorite'])){
        $pdo->prepare('INSERT IGNORE INTO favorites(candidate_id,job_id) VALUES (?,?)')->execute([$candidate['id'],$id]);
        $message='Offre ajoutée aux favoris.';
    } elseif(isset($_POST['apply'])){
        try{$pdo->prepare('INSERT INTO applications(candidate_id,job_id,cover_letter) VALUES (?,?,?)')->execute([$candidate['id'],$id,trim($_POST['cover_letter']??'')]);$message='Votre candidature a été envoyée.';}catch(PDOException $e){$message='Vous avez déjà postulé à cette offre.';}
    }
}
?>
<section class="container detail-layout">
    <article class="panel"><span class="badge"><?php echo e($job['contract_type']); ?></span><h1><?php echo e($job['title']); ?></h1><p class="meta">📍 <?php echo e($job['location']); ?> · <?php echo e($job['category_name']); ?></p><h3>Entreprise</h3><p><?php echo e($job['name']); ?></p><p><?php echo nl2br(e($job['description'])); ?></p><h3>Profil recherché</h3><p><?php echo nl2br(e($job['requirements'])); ?></p></article>
    <aside class="panel">
        <?php if($message): ?><div class="alert alert-success" data-auto-hide><?php echo e($message); ?></div><?php endif; ?>
        <?php if(is_logged_in() && $_SESSION['user']['role']==='candidate'): ?>
        <form method="post"><input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>"><button class="btn btn-outline" name="favorite" style="width:100%;margin-bottom:10px">☆ Ajouter aux favoris</button></form>
        <form method="post"><input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>"><div class="form-group"><label>Lettre de motivation</label><textarea class="form-control" name="cover_letter" rows="5"></textarea></div><button class="btn btn-primary" name="apply" style="width:100%">Postuler maintenant</button></form>
        <?php else: ?><a class="btn btn-primary" href="login.php" style="width:100%">Se connecter pour postuler</a><?php endif; ?>
    </aside>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
