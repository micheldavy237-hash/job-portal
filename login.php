<?php
require_once __DIR__ . '/includes/header.php';
csrf_check();

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? AND status = "active"');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = ['id'=>$user['id'],'name'=>$user['name'],'email'=>$user['email'],'role'=>$user['role']];
        $target = $user['role'] === 'candidate' ? 'candidate/candidate_dashboard.php' : ($user['role'] === 'recruiter' ? 'recruiter/recruiter_dashboard.php' : 'admin/admin_dashboard.php');
        redirect('/job-portal/' . $target);
    } else {
        $error = 'Email ou mot de passe incorrect.';
    }
}
?>
<section class="auth-card">
    <h1>Connexion</h1>
    <?php if ($error): ?><div class="alert alert-error" data-auto-hide><?php echo e($error); ?></div><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
        <div class="form-group"><label>Email</label><input class="form-control" type="email" name="email" required></div>
        <div class="form-group"><label>Mot de passe</label><input class="form-control" type="password" name="password" required></div>
        <button class="btn btn-primary" type="submit">Se connecter</button>
    </form>
    <p>Pas encore de compte ? <a href="register.php">Créer un compte</a></p>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
