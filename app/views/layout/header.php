<!DOCTYPE html>
<html>

<head>
    <title>Gestion des rendez-vous</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="?url=dashboard/index">Rendez-vous App</a>

        <div>
            <a href="?url=dashboard/index" class="btn btn-outline-light btn-sm">Dashboard</a>
            <a href="?url=user/logout" class="btn btn-danger btn-sm">Déconnexion</a>
        </div>
    </div>
</nav>

<?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin'): ?>
    <span class="badge bg-warning text-dark">Admin</span>
<?php else: ?>
    <span class="badge bg-info">Utilisateur</span>
<?php endif; ?>

<div class="container mt-4">