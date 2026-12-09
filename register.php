<?php
require_once __DIR__ . '/includes/header.php';
csrf_check();
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'candidate';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $error = 'Renseignez un email valide et un mot de passe d’au moins 8 caractères.';
    } elseif (!in_array($role, ['candidate','recruiter'], true)) {
        $error = 'Rôle invalide.';
    } else {
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare('INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)');
            $stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT),$role]);
            $userId = (int)$pdo->lastInsertId();

            if ($role === 'candidate') {
                $pdo->prepare('INSERT INTO candidates (user_id) VALUES (?)')->execute([$userId]);
            } else {
                $company = $pdo->prepare('INSERT INTO companies (name) VALUES (?)');
                $company->execute(['Entreprise de ' . $name]);
                $companyId = (int)$pdo->lastInsertId();
                $pdo->prepare('INSERT INTO recruiters (user_id,company_id) VALUES (?,?)')->execute([$userId,$companyId]);
            }
            $pdo->commit();
            $_SESSION['user'] = ['id'=>$userId,'name'=>$name,'email'=>$email,'role'=>$role];
            redirect('/job-portal/' . ($role === 'candidate' ? 'candidate/candidate_dashboard.php' : 'recruiter/recruiter_dashboard.php'));
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $error = 'Cet email est déjà utilisé.';
        }
    }
}
?>
<section class="auth-card">
    <h1>Créer un compte</h1>
    <?php if ($error): ?><div class="alert alert-error" data-auto-hide><?php echo e($error); ?></div><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
        <div class="form-group"><label>Nom complet</label><input class="form-control" name="name" required></div>
        <div class="form-group"><label>Email</label><input class="form-control" type="email" name="email" required></div>
        <div class="form-group"><label>Mot de passe (8 caractères minimum)</label><input class="form-control" type="password" name="password" minlength="8" required></div>
        <div class="form-group"><label>Type de compte</label><select class="form-control" name="role"><option value="candidate">Candidat</option><option value="recruiter">Recruteur</option></select></div>
        <button class="btn btn-primary" type="submit">S’inscrire</button>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
