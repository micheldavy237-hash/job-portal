<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/auth.php';
$displayName = $_SESSION['user']['name'] ?? null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Portal - Trouvez votre emploi</title>
    <link rel="stylesheet" href="/job-portal/assets/css/style.css">
</head>
<body>
<header class="navbar">
    <a class="brand" href="/job-portal/index.php"><span>Job</span>Portal</a>
    <button class="menu-toggle" aria-label="Ouvrir le menu">☰</button>
    <nav class="nav-links">
        <a href="/job-portal/index.php">Accueil</a>
        <a href="/job-portal/jobs.php">Offres</a>
        <a href="/job-portal/contact.php">Contact</a>
        <?php if ($displayName): ?>
            <?php $role = $_SESSION['user']['role']; ?>
            <a href="/job-portal/<?php echo $role === 'candidate' ? 'candidate/candidate_dashboard.php' : ($role === 'recruiter' ? 'recruiter/recruiter_dashboard.php' : 'admin/admin_dashboard.php'); ?>">Tableau de bord</a>
            <a class="btn btn-outline" href="/job-portal/logout.php">Déconnexion</a>
        <?php else: ?>
            <a class="btn btn-outline" href="/job-portal/login.php">Connexion</a>
            <a class="btn btn-primary" href="/job-portal/register.php">Inscription</a>
        <?php endif; ?>
    </nav>
</header>
<main>
